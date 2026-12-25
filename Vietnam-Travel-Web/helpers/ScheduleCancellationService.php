<?php

require_once __DIR__ . '/IdGenerator.php';

class ScheduleCancellationService
{
    private const MINIMUM_PASSENGERS = 10;

    public static function cancelUnderfilledDueSchedules(PDO $db): array
    {
        $stmt = $db->query("
            SELECT lt.MaLichTrinh
            FROM LICH_TRINH_TOUR lt
            WHERE UPPER(COALESCE(lt.TrangThai, '')) NOT IN ('DA_HUY', 'HOAN_THANH', 'DANG_DI')
              AND (
                    lt.NgayDi::date = CURRENT_DATE + 1
                    OR (
                        lt.NgayDi::date < CURRENT_DATE
                        AND lt.NgayVe::date < CURRENT_DATE
                        AND (
                            SELECT COALESCE(SUM(ct.SoLuongNguoiLon + ct.SoLuongTreEm), 0)
                            FROM CHI_TIET_DAT_TOUR ct
                            JOIN DAT_TOUR dt ON ct.MaDatTour = dt.MaDatTour
                            WHERE ct.MaLichTrinh = lt.MaLichTrinh
                              AND dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')
                        ) = 0
                    )
              )
              AND (
                    SELECT COALESCE(SUM(ct.SoLuongNguoiLon + ct.SoLuongTreEm), 0)
                    FROM CHI_TIET_DAT_TOUR ct
                    JOIN DAT_TOUR dt ON ct.MaDatTour = dt.MaDatTour
                    WHERE ct.MaLichTrinh = lt.MaLichTrinh
                      AND dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')
              ) < " . self::MINIMUM_PASSENGERS . "
            ORDER BY lt.NgayDi ASC
        ");

        $cancelledSchedules = [];
        foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $scheduleId) {
            $tourId = self::cancel($db, (string)$scheduleId, true);
            if ($tourId !== null) {
                $cancelledSchedules[] = (string)$scheduleId;
            }
        }

        return $cancelledSchedules;
    }

