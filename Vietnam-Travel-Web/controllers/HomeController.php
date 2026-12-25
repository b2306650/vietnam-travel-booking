<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Tour.php';

class HomeController extends Controller
{
    public function index()
    {
        $db = Database::getInstance()->getConnection();
        $user = $this->getCurrentUser();

        $stmtTours = $db->query("
            SELECT t.*, t.MaTour AS id, t.TenTour AS title, t.DiemDen AS destination,
                   t.Anhbia AS cover_image, dd.VungMien AS region,
                   COALESCE((
                       SELECT MIN(gv.GiaTien)
                       FROM GIA_VE_TOUR gv
                       JOIN LICH_TRINH_TOUR lt ON gv.MaLichTrinh = lt.MaLichTrinh
                       WHERE lt.MaTour = t.MaTour AND gv.LoaiKhach = 'NGUOI_LON'
                   ), 0) AS base_price,
                   COALESCE((
                       SELECT ROUND(AVG(dg.SoSao)::numeric, 1)
                       FROM DANH_GIA_TOUR dg
                       WHERE dg.MaTour = t.MaTour
                   ), 0) AS avg_rating,
                   (
                       SELECT COUNT(*)
                       FROM DANH_GIA_TOUR dg
                       WHERE dg.MaTour = t.MaTour
                   ) AS total_reviews
            FROM TOUR t
            JOIN DIA_DIEM dd ON t.MaDiaDiem = dd.MaDiaDiem
            WHERE t.TrangThai = 'DANG_BAN'
            ORDER BY t.NgayTao DESC
            LIMIT 8
        ");
        $tours = $stmtTours->fetchAll(PDO::FETCH_ASSOC);

        $popularTours = $db->query("
            SELECT t.MaTour AS id,
                   t.TenTour AS title,
                   t.Anhbia AS cover_image,
                   COUNT(DISTINCT CASE
                       WHEN dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY') THEN dt.MaDatTour
                   END) AS booking_count,
                   COALESCE((
                       SELECT MIN(gv.GiaTien)
                       FROM GIA_VE_TOUR gv
                       JOIN LICH_TRINH_TOUR price_schedule ON price_schedule.MaLichTrinh = gv.MaLichTrinh
                       WHERE price_schedule.MaTour = t.MaTour
                         AND gv.LoaiKhach = 'NGUOI_LON'
                   ), 0) AS base_price
            FROM TOUR t
            LEFT JOIN LICH_TRINH_TOUR lt ON lt.MaTour = t.MaTour
            LEFT JOIN CHI_TIET_DAT_TOUR ct ON ct.MaLichTrinh = lt.MaLichTrinh
            LEFT JOIN DAT_TOUR dt ON dt.MaDatTour = ct.MaDatTour
            WHERE t.TrangThai = 'DANG_BAN'
            GROUP BY t.MaTour, t.TenTour, t.Anhbia, t.NgayTao
            ORDER BY booking_count DESC, t.NgayTao DESC
            LIMIT 5
        ")->fetchAll(PDO::FETCH_ASSOC);

        $regionalTourRows = $db->query("
            SELECT dd.VungMien AS region,
                   t.MaTour AS id,
                   t.TenTour AS title,
                   t.DiemDen AS destination,
                   t.Anhbia AS cover_image,
                   COUNT(DISTINCT CASE
                       WHEN dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY') THEN dt.MaDatTour
                   END) AS booking_count,
                   COALESCE((
                       SELECT MIN(gv.GiaTien)
                       FROM GIA_VE_TOUR gv
                       JOIN LICH_TRINH_TOUR price_schedule ON price_schedule.MaLichTrinh = gv.MaLichTrinh
                       WHERE price_schedule.MaTour = t.MaTour
                         AND gv.LoaiKhach = 'NGUOI_LON'
                   ), 0) AS base_price
            FROM TOUR t
            JOIN DIA_DIEM dd ON dd.MaDiaDiem = t.MaDiaDiem
            LEFT JOIN LICH_TRINH_TOUR lt ON lt.MaTour = t.MaTour
            LEFT JOIN CHI_TIET_DAT_TOUR ct ON ct.MaLichTrinh = lt.MaLichTrinh
            LEFT JOIN DAT_TOUR dt ON dt.MaDatTour = ct.MaDatTour
            WHERE t.TrangThai = 'DANG_BAN'
            GROUP BY dd.VungMien, t.MaTour, t.TenTour, t.DiemDen, t.Anhbia, t.NgayTao
            ORDER BY dd.VungMien, booking_count DESC, t.NgayTao DESC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $regionalTours = ['bac' => [], 'trung' => [], 'nam' => []];
        foreach ($regionalTourRows as $tour) {
            $regionKey = match ($tour['region']) {
                'Miền Bắc' => 'bac',
                'Miền Trung' => 'trung',
                'Miền Nam' => 'nam',
                default => null
            };
            if ($regionKey !== null && count($regionalTours[$regionKey]) < 3) {
                $regionalTours[$regionKey][] = $tour;
            }
        }

        $stmtDestinations = $db->query("
            SELECT dd.MaDiaDiem, dd.TenDiaDiem, dd.VungMien,
                   COALESCE(
                       (SELECT t.Anhbia FROM TOUR t WHERE t.MaDiaDiem = dd.MaDiaDiem AND t.Anhbia IS NOT NULL LIMIT 1),
                       '/assets/images/default-tour.jpg'
                   ) AS image,
                   (SELECT COUNT(*) FROM TOUR t WHERE t.MaDiaDiem = dd.MaDiaDiem AND t.TrangThai = 'DANG_BAN') AS total_tours
            FROM DIA_DIEM dd
            ORDER BY total_tours DESC, dd.TenDiaDiem ASC
            LIMIT 5
        ");
        $destinations = $stmtDestinations->fetchAll(PDO::FETCH_ASSOC);

        $recommendedTours = [];
        if ($user) {
            $stmtPref = $db->prepare("
                SELECT t.DiemDen AS destination, t.ChuDe AS subject, COUNT(ls.MaLichSu) AS view_count
                FROM LICH_SU ls
                JOIN TOUR t ON ls.MaTour = t.MaTour
                WHERE ls.MaKhachHang = ?
                GROUP BY t.DiemDen, t.ChuDe
                ORDER BY view_count DESC
                LIMIT 1
            ");
            $stmtPref->execute([$user['id']]);
            $preference = $stmtPref->fetch(PDO::FETCH_ASSOC);

            if ($preference) {
                $stmtRec = $db->prepare("
                    SELECT t.*, t.MaTour AS id, t.TenTour AS title, t.DiemDen AS destination,
                           t.Anhbia AS cover_image, dd.VungMien AS region,
                           COALESCE((
                               SELECT MIN(gv.GiaTien)
                               FROM GIA_VE_TOUR gv
                               JOIN LICH_TRINH_TOUR lt ON lt.MaLichTrinh = gv.MaLichTrinh
                               WHERE lt.MaTour = t.MaTour AND gv.LoaiKhach = 'NGUOI_LON'
                           ), 0) AS base_price
                    FROM TOUR t
                    JOIN DIA_DIEM dd ON t.MaDiaDiem = dd.MaDiaDiem
                    WHERE t.TrangThai = 'DANG_BAN'
                      AND (t.DiemDen ILIKE ? OR t.ChuDe = ?)
                    LIMIT 4
                ");
                $stmtRec->execute(['%' . $preference['destination'] . '%', $preference['subject']]);
                $recommendedTours = $stmtRec->fetchAll(PDO::FETCH_ASSOC);
            }
        }

        $stmtReviews = $db->query("
            SELECT dg.MaDanhGia AS review_id, dg.MaTour AS tour_id,
                   dg.SoSao, dg.BinhLuan, dg.NgayDanhGia,
                   kh.Ten AS user_name, kh.Email AS user_email,
                   t.TenTour AS tour_title
            FROM DANH_GIA_TOUR dg
            JOIN KHACH_HANG kh ON dg.MaKhachHang = kh.MaKhachHang
            JOIN TOUR t ON t.MaTour = dg.MaTour
            ORDER BY dg.NgayDanhGia DESC
            LIMIT 12
        ");
        $reviews = $stmtReviews->fetchAll(PDO::FETCH_ASSOC);

        $stmtPosts = $db->query("
            SELECT bv.MaBaiViet, bv.NoiDung, bv.DuongDanAnh, bv.NgayDang,
                   kh.Ten AS author_name
            FROM BAI_VIET_CONG_DONG bv
            JOIN KHACH_HANG kh ON bv.MaKhachHang = kh.MaKhachHang
            WHERE bv.TrangThai = 'HIEN_THI'
            ORDER BY bv.NgayDang DESC
            LIMIT 3
        ");
        $posts = $stmtPosts->fetchAll(PDO::FETCH_ASSOC);

        $this->view('home', [
            'user'             => $user,
            'tours'            => $tours,
            'popularTours'     => $popularTours,
            'regionalTours'    => $regionalTours,
            'destinations'     => $destinations,
            'recommendedTours' => $recommendedTours,
            'reviews'          => $reviews,
            'posts'            => $posts,
            'pageTitle'        => 'Vietnam Travel - Hành trình khám phá chữ S'
        ]);
    }

    public function about()
    {
        $this->view('about', [
            'user'      => $this->getCurrentUser(),
            'pageTitle' => 'Về Chúng Tôi - Câu chuyện Vietnam Travel'
        ]);
    }

    public function communityGuidelines()
    {
        $this->view('community-guidelines', [
            'user'      => $this->getCurrentUser(),
            'pageTitle' => 'Quy định cộng đồng'
        ]);
    }
}
