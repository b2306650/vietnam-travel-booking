<?php
require_once __DIR__ . '/Model.php';

class Tour extends Model
{
    protected $table = 'TOUR';
    protected $primaryKey = 'MaTour';

    public function getAllTours()
    {
        $sql = "
            SELECT t.*,
                   t.MaTour AS id,
                   t.TenTour AS title,
                   t.diem_khoi_hanh,
                   t.DiemDen AS destination,
                   t.Anhbia AS cover_image,
                   t.SoNgay AS duration_days,
                   t.MoTa AS description,
                   t.LichTrinh AS itinerary,
                   t.TrangThai AS status,
                   dd.TenDiaDiem,
                   dd.VungMien AS region,
                   -- Giá vé nhỏ nhất
                   COALESCE((
                       SELECT MIN(gv.GiaTien)
                       FROM GIA_VE_TOUR gv
                       JOIN LICH_TRINH_TOUR lt ON lt.MaLichTrinh = gv.MaLichTrinh
                       WHERE lt.MaTour = t.MaTour AND gv.LoaiKhach = 'NGUOI_LON'
                   ), 0) AS base_price,
                   -- Tổng số chỗ trống của các đợt khởi hành sắp tới
                   COALESCE((
                       SELECT SUM(lt.SoChoTrong)
                       FROM LICH_TRINH_TOUR lt
                       WHERE lt.MaTour = t.MaTour 
                         AND lt.NgayDi >= CURRENT_DATE
                         AND COALESCE(lt.TrangThai, '') NOT IN ('DA_HUY', 'HET_CHO')
                   ), 0) AS remaining_seats,
                   -- ĐIỂM SAO TRUNG BÌNH THẬT TỪ BẢNG DANH_GIA_TOUR
                   COALESCE((
                       SELECT ROUND(AVG(dg.SoSao)::numeric, 1)
                       FROM DANH_GIA_TOUR dg
                       WHERE dg.MaTour = t.MaTour
                   ), 5.0) AS avg_rating,
                   -- TỔNG SỐ LƯỢT ĐÁNH GIÁ THẬT TỪ BẢNG DANH_GIA_TOUR
                   COALESCE((
                       SELECT COUNT(*)
                       FROM DANH_GIA_TOUR dg
                       WHERE dg.MaTour = t.MaTour
                   ), 0) AS total_reviews
            FROM TOUR t
            JOIN DIA_DIEM dd ON t.MaDiaDiem = dd.MaDiaDiem
            ORDER BY t.NgayTao DESC
        ";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getTourById($id)
    {
        $sql = "
            SELECT t.*,
                   t.MaTour AS id,
                   t.TenTour AS title,
                   t.diem_khoi_hanh,
                   t.DiemDen AS destination,
                   t.Anhbia AS cover_image,
                   t.SoNgay AS duration_days,
                   t.MoTa AS description,
                   t.LichTrinh AS itinerary,
                   t.TrangThai AS status,
                   dd.TenDiaDiem,
                   dd.VungMien AS region,
                   COALESCE((
                       SELECT MIN(gv.GiaTien)
                       FROM GIA_VE_TOUR gv
                       JOIN LICH_TRINH_TOUR lt ON lt.MaLichTrinh = gv.MaLichTrinh
                       WHERE lt.MaTour = t.MaTour AND gv.LoaiKhach = 'NGUOI_LON'
                   ), 0) AS base_price,
                   COALESCE((
                       SELECT MIN(gv.GiaTien)
                       FROM GIA_VE_TOUR gv
                       JOIN LICH_TRINH_TOUR lt ON lt.MaLichTrinh = gv.MaLichTrinh
                       WHERE lt.MaTour = t.MaTour AND gv.LoaiKhach = 'TRE_EM'
                   ), 0) AS child_price
            FROM TOUR t
            JOIN DIA_DIEM dd ON t.MaDiaDiem = dd.MaDiaDiem
            WHERE t.MaTour = ?
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $tour = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($tour) {
            $stmtSchedules = $this->db->prepare("
                SELECT lt.MaLichTrinh AS id,
                       lt.NgayDi AS start_date,
                       lt.NgayVe AS end_date,
                       lt.NgayDi AS ngaydi,
                       lt.NgayVe AS ngayve,
                       lt.SoChoTrong AS remaining_seats,
                       lt.SoChoTrong AS sochotrong,
                       lt.TrangThai AS status,
                       (SELECT MIN(gv.GiaTien) FROM GIA_VE_TOUR gv
                        WHERE gv.MaLichTrinh = lt.MaLichTrinh AND gv.LoaiKhach = 'NGUOI_LON') AS adult_price,
                       (SELECT MIN(gv.GiaTien) FROM GIA_VE_TOUR gv
                        WHERE gv.MaLichTrinh = lt.MaLichTrinh AND gv.LoaiKhach = 'TRE_EM') AS child_price
                FROM LICH_TRINH_TOUR lt
                WHERE lt.MaTour = ?
                  AND lt.NgayDi >= CURRENT_DATE
                  AND lt.SoChoTrong > 0
                  AND COALESCE(lt.TrangThai, '') NOT IN ('DA_HUY', 'HET_CHO')
                ORDER BY lt.NgayDi ASC
            ");
            $stmtSchedules->execute([$id]);
            $tour['schedules'] = $stmtSchedules->fetchAll(PDO::FETCH_ASSOC);

            try {
                $stmtImg = $this->db->prepare("SELECT * FROM HINH_ANH_TOUR WHERE MaTour = ? ORDER BY MaHinhAnh ASC");
                $stmtImg->execute([$id]);
                $tour['gallery'] = $stmtImg->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                if ($e->getCode() !== '42P01') {
                    throw $e;
                }

                error_log('Tour gallery unavailable: HINH_ANH_TOUR table is missing');
                $tour['gallery'] = [];
            }

            $tour['pickup_points'] = $this->getPickupPointsForTour($tour);
        }

        return $tour;
    }
    public function getPickupPointsForTour(array $tour): array
    {
        $pickupRaw = trim((string)($tour['diem_don_chi_tiet'] ?? $tour['diemdonchitiet'] ?? ''));
        if ($pickupRaw !== '') {
            $parsed = array_values(array_filter(array_map('trim', preg_split('/[\r\n,;\|]+/', $pickupRaw))));
            if (!empty($parsed)) {
                return $parsed;
            }
        }

        $startCity = trim((string)($tour['diem_khoi_hanh'] ?? $tour['diemkhoihanh'] ?? 'TP. Hồ Chí Minh'));
        $lowerCity = mb_strtolower($startCity, 'UTF-8');

        // Chuẩn hóa từ khóa tìm thành phố để khớp linh hoạt (vd: HCM / Sài Gòn -> Hồ Chí Minh)
        $searchCity = $startCity;
        if (strpos($lowerCity, 'hồ chí minh') !== false || strpos($lowerCity, 'hcm') !== false || strpos($lowerCity, 'sài gòn') !== false) {
            $searchCity = 'Hồ Chí Minh';
        } elseif (strpos($lowerCity, 'hà nội') !== false || strpos($lowerCity, 'ha noi') !== false) {
            $searchCity = 'Hà Nội';
        } elseif (strpos($lowerCity, 'đà nẵng') !== false || strpos($lowerCity, 'da nang') !== false) {
            $searchCity = 'Đà Nẵng';
        }

        try {
            $stmt = $this->db->prepare("
                SELECT ten_diem_don
                FROM diem_don_mac_dinh
                WHERE thanh_pho ILIKE ?
                  AND COALESCE(dang_hoat_dong, TRUE) = TRUE
                ORDER BY id ASC
            ");
            $stmt->execute(['%' . $searchCity . '%']);
            $rows = $stmt->fetchAll(PDO::FETCH_COLUMN);
            if (!empty($rows)) {
                return $rows;
            }
        } catch (PDOException $e) {
            error_log('Pickup points lookup failed: ' . $e->getMessage());
        }

        return ["Điểm tập trung trung tâm tại {$startCity}"];
    }
    public function searchByDestination($destination)
    {
        $stmt = $this->db->prepare("
            SELECT t.*, t.MaTour AS id, t.TenTour AS title,
                   t.diem_khoi_hanh, t.Anhbia AS cover_image,
                   COALESCE((
                       SELECT MIN(gv.GiaTien)
                       FROM GIA_VE_TOUR gv
                       JOIN LICH_TRINH_TOUR lt ON lt.MaLichTrinh = gv.MaLichTrinh
                       WHERE lt.MaTour = t.MaTour AND gv.LoaiKhach = 'NGUOI_LON'
                   ), 0) AS base_price
            FROM TOUR t
            WHERE t.DiemDen ILIKE ? AND t.TrangThai = 'DANG_BAN'
        ");
        $stmt->execute(['%' . $destination . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function filterTours($region = '', $priceRange = '', $duration = '', $keyword = '')
    {
        $sql = "
            SELECT t.*,
                   t.MaTour AS id,
                   t.TenTour AS title,
                   t.diem_khoi_hanh,
                   t.DiemDen AS destination,
                   t.Anhbia AS cover_image,
                   t.SoNgay AS duration_days,
                   t.MoTa AS description,
                   dd.TenDiaDiem,
                   dd.VungMien AS region,
                   -- 1. Giá vé nhỏ nhất thật
                   COALESCE((
                       SELECT MIN(gv.GiaTien)
                       FROM GIA_VE_TOUR gv
                       JOIN LICH_TRINH_TOUR lt ON lt.MaLichTrinh = gv.MaLichTrinh
                       WHERE lt.MaTour = t.MaTour AND gv.LoaiKhach = 'NGUOI_LON'
                   ), 0) AS base_price,
                   -- 2. Tổng số chỗ trống thật của các đợt sắp khởi hành
                   COALESCE((
                       SELECT SUM(lt.SoChoTrong)
                       FROM LICH_TRINH_TOUR lt
                       WHERE lt.MaTour = t.MaTour 
                         AND lt.NgayDi >= CURRENT_DATE
                         AND COALESCE(lt.TrangThai, '') NOT IN ('DA_HUY', 'HET_CHO')
                   ), 0) AS remaining_seats,
                   -- 3. Điểm sao trung bình thật từ bảng DANH_GIA_TOUR
                   COALESCE((
                       SELECT ROUND(AVG(dg.SoSao)::numeric, 1)
                       FROM DANH_GIA_TOUR dg
                       WHERE dg.MaTour = t.MaTour
                   ), 5.0) AS avg_rating,
                   -- 4. Tổng số lượt đánh giá thật từ bảng DANH_GIA_TOUR
                   COALESCE((
                       SELECT COUNT(*)
                       FROM DANH_GIA_TOUR dg
                       WHERE dg.MaTour = t.MaTour
                   ), 0) AS total_reviews
            FROM TOUR t
            JOIN DIA_DIEM dd ON t.MaDiaDiem = dd.MaDiaDiem
            WHERE t.TrangThai = 'DANG_BAN'
        ";
        $params = [];

        if ($region !== '' && $region !== 'all') {
            $sql .= " AND dd.VungMien = ?";
            $params[] = $region;
        }

        if ($keyword !== '') {
            $sql .= " AND (t.TenTour ILIKE ? OR t.DiemDen ILIKE ?)";
            $params[] = '%' . $keyword . '%';
            $params[] = '%' . $keyword . '%';
        }

        if ($duration === '1_3') {
            $sql .= " AND t.SoNgay <= 3";
        } elseif ($duration === '4_7') {
            $sql .= " AND t.SoNgay BETWEEN 4 AND 7";
        }

        if ($priceRange === 'under_3m') {
            $sql .= " AND COALESCE((SELECT MIN(gv.GiaTien) FROM GIA_VE_TOUR gv JOIN LICH_TRINH_TOUR lt ON lt.MaLichTrinh = gv.MaLichTrinh WHERE lt.MaTour = t.MaTour AND gv.LoaiKhach = 'NGUOI_LON'), 0) < 3000000";
        } elseif ($priceRange === '3m_to_5m') {
            $sql .= " AND (SELECT MIN(gv.GiaTien) FROM GIA_VE_TOUR gv JOIN LICH_TRINH_TOUR lt ON lt.MaLichTrinh = gv.MaLichTrinh WHERE lt.MaTour = t.MaTour AND gv.LoaiKhach = 'NGUOI_LON') BETWEEN 3000000 AND 5000000";
        } elseif ($priceRange === 'over_5m') {
            $sql .= " AND (SELECT MIN(gv.GiaTien) FROM GIA_VE_TOUR gv JOIN LICH_TRINH_TOUR lt ON lt.MaLichTrinh = gv.MaLichTrinh WHERE lt.MaTour = t.MaTour AND gv.LoaiKhach = 'NGUOI_LON') > 5000000";
        }

        $sql .= " ORDER BY t.NgayTao DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getSimilarToursForUser($userId, $region = '', $destination = '', $limit = 4)
    {
        $sql = "
            SELECT t.*, t.MaTour AS id, t.TenTour AS title,
                   t.diem_khoi_hanh,
                   t.Anhbia AS cover_image, t.DiemDen AS destination,
                   dd.VungMien AS region,
                   COALESCE((
                       SELECT MIN(gv.GiaTien)
                       FROM GIA_VE_TOUR gv
                       JOIN LICH_TRINH_TOUR lt ON lt.MaLichTrinh = gv.MaLichTrinh
                       WHERE lt.MaTour = t.MaTour AND gv.LoaiKhach = 'NGUOI_LON'
                   ), 0) AS base_price
            FROM TOUR t
            JOIN DIA_DIEM dd ON t.MaDiaDiem = dd.MaDiaDiem
            WHERE t.TrangThai = 'DANG_BAN'
              AND NOT EXISTS (
                  SELECT 1
                  FROM DAT_TOUR dt
                  JOIN CHI_TIET_DAT_TOUR ct ON ct.MaDatTour = dt.MaDatTour
                  JOIN LICH_TRINH_TOUR lt ON lt.MaLichTrinh = ct.MaLichTrinh
                  WHERE dt.MaKhachHang = ? AND lt.MaTour = t.MaTour
              )
              AND (dd.VungMien = ? OR t.DiemDen ILIKE ?)
            ORDER BY t.NgayTao DESC
            LIMIT ?
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $region, '%' . $destination . '%', (int)$limit]);
        $tours = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$tours) {
            $fallback = "
                SELECT t.*, t.MaTour AS id, t.TenTour AS title, t.Anhbia AS cover_image,
                       COALESCE((
                           SELECT MIN(gv.GiaTien)
                           FROM GIA_VE_TOUR gv
                           JOIN LICH_TRINH_TOUR lt ON lt.MaLichTrinh = gv.MaLichTrinh
                           WHERE lt.MaTour = t.MaTour AND gv.LoaiKhach = 'NGUOI_LON'
                       ), 0) AS base_price
                FROM TOUR t
                WHERE t.TrangThai = 'DANG_BAN'
                ORDER BY t.NgayTao DESC
                LIMIT ?
            ";
            $stmtFallback = $this->db->prepare($fallback);
            $stmtFallback->execute([(int)$limit]);
            $tours = $stmtFallback->fetchAll(PDO::FETCH_ASSOC);
        }

        return $tours;
    }
}