    public static function cancel(PDO $db, string $scheduleId, bool $automatic = false): ?string
    {
        $db->beginTransaction();

        try {
            $scheduleStmt = $db->prepare("
                SELECT MaTour, TrangThai
                FROM LICH_TRINH_TOUR
                WHERE MaLichTrinh = ?
                FOR UPDATE
            ");
            $scheduleStmt->execute([$scheduleId]);
            $schedule = $scheduleStmt->fetch(PDO::FETCH_ASSOC);
            if (!$schedule) {
                $db->rollBack();
                return null;
            }

            $status = strtoupper(trim((string)$schedule['TrangThai']));
            if (in_array($status, ['DA_HUY'], true)) {
                $db->rollBack();
                return null;
            }

            $passengerStmt = $db->prepare("
                SELECT COALESCE(SUM(ct.SoLuongNguoiLon + ct.SoLuongTreEm), 0)
                FROM CHI_TIET_DAT_TOUR ct
                JOIN DAT_TOUR dt ON ct.MaDatTour = dt.MaDatTour
                WHERE ct.MaLichTrinh = ?
                  AND dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')
            ");
            $passengerStmt->execute([$scheduleId]);
            $passengerCount = (int)$passengerStmt->fetchColumn();

            if ($automatic) {
                if (
                    in_array($status, ['HOAN_THANH', 'DANG_DI'], true) ||
                    $passengerCount >= self::MINIMUM_PASSENGERS
                ) {
                    $db->rollBack();
                    return null;
                }

                $dueStmt = $db->prepare("
                    SELECT CASE WHEN
                        NgayDi::date = CURRENT_DATE + 1
                        OR (
                            NgayDi::date < CURRENT_DATE
                            AND NgayVe::date < CURRENT_DATE
                            AND CAST(? AS INTEGER) = 0
                        )
                    THEN 1 ELSE 0 END
                    FROM LICH_TRINH_TOUR
                    WHERE MaLichTrinh = ?
                ");
                $dueStmt->execute([$passengerCount, $scheduleId]);
                if ((int)$dueStmt->fetchColumn() !== 1) {
                    $db->rollBack();
                    return null;
                }
            }

            $updateSchedule = $db->prepare("
                UPDATE LICH_TRINH_TOUR
                SET TrangThai = 'DA_HUY'
                WHERE MaLichTrinh = ? AND TrangThai <> 'DA_HUY'
                RETURNING MaTour
            ");
            $updateSchedule->execute([$scheduleId]);
            $tourId = $updateSchedule->fetchColumn();
            if (!$tourId) {
                $db->rollBack();
                return null;
            }

            $bookingStmt = $db->prepare("
                SELECT dt.MaDatTour AS booking_id, dt.MaKhachHang AS user_id,
                       dt.TrangThaiThanhToan AS payment_status
                FROM CHI_TIET_DAT_TOUR ct
                JOIN DAT_TOUR dt ON ct.MaDatTour = dt.MaDatTour
                WHERE ct.MaLichTrinh = ?
                  AND dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')
                FOR UPDATE
            ");
            $bookingStmt->execute([$scheduleId]);

            foreach ($bookingStmt->fetchAll(PDO::FETCH_ASSOC) as $booking) {
                $paymentStatus = $booking['payment_status'] === 'DA_THANH_TOAN'
                    ? 'CHO_HOAN_TIEN'
                    : $booking['payment_status'];
                $db->prepare("
                    UPDATE DAT_TOUR
                    SET TrangThaiDon = 'CONG_TY_HUY', TrangThaiThanhToan = ?
                    WHERE MaDatTour = ?
                ")->execute([$paymentStatus, $booking['booking_id']]);

                if ($booking['payment_status'] === 'DA_THANH_TOAN') {
                    $invoiceUpdate = $db->prepare("
                        UPDATE HOA_DON
                        SET TrangThaiThanhToan = 'CHO_HOAN_TIEN'
                        WHERE MaDatTour = ? AND TrangThaiThanhToan = 'DA_THANH_TOAN'
                    ");
                    $invoiceUpdate->execute([$booking['booking_id']]);
                    if ($invoiceUpdate->rowCount() !== 1) {
                        throw new RuntimeException('Không thể ghi nhận yêu cầu hoàn tiền trên hóa đơn.');
                    }
                }

                $voucherCode = 'DENBU20_' . $booking['booking_id'];
                $promotionId = IdGenerator::generate($db, 'promotion');
                $promotionStmt = $db->prepare("
                    INSERT INTO KHUYEN_MAI (
                        MaKhuyenMai, MaGiamGia, MoTa, PhanTramGiam, SoTienGiam,
                        DonToiThieu, GiamToiDa, SoLuotDung, NgayBatDau, NgayKetThuc, DangHoatDong
                    )
                    VALUES (
                        ?, ?, 'Voucher đền bù 20% do công ty hủy chuyến tour',
                        20.00, 0, 1000000, 1000000, 1, CURRENT_DATE,
                        CURRENT_DATE + INTERVAL '60 days', TRUE
                    )
                ");
                $promotionStmt->execute([$promotionId, $voucherCode]);

                $refundNotice = $booking['payment_status'] === 'DA_THANH_TOAN'
                    ? 'Yêu cầu hoàn 100% đã được ghi nhận; bộ phận hỗ trợ sẽ liên hệ bạn sau khi xử lý chuyển tiền.'
                    : 'Đơn của bạn chưa thanh toán nên không phát sinh khoản hoàn tiền.';
                $message = "Vietnam Travel chân thành xin lỗi quý khách! Chuyến đi mã [{$scheduleId}] buộc phải hủy do không đủ số lượng đoàn khởi hành tối thiểu. {$refundNotice} Bạn được tặng mã giảm giá 20%: [{$voucherCode}] cho chuyến đi tiếp theo.";
                $messageId = IdGenerator::generate($db, 'message');
                $db->prepare("
                    INSERT INTO TIN_NHAN (MaTinNhan, MaKhachHang, LoaiNguoiGui, NoiDung)
                    VALUES (?, ?, 'BOT', ?)
                ")->execute([$messageId, $booking['user_id'], $message]);
            }

            $db->commit();
            return (string)$tourId;
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }
}
