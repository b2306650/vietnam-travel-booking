<?php
require_once __DIR__ . '/Model.php';

class TourReview extends Model
{
    protected $table = 'DANH_GIA_TOUR';
    protected $primaryKey = 'MaDanhGia';

    // 1. LẤY TẤT CẢ ĐÁNH GIÁ CỦA 1 TOUR (KÈM TÊN & AVATAR NGƯỜI ĐÁNH GIÁ)
    public function getByTourId($tourId)
    {
        $stmt = $this->db->prepare("
            SELECT dg.*, 
                   dg.MaDanhGia AS id,
                   dg.SoSao AS rating,
                   dg.BinhLuan AS comment,
                   dg.NgayDanhGia AS created_at,
                   dg.MaDanhGia AS review_id,
                   kh.Ten AS username,
                   COALESCE(NULLIF(kh.hinh_dai_dien, ''), '/assets/images/default-avatar.svg') AS avatar
            FROM DANH_GIA_TOUR dg
            JOIN KHACH_HANG kh ON dg.MaKhachHang = kh.MaKhachHang
            WHERE dg.MaTour = ?
            ORDER BY dg.NgayDanhGia DESC
        ");
        $stmt->execute([$tourId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. THỐNG KÊ SỐ SAO TRUNG BÌNH CỦA TOUR
    public function getStatsByTourId($tourId)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) AS total, 
                   ROUND(COALESCE(AVG(SoSao), 0), 1) AS average
            FROM DANH_GIA_TOUR 
            WHERE MaTour = ?
        ");
        $stmt->execute([$tourId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 3. KIỂM TRA QUYỀN ĐÁNH GIÁ: ĐÃ ĐI TOUR VỀ VÀ CHƯA TỪNG ĐÁNH GIÁ ĐƠN NÀY
    public function canReview($userId, $tourId)
    {
        return (bool)$this->getReviewableBookingId($userId, $tourId);
    }

    public function getReviewableBookingId($userId, $tourId)
    {
        $stmt = $this->db->prepare("
            SELECT dt.MaDatTour
            FROM DAT_TOUR dt
            JOIN CHI_TIET_DAT_TOUR ct ON ct.MaDatTour = dt.MaDatTour
            JOIN LICH_TRINH_TOUR lt ON ct.MaLichTrinh = lt.MaLichTrinh
            LEFT JOIN DANH_GIA_TOUR dg ON dt.MaDatTour = dg.MaDatTour
            WHERE dt.MaKhachHang = ?
              AND lt.MaTour = ?
              AND dt.TrangThaiThanhToan = 'DA_THANH_TOAN'
              AND dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')
              AND lt.NgayVe < CURRENT_DATE
              AND dg.MaDanhGia IS NULL
            ORDER BY lt.NgayVe DESC
            LIMIT 1
        ");
        $stmt->execute([$userId, $tourId]);
        return $stmt->fetchColumn() ?: null;
    }

    // 4. LƯU ĐÁNH GIÁ MỚI (TỰ SINH MÃ DGxxx CHAR(5))
    public function save($userId, $tourId, $rating, $comment, $bookingId = null)
    {
        $this->db->beginTransaction();
        try {
            $lock = $this->db->prepare('SELECT pg_advisory_xact_lock(hashtext(?))');
            $lock->execute([$bookingId ?? ($userId . ':' . $tourId)]);

            $sql = "
                SELECT dt.MaDatTour
                FROM DAT_TOUR dt
                JOIN CHI_TIET_DAT_TOUR ct ON ct.MaDatTour = dt.MaDatTour
                JOIN LICH_TRINH_TOUR lt ON ct.MaLichTrinh = lt.MaLichTrinh
                LEFT JOIN DANH_GIA_TOUR dg ON dt.MaDatTour = dg.MaDatTour
                WHERE dt.MaKhachHang = ? AND lt.MaTour = ?
                  AND dt.TrangThaiThanhToan = 'DA_THANH_TOAN'
                  AND dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')
                  AND lt.NgayVe < CURRENT_DATE AND dg.MaDanhGia IS NULL
            ";
            $params = [$userId, $tourId];
            if ($bookingId) {
                $sql .= ' AND dt.MaDatTour = ?';
                $params[] = $bookingId;
            }
            $sql .= ' ORDER BY lt.NgayVe DESC LIMIT 1 FOR UPDATE OF dt';
            $stmtGetBook = $this->db->prepare($sql);
            $stmtGetBook->execute($params);
            $bookingId = $stmtGetBook->fetchColumn();
            if (!$bookingId) {
                $this->db->rollBack();
                return false;
            }

            $maDanhGia = IdGenerator::generate($this->db, 'review');
            $stmt = $this->db->prepare("
                INSERT INTO DANH_GIA_TOUR (MaDanhGia, MaTour, MaKhachHang, MaDatTour, SoSao, BinhLuan)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $result = $stmt->execute([$maDanhGia, $tourId, $userId, $bookingId, (int)$rating, $comment]);
            $this->db->commit();
            return $result;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
