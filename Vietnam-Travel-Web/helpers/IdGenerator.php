<?php

class IdGenerator
{
    private static array $reserved = [];

    private const ENTITIES = [
        'tour'           => ['TOUR', 'MaTour', 'TR', 3],
        'tour_image'     => ['HINH_ANH_TOUR', 'MaHinhAnh', 'HA', 3],
        'customer'       => ['KHACH_HANG', 'MaKhachHang', 'KH', 3],
        'employee'       => ['NHAN_VIEN', 'MaNhanVien', 'NV', 3],
        'guide'          => ['huong_dan_vien', 'mahdv', 'HDV', 2],
        'location'       => ['DIA_DIEM', 'MaDiaDiem', 'DD', 3],
        'schedule'       => ['LICH_TRINH_TOUR', 'MaLichTrinh', 'LT', 3],
        'ticket_price'   => ['GIA_VE_TOUR', 'MaGiaVe', 'GV', 3],
        'booking'        => ['DAT_TOUR', 'MaDatTour', 'DT', 3],
        'booking_detail' => ['CHI_TIET_DAT_TOUR', 'MaChiTiet', 'CT', 3],
        'invoice'        => ['HOA_DON', 'MaHoaDon', 'HD', 3],
        'promotion'      => ['KHUYEN_MAI', 'MaKhuyenMai', 'KM', 3],
        'post'           => ['BAI_VIET_CONG_DONG', 'MaBaiViet', 'BV', 3],
        'comment'        => ['BINH_LUAN_BAI_VIET', 'MaBinhLuan', 'BL', 3],
        'report'         => ['BAO_CAO_VI_PHAM', 'MaBaoCao', 'BC', 3],
        'guide_report'   => ['BAO_CAO_HDV', 'MaBaoCao', 'BCH', 3],
        'message'        => ['TIN_NHAN', 'MaTinNhan', 'TN', 3],
        'history'        => ['LICH_SU', 'MaLichSu', 'LS', 3],
        'ai_search'      => ['TIM_KIEM_ANH_AI', 'MaTimKiem', 'TK', 3],
        'review'         => ['DANH_GIA_TOUR', 'MaDanhGia', 'DG', 3],
    ];

    public static function generate(PDO $db, string $entity): string
    {
        if (!isset(self::ENTITIES[$entity])) {
            throw new InvalidArgumentException('Loại mã không hợp lệ.');
        }

        [$table, $column, $prefix, $suffixLength] = self::ENTITIES[$entity];
        $check = $db->prepare("SELECT 1 FROM {$table} WHERE {$column} = ?");
        $alphabet = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';

        for ($attempt = 0; $attempt < 1000; $attempt++) {
            $suffix = '';
            for ($i = 0; $i < $suffixLength; $i++) {
                $suffix .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }

            $candidate = $prefix . $suffix;
            if (isset(self::$reserved[$entity][$candidate])) {
                continue;
            }

            $check->execute([$candidate]);
            if (!$check->fetchColumn()) {
                self::$reserved[$entity][$candidate] = true;
                return $candidate;
            }
        }

        throw new RuntimeException('Không thể tạo mã duy nhất cho ' . $entity . '.');
    }
}
