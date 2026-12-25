<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/User.php';

class AdminController extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        if ($uri !== '/admin/login' && $uri !== '/admin/verify-pin') {
            $this->checkAdminAccess();
        }
    }

    private function checkAdminAccess()
    {
        $isAdmin = $this->isAdmin();
        if (!$isAdmin) {
            if (($_SESSION['role'] ?? '') === 'admin') {
                $this->clearCurrentUserSession();
                $this->redirect('/login');
            }
            $this->redirect('/admin/verify-pin');
        }

        if (!isset($_SESSION['pin_verified']) || $_SESSION['pin_verified'] !== true) {
            $this->redirect('/admin/verify-pin');
        }
    }

    public function showVerifyPin()
    {
        if (!$this->isAdmin()) {
            if (($_SESSION['role'] ?? '') === 'admin') {
                $this->clearCurrentUserSession();
            }
            $this->redirect('/login');
        }
        $csrf_token = $this->getCsrfToken();
        require __DIR__ . '/../views/admin/verify_pin.php';
    }

    public function verifyPin()
    {
        if (!$this->isAdmin()) {
            if (($_SESSION['role'] ?? '') === 'admin') {
                $this->clearCurrentUserSession();
            }
            $this->redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $pin = $_POST['pin'] ?? '';
        $correctPin = $_ENV['ADMIN_PIN'] ?? getenv('ADMIN_PIN') ?: '202509';

        if ($correctPin !== '' && hash_equals($correctPin, $pin)) {
            $_SESSION['pin_verified'] = true;
            $this->redirect('/admin/dashboard');
        } else {
            $error = 'Mã PIN không chính xác!';
            $csrf_token = $this->getCsrfToken();
            require __DIR__ . '/../views/admin/verify_pin.php';
        }
    }

    public function getNotificationApi()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            return;
        }

        $db = Database::getInstance()->getConnection();
        $reports = (int)$db->query("
            SELECT COUNT(*)
            FROM BAO_CAO_VI_PHAM
            WHERE TrangThai = 'CHO_XU_LY'
        ")->fetchColumn();
        $unansweredChats = (int)$db->query("
            SELECT COUNT(*)
            FROM (
                SELECT MaKhachHang,
                       MAX(CASE WHEN UPPER(LoaiNguoiGui) IN ('KHACH', 'CUSTOMER') THEN NgayGui END) AS last_customer_at,
                       MAX(CASE WHEN UPPER(LoaiNguoiGui) = 'ADMIN' THEN NgayGui END) AS last_admin_at
                FROM TIN_NHAN
                GROUP BY MaKhachHang
            ) conversations
            WHERE last_customer_at IS NOT NULL
              AND (last_admin_at IS NULL OR last_customer_at > last_admin_at)
        ")->fetchColumn();
        $pendingBookings = (int)$db->query("
            SELECT COUNT(*)
            FROM DAT_TOUR
            WHERE TrangThaiDon IN ('CHO_XAC_NHAN', 'YEU_CAU_HUY')
        ")->fetchColumn();

        $guideReports = 0;
        try {
            $guideReports = (int)$db->query("
                SELECT COUNT(*)
                FROM bao_cao_sau_tour
                WHERE trang_thai = 'DA_GUI'
            ")->fetchColumn();
        } catch (PDOException $e) {
            if ($e->getCode() !== '42P01') {
                throw $e;
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        echo json_encode([
            'pendingCount'    => $reports + $unansweredChats + $pendingBookings + $guideReports,
            'reports'         => $reports,
            'unansweredChats' => $unansweredChats,
            'pendingBookings' => $pendingBookings,
            'guideReports'    => $guideReports
        ]);
        exit;
    }


    // 1. DASHBOARD TỔNG HỢP (ĐÃ FIX KHỚP VỚI CSDL MỚI)
    public function dashboard()
    {
        $db = Database::getInstance()->getConnection();
        $year = filter_var($_GET['year'] ?? date('Y'), FILTER_VALIDATE_INT) ?: (int)date('Y');

        // Doanh thu thực thu từ các đơn đã thanh toán
        $totalRevenue = $db->query("SELECT COALESCE(SUM(TongTien), 0) FROM DAT_TOUR WHERE TrangThaiThanhToan = 'DA_THANH_TOAN'")->fetchColumn();

        // Tổng số đơn đặt tour còn hiệu lực
        $totalBookings = $db->query("SELECT COUNT(*) FROM DAT_TOUR WHERE TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')")->fetchColumn();

        // Tổng số khách tính từ bảng CHI_TIET_DAT_TOUR (Khắc phục lỗi mất cột TongSoKhach)
        $totalPassengers = $db->query("
            SELECT COALESCE(SUM(ct.SoLuongNguoiLon + ct.SoLuongTreEm), 0) 
            FROM CHI_TIET_DAT_TOUR ct
            JOIN DAT_TOUR dt ON ct.MaDatTour = dt.MaDatTour
            WHERE dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')
        ")->fetchColumn();

        $totalToursCount = $db->query("SELECT COUNT(*) FROM TOUR WHERE TrangThai = 'DANG_BAN'")->fetchColumn();
        $totalPosts      = $db->query("SELECT COUNT(*) FROM BAI_VIET_CONG_DONG WHERE TrangThai = 'HIEN_THI'")->fetchColumn();

        // Biểu đồ doanh thu 12 tháng
        $monthlyRevenue = array_fill(0, 12, 0);
        $monthlyStmt = $db->prepare("
            SELECT EXTRACT(MONTH FROM NgayDat)::INTEGER AS month,
                   COALESCE(SUM(TongTien), 0) AS revenue
            FROM DAT_TOUR
            WHERE TrangThaiThanhToan = 'DA_THANH_TOAN' AND EXTRACT(YEAR FROM NgayDat) = ?
            GROUP BY month
        ");
        $monthlyStmt->execute([$year]);
        foreach ($monthlyStmt->fetchAll(PDO::FETCH_ASSOC) as $monthRow) {
            $monthlyRevenue[(int)$monthRow['month'] - 1] = (float)$monthRow['revenue'] / 1000000;
        }

        $keyword = $_GET['tour_keyword'] ?? '';
        $sortBy  = $_GET['sort_by'] ?? 'revenue_desc';

        // Truy vấn thống kê từng tour (JOIN qua CHI_TIET_DAT_TOUR)
        $sql = "
            SELECT 
                t.MaTour,
                t.TenTour,
                t.DiemDen,
                t.Anhbia,
                COUNT(DISTINCT dt.MaDatTour) FILTER (WHERE dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')) as total_booked,
                COALESCE(SUM(CASE WHEN dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY') THEN (ct.SoLuongNguoiLon + ct.SoLuongTreEm) ELSE 0 END), 0) as total_passengers,
                COALESCE(SUM(CASE WHEN dt.TrangThaiThanhToan = 'DA_THANH_TOAN' THEN ct.ThanhTien ELSE 0 END), 0) as tour_revenue
            FROM TOUR t
            LEFT JOIN LICH_TRINH_TOUR lt ON t.MaTour = lt.MaTour
            LEFT JOIN CHI_TIET_DAT_TOUR ct ON lt.MaLichTrinh = ct.MaLichTrinh
            LEFT JOIN DAT_TOUR dt ON ct.MaDatTour = dt.MaDatTour
            WHERE 1=1
        ";

        $params = [];
        if (!empty($keyword)) {
            $sql .= " AND (t.TenTour ILIKE ? OR t.DiemDen ILIKE ?)";
            $params[] = '%' . $keyword . '%';
            $params[] = '%' . $keyword . '%';
        }

        $sql .= " GROUP BY t.MaTour, t.TenTour, t.DiemDen, t.Anhbia";

        switch ($sortBy) {
            case 'revenue_asc':
                $sql .= " ORDER BY tour_revenue ASC";
                break;
            case 'booked_desc':
                $sql .= " ORDER BY total_booked DESC";
                break;
            case 'booked_asc':
                $sql .= " ORDER BY total_booked ASC";
                break;
            case 'revenue_desc':
            default:
                $sql .= " ORDER BY tour_revenue DESC";
                break;
        }

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $tourStats = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/layout', [
            'totalRevenue'    => $totalRevenue,
            'totalBookings'   => $totalBookings,
            'totalPassengers' => $totalPassengers,
            'totalToursCount' => $totalToursCount,
            'totalPosts'      => $totalPosts,
            'tourStats'       => $tourStats,
            'keyword'         => $keyword,
            'sortBy'          => $sortBy,
            'year'            => $year,
            'monthlyRevenue'  => $monthlyRevenue,
            'totalUsers'      => $db->query("SELECT COUNT(*) FROM KHACH_HANG")->fetchColumn(), // Đã đổi sang KHACH_HANG
            'view'            => 'dashboard'
        ]);
    }

    public function locations()
    {
        $db = Database::getInstance()->getConnection();
        $locations = $db->query("
            SELECT dd.MaDiaDiem AS id, dd.TenDiaDiem AS name, dd.VungMien AS region,
                   COUNT(t.MaTour) AS total_tours
            FROM DIA_DIEM dd
            LEFT JOIN TOUR t ON t.MaDiaDiem = dd.MaDiaDiem
            GROUP BY dd.MaDiaDiem, dd.TenDiaDiem, dd.VungMien
            ORDER BY dd.TenDiaDiem ASC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/layout', [
            'locations' => $locations,
            'view'      => 'locations'
        ]);
    }

    public function storeLocation()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $region = trim($_POST['region'] ?? '');
        $allowedRegions = ['Miền Bắc', 'Miền Trung', 'Miền Nam', 'Tây Nguyên', 'Miền Tây'];
        if ($name === '' || strlen($name) > 255 || !in_array($region, $allowedRegions, true)) {
            $this->redirect('/admin/locations?error=invalid');
        }

        $db = Database::getInstance()->getConnection();
        $id = IdGenerator::generate($db, 'location');
        $stmt = $db->prepare('INSERT INTO DIA_DIEM (MaDiaDiem, TenDiaDiem, VungMien) VALUES (?, ?, ?)');
        $stmt->execute([$id, $name, $region]);
        $this->redirect('/admin/locations?success=created');
    }

    public function updateLocation($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $region = trim($_POST['region'] ?? '');
        $allowedRegions = ['Miền Bắc', 'Miền Trung', 'Miền Nam', 'Tây Nguyên', 'Miền Tây'];
        if ($name === '' || strlen($name) > 255 || !in_array($region, $allowedRegions, true)) {
            $this->redirect('/admin/locations?error=invalid');
        }

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare('UPDATE DIA_DIEM SET TenDiaDiem = ?, VungMien = ? WHERE MaDiaDiem = ?');
        $stmt->execute([$name, $region, $id]);
        $this->redirect('/admin/locations?' . ($stmt->rowCount() ? 'success=updated' : 'error=not_found'));
    }

    public function deleteLocation($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $db = Database::getInstance()->getConnection();
        $tourCount = $db->prepare('SELECT COUNT(*) FROM TOUR WHERE MaDiaDiem = ?');
        $tourCount->execute([$id]);
        if ((int) $tourCount->fetchColumn() > 0) {
            $this->redirect('/admin/locations?error=linked');
        }

        $stmt = $db->prepare('DELETE FROM DIA_DIEM WHERE MaDiaDiem = ?');
        $stmt->execute([$id]);
        $this->redirect('/admin/locations?' . ($stmt->rowCount() ? 'success=deleted' : 'error=not_found'));
    }

    // 2. BÁO CÁO VI PHẠM (ĐÃ ĐỔI SANG KHACH_HANG)
    public function reports()
    {
        $db = Database::getInstance()->getConnection();
        $reports = $db->query("
            SELECT bc.MaBaoCao AS report_id,
                   bc.MaBaiViet AS post_id,
                   bc.LyDo AS reason,
                   bc.NgayBaoCao AS reported_at,
                   reporter.Ten AS reporter_name,
                   author.Ten AS author_name,
                   bv.NoiDung AS post_content,
                   (SELECT COUNT(*) FROM BAO_CAO_VI_PHAM pending
                    WHERE pending.MaBaiViet = bc.MaBaiViet AND pending.TrangThai = 'CHO_XU_LY') AS pending_reports
            FROM BAO_CAO_VI_PHAM bc
            JOIN KHACH_HANG reporter ON bc.MaKhachHang = reporter.MaKhachHang
            JOIN BAI_VIET_CONG_DONG bv ON bc.MaBaiViet = bv.MaBaiViet
            JOIN KHACH_HANG author ON bv.MaKhachHang = author.MaKhachHang
            WHERE bc.TrangThai = 'CHO_XU_LY'
            ORDER BY bc.NgayBaoCao DESC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/layout', [
            'reports' => $reports,
            'view'    => 'reports'
        ]);
    }

    public function guideReports()
    {
        $db = Database::getInstance()->getConnection();
        $status = strtoupper(trim($_GET['status'] ?? 'DA_GUI'));
        if (!in_array($status, ['ALL', 'NHAP', 'DA_GUI', 'DA_XEM'], true)) {
            $status = 'DA_GUI';
        }

        $sql = "
            SELECT r.mabaocao AS report_id,
                   r.malichtrinh AS schedule_id,
                   r.danh_gia_chat_luong AS quality_rating,
                   r.tinh_hinh_doan AS group_notes,
                   r.chi_phi_phat_sinh AS extra_cost,
                   r.gui_toi_bo_phan AS recipient_department,
                   r.kien_nghi AS recommendation,
                   r.trang_thai AS report_status,
                   r.ngay_gui AS created_at,
                   r.ngay_gui AS sent_at,
                   hdv.hoten AS guide_name,
                   t.matour AS tour_id,
                   t.tentour AS tour_name,
                   t.diemden AS destination,
                   lt.ngaydi AS start_date,
                   lt.ngayve AS end_date,
                   COALESCE((
                       SELECT SUM(ct.soluongnguoilon + ct.soluongtreem)
                       FROM dat_tour dt
                       JOIN chi_tiet_dat_tour ct ON ct.madattour = dt.madattour
                       WHERE dt.malichtrinh = r.malichtrinh
                         AND dt.trangthaidon NOT IN ('DA_HUY', 'CONG_TY_HUY')
                   ), 0) AS passenger_count
            FROM bao_cao_sau_tour r
            JOIN huong_dan_vien hdv ON hdv.mahdv = r.mahdv
            JOIN lich_trinh_tour lt ON lt.malichtrinh = r.malichtrinh
            JOIN tour t ON t.matour = lt.matour
        ";
        $params = [];
        if ($status !== 'ALL') {
            $sql .= ' WHERE r.trang_thai = ?';
            $params[] = $status;
        }
        $sql .= " ORDER BY CASE WHEN r.trang_thai = 'DA_GUI' THEN 0 ELSE 1 END,
                           r.ngay_gui DESC NULLS LAST,
                           r.mabaocao DESC";

        try {
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $guideReports = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $reportSchemaMissing = false;
        } catch (PDOException $e) {
            if ($e->getCode() !== '42P01') {
                throw $e;
            }
            $guideReports = [];
            $reportSchemaMissing = true;
        }

        $this->view('admin/layout', [
            'guideReports'        => $guideReports,
            'reportStatus'        => $status,
            'reportSchemaMissing' => $reportSchemaMissing,
            'view'                => 'guide-reports'
        ]);
    }

    public function reviewGuideReport($reportId)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $id = filter_var($reportId, FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            $this->redirect('/admin/guide-reports?error=invalid');
        }

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            UPDATE bao_cao_sau_tour
            SET trang_thai = 'DA_XEM'
            WHERE mabaocao = ? AND trang_thai = 'DA_GUI'
        ");
        $stmt->execute([$id]);
        $this->redirect('/admin/guide-reports?success=guide_report_reviewed');
    }

    public function handleReport($reportId, $action)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        if (!in_array($action, ['delete', 'ignore'], true)) {
            http_response_code(400);
            return;
        }

        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        $stmt = $db->prepare("SELECT MaBaiViet FROM BAO_CAO_VI_PHAM WHERE MaBaoCao = ? AND TrangThai = 'CHO_XU_LY' FOR UPDATE");
        $stmt->execute([$reportId]);
        $postId = $stmt->fetchColumn();

        if (!$postId) {
            $db->rollBack();
            $this->redirect('/admin/reports?error=not_found');
        }

        $lockPost = $db->prepare('SELECT TrangThai FROM BAI_VIET_CONG_DONG WHERE MaBaiViet = ? FOR UPDATE');
        $lockPost->execute([$postId]);
        $postStatus = $lockPost->fetchColumn();

        if ($action === 'delete') {
            $stmtDel = $db->prepare("UPDATE BAI_VIET_CONG_DONG SET TrangThai = 'DA_XOA' WHERE MaBaiViet = ?");
            $stmtDel->execute([$postId]);
            $stmtUpdateRep = $db->prepare("UPDATE BAO_CAO_VI_PHAM SET TrangThai = 'DA_XU_LY' WHERE MaBaiViet = ? AND TrangThai = 'CHO_XU_LY'");
            $stmtUpdateRep->execute([$postId]);
            $db->commit();
            $this->redirect('/admin/reports?success=deleted');
        } else {
            $stmtIgnore = $db->prepare("UPDATE BAO_CAO_VI_PHAM SET TrangThai = 'BO_QUA' WHERE MaBaoCao = ? AND TrangThai = 'CHO_XU_LY'");
            $stmtIgnore->execute([$reportId]);
            $pendingCount = $db->prepare("SELECT COUNT(*) FROM BAO_CAO_VI_PHAM WHERE MaBaiViet = ? AND TrangThai = 'CHO_XU_LY'");
            $pendingCount->execute([$postId]);
            if ($postStatus === 'TAM_AN' && (int) $pendingCount->fetchColumn() < 3) {
                $db->prepare("UPDATE BAI_VIET_CONG_DONG SET TrangThai = 'HIEN_THI' WHERE MaBaiViet = ?")
                    ->execute([$postId]);
            }
            $db->commit();
            $this->redirect('/admin/reports?success=ignored');
        }
    }
    public function users()
    {
        $tab = $_GET['tab'] ?? 'all';
        $search = trim($_GET['search'] ?? '');
        $currentPage = max(1, (int)($_GET['page'] ?? 1));
        $limit = 6;
        $offset = ($currentPage - 1) * $limit;

        $stats = $this->userModel->getCustomerStats();
        $totalRecords = $this->userModel->countCustomersByFilter($tab, $search);
        $totalPages = (int)ceil($totalRecords / $limit);
        $users = $this->userModel->getPaginatedCustomers($tab, $search, $limit, $offset);

        $this->view('admin/layout', [
            'users'        => $users,
            'stats'        => $stats,
            'tab'          => $tab,
            'search'       => $search,
            'currentPage'  => $currentPage,
            'totalPages'   => $totalPages,
            'totalRecords' => $totalRecords,
            'csrf_token'   => $this->getCsrfToken(),
            'view'         => 'users'
        ]);
    }
    public function employees()
    {
        $db = Database::getInstance()->getConnection();
        $employees = $db->query("
            SELECT MaNhanVien AS id,
                   HoTen AS name,
                   Email AS email,
                   SoDienThoai AS phone,
                   VaiTro AS role,
                   COALESCE(TrangThaiNhanVien, 'HOAT_DONG') AS status
            FROM NHAN_VIEN
            UNION ALL
            SELECT mahdv AS id,
                   hoten AS name,
                   email,
                   sodienthoai AS phone,
                   'HUONG_DAN_VIEN' AS role,
                   COALESCE(trangthai, 'HOAT_DONG') AS status
            FROM huong_dan_vien
            ORDER BY name ASC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/layout', [
            'employees' => $employees,
            'view'      => 'employees'
        ]);
    }

    public function storeEmployee()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $name  = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $phone = trim($_POST['phone'] ?? '');
        $role  = strtoupper(trim($_POST['role'] ?? ''));
        $allowedRoles = ['ADMIN', 'HUONG_DAN_VIEN'];

        if (
            $name === '' || mb_strlen($name, 'UTF-8') > 100 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100 ||
            $phone === '' || strlen($phone) > 40 ||
            !in_array($role, $allowedRoles, true)
        ) {
            $this->redirect('/admin/employees?error=invalid');
        }

        $db = Database::getInstance()->getConnection();
        $duplicateCheck = $db->prepare("
            SELECT
                (SELECT COUNT(*) FROM NHAN_VIEN WHERE LOWER(Email) = ? OR LOWER(HoTen) = LOWER(?)) +
                (SELECT COUNT(*) FROM huong_dan_vien WHERE LOWER(email) = ? OR LOWER(hoten) = LOWER(?)) +
                (SELECT COUNT(*) FROM KHACH_HANG WHERE LOWER(Email) = ? OR LOWER(Ten) = LOWER(?))
        ");
        $duplicateCheck->execute([$email, $name, $email, $name, $email, $name]);
        if ((int)$duplicateCheck->fetchColumn() > 0) {
            $this->redirect('/admin/employees?error=duplicate');
        }

        if ($role === 'HUONG_DAN_VIEN') {
            $guideId = IdGenerator::generate($db, 'guide');
            $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $db->prepare("
                INSERT INTO huong_dan_vien (mahdv, hoten, email, matkhau, sodienthoai, trangthai)
                VALUES (?, ?, ?, ?, ?, 'HOAT_DONG')
            ");
            $stmt->execute([$guideId, $name, $email, $hashedPassword, $phone]);
        } else {
            $employeeId = IdGenerator::generate($db, 'employee');
            $stmt = $db->prepare("
                INSERT INTO NHAN_VIEN (MaNhanVien, HoTen, Email, SoDienThoai, VaiTro, TrangThaiNhanVien)
                VALUES (?, ?, ?, ?, ?, 'HOAT_DONG')
            ");
            $stmt->execute([$employeeId, $name, $email, $phone, $role]);
        }

        $this->redirect('/admin/employees?success=created');
    }


    public function updateEmployeeRole()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            $this->respondEmployeeRole(false, 'csrf', 'Phiên làm việc không hợp lệ. Vui lòng tải lại trang.', 403);
        }

        $employeeId = trim($_POST['employee_id'] ?? '');
        $role = strtoupper(trim($_POST['role'] ?? ''));
        if ($employeeId === '' || !in_array($role, ['ADMIN', 'HUONG_DAN_VIEN'], true)) {
            $this->respondEmployeeRole(false, 'invalid_role', 'Vai trò được chọn không hợp lệ.', 422);
        }

        $db = Database::getInstance()->getConnection();
        if ($employeeId === (string)$_SESSION['user_id'] && $role !== 'ADMIN') {
            $this->respondEmployeeRole(false, 'self_role', 'Bạn không thể tự hạ vai trò quản trị của mình.', 409);
        }

        $db->beginTransaction();
        try {
            $activeAdmins = $db->query("
                SELECT MaNhanVien
                FROM NHAN_VIEN
                WHERE UPPER(TRIM(VaiTro)) = 'ADMIN'
                  AND UPPER(COALESCE(TrangThaiNhanVien, 'HOAT_DONG')) = 'HOAT_DONG'
                ORDER BY MaNhanVien
                FOR UPDATE
            ")->fetchAll(PDO::FETCH_COLUMN);

            $findEmployee = $db->prepare("
                SELECT MaNhanVien AS id, HoTen AS name, Email AS email, SoDienThoai AS phone,
                       VaiTro AS role, COALESCE(TrangThaiNhanVien, 'HOAT_DONG') AS status
                FROM NHAN_VIEN
                WHERE MaNhanVien = ?
                FOR UPDATE
            ");
            $findEmployee->execute([$employeeId]);
            $employee = $findEmployee->fetch(PDO::FETCH_ASSOC);

            if ($employee) {
                $isCurrentAdmin = strtoupper(trim((string)$employee['role'])) === 'ADMIN'
                    && strtoupper((string)$employee['status']) === 'HOAT_DONG';

                if ($isCurrentAdmin && $role !== 'ADMIN' && count($activeAdmins) <= 1) {
                    $db->rollBack();
                    $this->respondEmployeeRole(false, 'last_admin', 'Không thể hạ vai trò của quản trị viên cuối cùng.', 409);
                }

                if ($role === 'HUONG_DAN_VIEN') {
                    $newGuideId = IdGenerator::generate($db, 'guide');
                    $hashedPass = password_hash('admin123', PASSWORD_DEFAULT);
                    $db->prepare("
                        INSERT INTO huong_dan_vien (mahdv, hoten, email, matkhau, sodienthoai, trangthai)
                        VALUES (?, ?, ?, ?, ?, ?)
                    ")->execute([
                        $newGuideId,
                        $employee['name'],
                        $employee['email'],
                        $hashedPass,
                        $employee['phone'],
                        $employee['status']
                    ]);

                    $db->exec('SAVEPOINT remove_nv');
                    try {
                        $db->prepare('DELETE FROM NHAN_VIEN WHERE MaNhanVien = ?')->execute([$employeeId]);
                    } catch (PDOException $fkEx) {
                        $db->exec('ROLLBACK TO SAVEPOINT remove_nv');
                        $db->prepare("UPDATE NHAN_VIEN SET VaiTro = 'HUONG_DAN_VIEN', TrangThaiNhanVien = 'NGHI_PHEP' WHERE MaNhanVien = ?")
                            ->execute([$employeeId]);
                    }
                } else {
                    $db->prepare('UPDATE NHAN_VIEN SET VaiTro = ? WHERE MaNhanVien = ?')->execute([$role, $employeeId]);
                }

                $db->commit();
                $this->respondEmployeeRole(true, 'role_updated', 'Đã cập nhật vai trò nhân viên.');
            }

            // Tìm trong bảng huong_dan_vien
            $findGuide = $db->prepare("
                SELECT mahdv AS id, hoten AS name, email, sodienthoai AS phone,
                       COALESCE(trangthai, 'HOAT_DONG') AS status
                FROM huong_dan_vien
                WHERE mahdv = ?
                FOR UPDATE
            ");
            $findGuide->execute([$employeeId]);
            $guide = $findGuide->fetch(PDO::FETCH_ASSOC);

            if (!$guide) {
                $db->rollBack();
                $this->respondEmployeeRole(false, 'employee_not_found', 'Không tìm thấy nhân viên cần cập nhật.', 404);
            }

            if ($role === 'ADMIN') {
                $newEmployeeId = IdGenerator::generate($db, 'employee');
                $db->prepare("
                    INSERT INTO NHAN_VIEN (MaNhanVien, HoTen, Email, SoDienThoai, VaiTro, TrangThaiNhanVien)
                    VALUES (?, ?, ?, ?, 'ADMIN', ?)
                ")->execute([
                    $newEmployeeId,
                    $guide['name'],
                    $guide['email'],
                    $guide['phone'],
                    $guide['status']
                ]);

                $db->exec('SAVEPOINT remove_hdv');
                try {
                    $db->prepare('DELETE FROM huong_dan_vien WHERE mahdv = ?')->execute([$employeeId]);
                } catch (PDOException $fkEx) {
                    $db->exec('ROLLBACK TO SAVEPOINT remove_hdv');
                    $db->prepare("UPDATE huong_dan_vien SET trangthai = 'NGHI_PHEP' WHERE mahdv = ?")->execute([$employeeId]);
                }
            }

            $db->commit();
            $this->respondEmployeeRole(true, 'role_updated', 'Đã cập nhật vai trò nhân viên.');
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log('Employee role update failed: ' . $e->getMessage());
            $this->respondEmployeeRole(false, 'role_update_failed', 'Không thể cập nhật vai trò. Vui lòng thử lại.', 500);
        }
    }

    private function respondEmployeeRole($success, $code, $message, $statusCode = 400)
    {
        if (strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest') {
            $this->json([
                'success' => $success,
                'message' => $message,
                'success_code' => $success ? $code : null
            ], $success ? 200 : $statusCode);
        }

        $this->redirect('/admin/employees?' . ($success ? 'success=' : 'error=') . rawurlencode($code));
    }

    public function updateEmployeeStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $employeeId = trim($_POST['employee_id'] ?? '');
        $status = strtoupper(trim($_POST['status'] ?? ''));
        if ($employeeId === '' || !in_array($status, ['HOAT_DONG', 'NGHI_PHEP'], true)) {
            $this->redirect('/admin/employees?error=invalid_status');
        }

        if ($employeeId === (string)$_SESSION['user_id'] && $status !== 'HOAT_DONG') {
            $this->redirect('/admin/employees?error=self_status');
        }

        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();

        try {
            $activeAdmins = $db->query("
                SELECT MaNhanVien
                FROM NHAN_VIEN
                WHERE UPPER(TRIM(VaiTro)) = 'ADMIN'
                  AND UPPER(COALESCE(TrangThaiNhanVien, 'HOAT_DONG')) = 'HOAT_DONG'
                ORDER BY MaNhanVien
                FOR UPDATE
            ")->fetchAll(PDO::FETCH_COLUMN);

            $findEmployee = $db->prepare("
                SELECT VaiTro, COALESCE(TrangThaiNhanVien, 'HOAT_DONG') AS status
                FROM NHAN_VIEN
                WHERE MaNhanVien = ?
                FOR UPDATE
            ");
            $findEmployee->execute([$employeeId]);
            $employee = $findEmployee->fetch(PDO::FETCH_ASSOC);

            if ($employee) {
                if (
                    strtoupper(trim((string)($employee['vaitro'] ?? $employee['VaiTro'] ?? ''))) === 'ADMIN' &&
                    strtoupper((string)$employee['status']) === 'HOAT_DONG' &&
                    $status !== 'HOAT_DONG' &&
                    count($activeAdmins) <= 1
                ) {
                    $db->rollBack();
                    $this->redirect('/admin/employees?error=last_active_admin');
                }

                $db->prepare("UPDATE NHAN_VIEN SET TrangThaiNhanVien = ? WHERE MaNhanVien = ?")
                    ->execute([$status, $employeeId]);
                $db->commit();
                $this->redirect('/admin/employees?success=status_updated');
            }

            $findGuide = $db->prepare("SELECT 1 FROM huong_dan_vien WHERE mahdv = ? FOR UPDATE");
            $findGuide->execute([$employeeId]);
            if (!$findGuide->fetchColumn()) {
                $db->rollBack();
                $this->redirect('/admin/employees?error=employee_not_found');
            }

            $db->prepare("UPDATE huong_dan_vien SET trangthai = ? WHERE mahdv = ?")
                ->execute([$status, $employeeId]);
            $db->commit();
            $this->redirect('/admin/employees?success=status_updated');
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log('Employee status update failed: ' . $e->getMessage());
            $this->redirect('/admin/employees?error=status_update_failed');
        }
    }

    public function banUser($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT TrangThai FROM KHACH_HANG WHERE MaKhachHang = ?");
        $stmt->execute([$id]);
        $account = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$account) {
            $this->redirect('/admin/users?error=not_found');
        }

        $newStatus = in_array(strtoupper((string) $account['trangthai']), ['KHOA', 'BANNED', 'LOCKED'], true)
            ? 'HOAT_DONG'
            : 'KHOA';
        $db->prepare("UPDATE KHACH_HANG SET TrangThai = ? WHERE MaKhachHang = ?")->execute([$newStatus, $id]);

        $this->redirect('/admin/users?success=status_updated');
    }

    public function showLogin()
    {
        if (($_SESSION['role'] ?? '') === 'admin' && !$this->isAdmin()) {
            $this->clearCurrentUserSession();
        }
        if ($this->isAdmin() && isset($_SESSION['pin_verified'])) {
            $this->redirect('/admin/dashboard');
        }
        $csrf_token = $this->getCsrfToken();
        require_once __DIR__ . '/../views/admin/login.php';
    }

    public function logout()
    {
        if (isset($_SESSION['pin_verified'])) {
            unset($_SESSION['pin_verified']);
        }
        session_unset();
        session_destroy();
        header('Location: /admin/login');
        exit;
    }

    public function tourStats()
    {
        $db = Database::getInstance()->getConnection();

        $totalRevenue    = $db->query("SELECT COALESCE(SUM(TongTien), 0) FROM DAT_TOUR WHERE TrangThaiThanhToan = 'DA_THANH_TOAN'")->fetchColumn();
        $totalBookings   = $db->query("SELECT COUNT(*) FROM DAT_TOUR WHERE TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')")->fetchColumn();
        $totalPassengers = $db->query("
            SELECT COALESCE(SUM(ct.SoLuongNguoiLon + ct.SoLuongTreEm), 0) 
            FROM CHI_TIET_DAT_TOUR ct
            JOIN DAT_TOUR dt ON ct.MaDatTour = dt.MaDatTour
            WHERE dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')
        ")->fetchColumn();

        $keyword = $_GET['tour_keyword'] ?? '';
        $sortBy  = $_GET['sort_by'] ?? 'revenue_desc';

        $sql = "
            SELECT 
                t.MaTour,
                t.TenTour,
                t.DiemDen,
                COUNT(DISTINCT dt.MaDatTour) FILTER (WHERE dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')) as total_booked,
                COALESCE(SUM(CASE WHEN dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY') THEN (ct.SoLuongNguoiLon + ct.SoLuongTreEm) ELSE 0 END), 0) as total_passengers,
                COALESCE(SUM(CASE WHEN dt.TrangThaiThanhToan = 'DA_THANH_TOAN' THEN ct.ThanhTien ELSE 0 END), 0) as tour_revenue,
                COALESCE((SELECT ROUND(AVG(SoSao), 1) FROM DANH_GIA_TOUR WHERE MaTour = t.MaTour), 0) as avg_rating,
                COALESCE((SELECT COUNT(*) FROM DANH_GIA_TOUR WHERE MaTour = t.MaTour), 0) as total_reviews
            FROM TOUR t
            LEFT JOIN LICH_TRINH_TOUR lt ON t.MaTour = lt.MaTour
            LEFT JOIN CHI_TIET_DAT_TOUR ct ON lt.MaLichTrinh = ct.MaLichTrinh
            LEFT JOIN DAT_TOUR dt ON ct.MaDatTour = dt.MaDatTour
            WHERE 1=1
        ";

        $params = [];
        if (!empty($keyword)) {
            $sql .= " AND (t.TenTour ILIKE ? OR t.DiemDen ILIKE ?)";
            $params[] = '%' . $keyword . '%';
            $params[] = '%' . $keyword . '%';
        }

        $sql .= " GROUP BY t.MaTour, t.TenTour, t.DiemDen";

        switch ($sortBy) {
            case 'revenue_asc':
                $sql .= " ORDER BY tour_revenue ASC";
                break;
            case 'booked_desc':
                $sql .= " ORDER BY total_booked DESC";
                break;
            case 'booked_asc':
                $sql .= " ORDER BY total_booked ASC";
                break;
            case 'revenue_desc':
            default:
                $sql .= " ORDER BY tour_revenue DESC";
                break;
        }

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $tourStats = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/layout', [
            'totalRevenue'    => $totalRevenue,
            'totalBookings'   => $totalBookings,
            'totalPassengers' => $totalPassengers,
            'tourStats'       => $tourStats,
            'keyword'         => $keyword,
            'sortBy'          => $sortBy,
            'view'            => 'tours/stats'
        ]);
    }
}
