<?php
// models/Booking.php
require_once __DIR__ . '/Model.php';

class Booking extends Model
{
    protected $table = 'DAT_TOUR';
    protected $primaryKey = 'MaDatTour';

    // 1. LẤY THÔNG TIN ĐƠN ĐẶT TOUR KÈM CHI TIẾT
    public function getById($maDatTour)
    {
        $stmt = $this->db->prepare("
            SELECT dt.*, 
                   lt.MaTour, ct.MaLichTrinh, ct.SoLuongNguoiLon, ct.SoLuongTreEm, ct.ThanhTien,
                   hd.MaHoaDon, hd.SoHoaDon, hd.SoTien, hd.MaGiaoDich
            FROM DAT_TOUR dt
            LEFT JOIN CHI_TIET_DAT_TOUR ct ON dt.MaDatTour = ct.MaDatTour
            LEFT JOIN LICH_TRINH_TOUR lt ON ct.MaLichTrinh = lt.MaLichTrinh
            LEFT JOIN HOA_DON hd ON dt.MaDatTour = hd.MaDatTour
            WHERE dt.MaDatTour = ?
        ");
        $stmt->execute([$maDatTour]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 2. CẬP NHẬT TRẠNG THÁI KHI THANH TOÁN THÀNH CÔNG (VNPAY / MOMO / PAYPAL)
    public function updatePaymentSuccess($maDatTour, $maGiaoDich, $soTien, $phuongThuc = 'VNPAY')
    {
        try {
            $this->db->beginTransaction();

            // 1. Cập nhật bảng DAT_TOUR sang trạng thái chuẩn không dấu: DA_THANH_TOAN & DA_XAC_NHAN
            $stmt1 = $this->db->prepare("
                UPDATE DAT_TOUR 
                SET TrangThaiThanhToan = 'DA_THANH_TOAN', 
                    PhuongThucThanhToan = ?,
                    TrangThaiDon = 'DA_XAC_NHAN'
                WHERE MaDatTour = ?
            ");
            $stmt1->execute([$phuongThuc, $maDatTour]);

            // 2. Kiểm tra xem đã có bản ghi Hóa đơn cho đơn này chưa
            $checkHd = $this->db->prepare("SELECT MaHoaDon FROM HOA_DON WHERE MaDatTour = ?");
            $checkHd->execute([$maDatTour]);
            $existingHd = $checkHd->fetchColumn();

            if ($existingHd) {
                // Nếu đã có hóa đơn rồi -> Cập nhật mã giao dịch và trạng thái
                $stmt2 = $this->db->prepare("
                    UPDATE HOA_DON 
                    SET MaGiaoDich = ?, 
                        SoTien = ?, 
                        PhuongThucThanhToan = ?, 
                        TrangThaiThanhToan = 'DA_THANH_TOAN'
                    WHERE MaDatTour = ?
                ");
                $stmt2->execute([$maGiaoDich, $soTien, $phuongThuc, $maDatTour]);
            } else {
                // Nếu chưa có -> tạo mã hóa đơn ngẫu nhiên theo CHAR(5).
                $maHoaDon = IdGenerator::generate($this->db, 'invoice');
                $soHoaDon = 'INV-' . date('Ymd') . '-' . random_int(10000, 99999);

                $stmt2 = $this->db->prepare("
                    INSERT INTO HOA_DON (MaHoaDon, MaDatTour, SoHoaDon, MaGiaoDich, NgayXuat, SoTien, PhuongThucThanhToan, TrangThaiThanhToan)
                    VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP, ?, ?, 'DA_THANH_TOAN')
                ");
                $stmt2->execute([$maHoaDon, $maDatTour, $soHoaDon, $maGiaoDich, $soTien, $phuongThuc]);
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Lỗi cập nhật thanh toán: " . $e->getMessage());
            return false;
        }
    }
}
