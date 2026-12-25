<?php
require_once __DIR__ . '/Controller.php';

class GuideController extends Controller
{
    private function getDb()
    {
        return Database::getInstance()->getConnection();
    }

    private function getLoggedGuide()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            header('Location: /login');
            exit;
        }

        $db = $this->getDb();

        // 1. TRUY VẤN VÀO BẢNG RIÊNG HUONG_DAN_VIEN MỚI TÁCH
        $stmt = $db->prepare("
            SELECT mahdv, 
                   mahdv AS manhanvien, -- Tương thích ngược với view
                   hoten, email, sodienthoai, sothe_hdv, ngonngu, hinh_dai_dien,
                   'HDV' AS vaitro,
                   COALESCE(trangthai, 'SAN_SANG') AS trangthainhanvien
            FROM huong_dan_vien
            WHERE mahdv = ?
        ");
        $stmt->execute([$userId]);
        $guide = $stmt->fetch(PDO::FETCH_ASSOC);

        // 2. NẾU CHƯA CÓ TRONG HUONG_DAN_VIEN -> THỬ TÌM TRONG NHAN_VIEN (DỰ PHÒNG)
        if (!$guide) {
            $stmtOld = $db->prepare("
                SELECT manhanvien AS mahdv, manhanvien, hoten, email, sodienthoai, vaitro,
                       'SAN_SANG' AS trangthainhanvien
                FROM nhan_vien
                WHERE manhanvien = ?
            ");
            $stmtOld->execute([$userId]);
            $guide = $stmtOld->fetch(PDO::FETCH_ASSOC);
        }

        if (!$guide) {
            http_response_code(403);
            die("Tài khoản không phải hướng dẫn viên. <a href='/login'>Đăng nhập lại</a>");
        }

        return $guide;
    }

    // TRANG 1: LỊCH DẪN TOUR & XEM CHI TIẾT TOUR
    public function index()
    {
        $guide = $this->getLoggedGuide();
        $guideId = trim($guide['mahdv']);
        $db = $this->getDb();

        $sql = "
            SELECT lt.malichtrinh, lt.matour, lt.ngaydi, lt.ngayve, lt.sochotrong,
                   lt.trangthai,
                   COALESCE(lt.trangthaiphancong, 'CHO_XAC_NHAN') AS trangthaiphancong,
                   lt.lydotuchoi,
                   t.tentour, t.diemden, t.diem_khoi_hanh, t.anhbia, t.songay, t.lichtrinh,
                   COALESCE((
                       SELECT SUM(ct.soluongnguoilon + ct.soluongtreem)
                       FROM chi_tiet_dat_tour ct
                       JOIN dat_tour dt ON ct.madattour = dt.madattour
                       WHERE dt.malichtrinh = lt.malichtrinh
                         AND dt.trangthaidon NOT IN ('DA_HUY', 'CONG_TY_HUY')
                   ), 0) AS total_passengers
            FROM lich_trinh_tour lt
            JOIN tour t ON lt.matour = t.matour
            WHERE lt.mahuongdanvien = ?
            ORDER BY lt.ngaydi ASC
        ";
        $stmt = $db->prepare($sql);
        $stmt->execute([$guideId]);
        $mySchedules = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $selectedScheduleId = $_GET['schedule_id'] ?? ($mySchedules[0]['malichtrinh'] ?? '');
        $selectedTour = null;
        foreach ($mySchedules as $sch) {
            if (trim($sch['malichtrinh']) === trim($selectedScheduleId)) {
                $selectedTour = $sch;
                break;
            }
        }

        $today = date('Y-m-d');
        $totalGuestsToday = 0;
        foreach ($mySchedules as $s) {
            if ($s['ngaydi'] === $today && trim($s['trangthaiphancong']) === 'DA_DONG_Y') {
                $totalGuestsToday += (int)$s['total_passengers'];
            }
        }

        // 👉 NẾU CÓ TRUYỀN schedule_id TRÊN URL -> GỌI VIEW CHI TIẾT (detail.php)
        if (!empty($_GET['schedule_id']) && $selectedTour) {
            $this->view('guide/detail', [
                'guide'              => $guide,
                'mySchedules'        => $mySchedules,
                'selectedTour'       => $selectedTour,
                'selectedScheduleId' => $selectedScheduleId,
                'pageTitle'          => $selectedTour['tentour'] . ' - Chi tiết tour'
            ]);
            return;
        }

        // NẾU KHÔNG -> HIỂN THỊ TRANG DANH SÁCH TỔNG QUAN (index.php)
        $this->view('guide/index', [
            'guide'              => $guide,
            'mySchedules'        => $mySchedules,
            'selectedTour'       => $selectedTour,
            'selectedScheduleId' => $selectedScheduleId,
            'totalGuestsToday'   => $totalGuestsToday,
            'pageTitle'          => 'Lịch dẫn tour - Cổng HDV'
        ]);
    }

    // TRANG 2: ĐIỂM DANH ĐOÀN KHÁCH (ĐÃ TỐI ƯU TỰ ĐỘNG CHỌN TOUR ĐÃ NHẬN & LẤY ĐÚNG ĐIỂM ĐÓN + GHI CHÚ)
    public function checkin()
    {
        $guide = $this->getLoggedGuide();
        $guideId = trim($guide['mahdv']);
        $db = $this->getDb();

        // 1. LẤY TOUR VÀ XẾP TOUR ĐÃ NHẬN LÊN ĐẦU, LOẠI BỎ TOUR ĐÃ TỪ CHỐI / ĐÃ HỦY
        $stmtTour = $db->prepare("
            SELECT lt.malichtrinh, t.tentour, lt.ngaydi, lt.ngayve, t.diemden,
                   COALESCE(lt.trangthaiphancong, 'CHO_XAC_NHAN') AS trangthaiphancong,
                   COALESCE(lt.trangthai, 'SAP_DI') AS trangthai,
                   lt.lydotuchoi,
                   CASE 
                       WHEN UPPER(COALESCE(lt.trangthaiphancong, '')) = 'DA_DONG_Y' AND lt.ngayve >= (CURRENT_DATE - INTERVAL '1 day') THEN 1
                       WHEN UPPER(COALESCE(lt.trangthaiphancong, '')) = 'CHO_XAC_NHAN' AND lt.ngayve >= (CURRENT_DATE - INTERVAL '1 day') THEN 2
                       ELSE 3
                   END AS do_uu_tien
            FROM lich_trinh_tour lt
            JOIN tour t ON lt.matour = t.matour
            WHERE lt.mahuongdanvien = ?
              AND UPPER(COALESCE(lt.trangthaiphancong, '')) <> 'TU_CHOI'
              AND UPPER(COALESCE(lt.trangthai, '')) <> 'DA_HUY'
            ORDER BY do_uu_tien ASC, lt.ngaydi ASC
        ");
        $stmtTour->execute([$guideId]);
        $schedules = $stmtTour->fetchAll(PDO::FETCH_ASSOC);

        // 2. TỰ ĐỘNG CHỌN TOUR THÔNG MINH
        $selectedScheduleId = $_GET['schedule_id'] ?? null;
        if (!$selectedScheduleId) {
            foreach ($schedules as $s) {
                if (strtoupper(trim((string)$s['trangthaiphancong'])) === 'DA_DONG_Y') {
                    $selectedScheduleId = $s['malichtrinh'];
                    break;
                }
            }
            if (!$selectedScheduleId && !empty($schedules)) {
                $selectedScheduleId = $schedules[0]['malichtrinh'];
            }
        }

        $selectedTour = null;
        foreach ($schedules as $s) {
            if (trim($s['malichtrinh']) === trim((string)$selectedScheduleId)) {
                $selectedTour = $s;
                break;
            }
        }

        // 3. LẤY DANH SÁCH HÀNH KHÁCH (TÁCH ĐÚNG ĐIỂM ĐÓN ct.diemdon & GHI CHÚ dt.yeucaudacbiet)
        $passengers = [];
        $isAssignmentAccepted = $selectedTour
            && strtoupper(trim((string)$selectedTour['trangthaiphancong'])) === 'DA_DONG_Y';

        if ($isAssignmentAccepted && !empty($selectedScheduleId)) {
            $stmtPass = $db->prepare("
                SELECT dt.madattour, dt.tennguoilienhe, dt.sdtlienhe, dt.emaillienhe,
                       ct.diemdon AS pickup_address,
                       dt.yeucaudacbiet,
                       t.diem_khoi_hanh,
                       ct.machitiet, ct.soluongnguoilon, ct.soluongtreem,
                       (ct.soluongnguoilon + ct.soluongtreem) AS total_guests,
                       COALESCE(ct.trangthaidiemdanh, 'CHO_DON') AS trangthaidiemdanh,
                       ct.thoigiandiemdanh
                FROM dat_tour dt
                JOIN chi_tiet_dat_tour ct ON dt.madattour = ct.madattour
                JOIN lich_trinh_tour lt ON lt.malichtrinh = dt.malichtrinh
                JOIN tour t ON t.matour = lt.matour
                WHERE dt.malichtrinh = ?
                  AND dt.trangthaidon NOT IN ('DA_HUY', 'CONG_TY_HUY')
                ORDER BY dt.ngaydat ASC
            ");
            $stmtPass->execute([$selectedScheduleId]);
            $passengers = $stmtPass->fetchAll(PDO::FETCH_ASSOC);
        }

        $this->view('guide/checkin', [
            'guide'              => $guide,
            'schedules'          => $schedules,
            'selectedTour'       => $selectedTour,
            'selectedScheduleId' => $selectedScheduleId,
            'passengers'         => $passengers,
            'pageTitle'          => 'Điểm danh đoàn - Cổng HDV'
        ]);
    }

    // TRANG 3: THỐNG KÊ HOẠT ĐỘNG
    public function statistics()
    {
        $guide = $this->getLoggedGuide();
        $db = $this->getDb();
        $guideId = trim($guide['mahdv']);

        $currentYear = (int)date('Y');
        $year = filter_var($_GET['year'] ?? $currentYear, FILTER_VALIDATE_INT);
        $year = ($year !== false && $year >= 2000 && $year <= $currentYear + 2) ? $year : $currentYear;
        $period = $_GET['period'] ?? 'year';
        if (!in_array($period, ['year', 'quarter', 'month'], true)) {
            $period = 'year';
        }
        $quarter = filter_var($_GET['quarter'] ?? (int)ceil((int)date('n') / 3), FILTER_VALIDATE_INT);
        $quarter = ($quarter !== false && $quarter >= 1 && $quarter <= 4) ? $quarter : (int)ceil((int)date('n') / 3);
        $month = filter_var($_GET['month'] ?? (int)date('n'), FILTER_VALIDATE_INT);
        $month = ($month !== false && $month >= 1 && $month <= 12) ? $month : (int)date('n');

        if ($period === 'quarter') {
            $startMonth = (($quarter - 1) * 3) + 1;
            $rangeStart = new DateTimeImmutable(sprintf('%04d-%02d-01', $year, $startMonth));
            $rangeEnd = $rangeStart->modify('+3 months');
        } elseif ($period === 'month') {
            $rangeStart = new DateTimeImmutable(sprintf('%04d-%02d-01', $year, $month));
            $rangeEnd = $rangeStart->modify('+1 month');
        } else {
            $rangeStart = new DateTimeImmutable(sprintf('%04d-01-01', $year));
            $rangeEnd = $rangeStart->modify('+1 year');
        }

        $dateFrom = $rangeStart->format('Y-m-d');
        $dateTo = $rangeEnd->format('Y-m-d');
        $baseWhere = "
            FROM lich_trinh_tour lt
            WHERE lt.mahuongdanvien = ?
              AND UPPER(COALESCE(lt.trangthaiphancong, '')) = 'DA_DONG_Y'
              AND UPPER(COALESCE(lt.trangthai, '')) <> 'DA_HUY'
              AND lt.ngayve >= ?
              AND lt.ngayve < ?
        ";

        $summaryStmt = $db->prepare("
            SELECT COUNT(*) FILTER (
                       WHERE UPPER(COALESCE(lt.trangthai, '')) = 'HOAN_THANH'
                   ) AS completed_tours,
                   COUNT(*) FILTER (
                       WHERE lt.ngayve < CURRENT_DATE
                          OR UPPER(COALESCE(lt.trangthai, '')) = 'HOAN_THANH'
                   ) AS ended_tours,
                   COALESCE(SUM(CASE
                       WHEN UPPER(COALESCE(lt.trangthai, '')) = 'HOAN_THANH' THEN COALESCE((
                           SELECT SUM(ct.soluongnguoilon + ct.soluongtreem)
                           FROM dat_tour dt
                           JOIN chi_tiet_dat_tour ct ON ct.madattour = dt.madattour
                           WHERE dt.malichtrinh = lt.malichtrinh
                             AND dt.trangthaidon NOT IN ('DA_HUY', 'CONG_TY_HUY')
                       ), 0)
                       ELSE 0
                   END), 0) AS passengers
            {$baseWhere}
        ");
        $summaryStmt->execute([$guideId, $dateFrom, $dateTo]);
        $summary = $summaryStmt->fetch(PDO::FETCH_ASSOC) ?: [];
        $completedTours = (int)($summary['completed_tours'] ?? 0);
        $endedTours = (int)($summary['ended_tours'] ?? 0);
        $completionRate = $endedTours > 0 ? round(($completedTours / $endedTours) * 100, 1) : 0;

        $ratingStmt = $db->prepare("
            SELECT ROUND(AVG(dg.sosao)::numeric, 1) AS average_rating,
                   COUNT(DISTINCT dg.madanhgia) AS review_count
            FROM danh_gia_tour dg
            JOIN dat_tour dt ON dt.madattour = dg.madattour
            JOIN lich_trinh_tour lt ON lt.malichtrinh = dt.malichtrinh
            WHERE lt.mahuongdanvien = ?
              AND UPPER(COALESCE(lt.trangthaiphancong, '')) = 'DA_DONG_Y'
              AND UPPER(COALESCE(lt.trangthai, '')) = 'HOAN_THANH'
              AND lt.ngayve >= ?
              AND lt.ngayve < ?
              AND dt.trangthaidon NOT IN ('DA_HUY', 'CONG_TY_HUY')
        ");
        $ratingStmt->execute([$guideId, $dateFrom, $dateTo]);
        $ratingStats = $ratingStmt->fetch(PDO::FETCH_ASSOC) ?: [];

        $monthlyStmt = $db->prepare("
            SELECT EXTRACT(MONTH FROM lt.ngayve)::INTEGER AS month_number, COUNT(*) AS trip_count
            {$baseWhere}
              AND UPPER(COALESCE(lt.trangthai, '')) = 'HOAN_THANH'
            GROUP BY EXTRACT(MONTH FROM lt.ngayve)
            ORDER BY month_number
        ");
        $monthlyStmt->execute([$guideId, $dateFrom, $dateTo]);
        $monthlyCounts = [];
        foreach ($monthlyStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $monthlyCounts[(int)$row['month_number']] = (int)$row['trip_count'];
        }

        $chart = [];
        $cursor = $rangeStart;
        while ($cursor < $rangeEnd) {
            $monthNumber = (int)$cursor->format('n');
            $chart[] = [
                'label' => $cursor->format('m/Y'),
                'count' => $monthlyCounts[$monthNumber] ?? 0
            ];
            $cursor = $cursor->modify('+1 month');
        }

        $destinationStmt = $db->prepare("
            SELECT COALESCE(NULLIF(t.diemden, ''), 'Chưa xác định') AS destination,
                   COUNT(*) AS trip_count
            FROM lich_trinh_tour lt
            JOIN tour t ON t.matour = lt.matour
            WHERE lt.mahuongdanvien = ?
              AND UPPER(COALESCE(lt.trangthaiphancong, '')) = 'DA_DONG_Y'
              AND UPPER(COALESCE(lt.trangthai, '')) = 'HOAN_THANH'
              AND lt.ngayve >= ?
              AND lt.ngayve < ?
            GROUP BY t.diemden
            ORDER BY trip_count DESC, destination ASC
            LIMIT 5
        ");
        $destinationStmt->execute([$guideId, $dateFrom, $dateTo]);
        $destinations = $destinationStmt->fetchAll(PDO::FETCH_ASSOC);

        $recentStmt = $db->prepare("
            SELECT lt.malichtrinh AS schedule_id, t.tentour AS tour_name,
                   t.diemden AS destination, lt.ngaydi AS start_date, lt.ngayve AS end_date,
                   COALESCE((
                       SELECT SUM(ct.soluongnguoilon + ct.soluongtreem)
                       FROM dat_tour dt
                       JOIN chi_tiet_dat_tour ct ON ct.madattour = dt.madattour
                       WHERE dt.malichtrinh = lt.malichtrinh
                         AND dt.trangthaidon NOT IN ('DA_HUY', 'CONG_TY_HUY')
                   ), 0) AS passenger_count,
                   (
                       SELECT ROUND(AVG(dg.sosao)::numeric, 1)
                       FROM danh_gia_tour dg
                       JOIN dat_tour dt ON dt.madattour = dg.madattour
                       WHERE dt.malichtrinh = lt.malichtrinh
                   ) AS average_rating
            FROM lich_trinh_tour lt
            JOIN tour t ON t.matour = lt.matour
            WHERE lt.mahuongdanvien = ?
              AND UPPER(COALESCE(lt.trangthaiphancong, '')) = 'DA_DONG_Y'
              AND UPPER(COALESCE(lt.trangthai, '')) = 'HOAN_THANH'
              AND lt.ngayve >= ?
              AND lt.ngayve < ?
            ORDER BY lt.ngayve DESC
            LIMIT 5
        ");
        $recentStmt->execute([$guideId, $dateFrom, $dateTo]);
        $recentTrips = $recentStmt->fetchAll(PDO::FETCH_ASSOC);

        $yearsStmt = $db->prepare("
            SELECT DISTINCT EXTRACT(YEAR FROM ngayve)::INTEGER AS tour_year
            FROM lich_trinh_tour
            WHERE mahuongdanvien = ?
            ORDER BY tour_year DESC
        ");
        $yearsStmt->execute([$guideId]);
        $availableYears = array_map('intval', $yearsStmt->fetchAll(PDO::FETCH_COLUMN));
        if (!in_array($year, $availableYears, true)) {
            $availableYears[] = $year;
        }
        rsort($availableYears);

        $this->view('guide/statistics', [
            'guide'          => $guide,
            'year'           => $year,
            'period'         => $period,
            'quarter'        => $quarter,
            'month'          => $month,
            'dateFrom'       => $dateFrom,
            'dateTo'         => $dateTo,
            'availableYears' => $availableYears,
            'completedTours' => $completedTours,
            'passengerCount' => (int)($summary['passengers'] ?? 0),
            'averageRating'  => $ratingStats['average_rating'] ?? null,
            'reviewCount'    => (int)($ratingStats['review_count'] ?? 0),
            'completionRate' => $completionRate,
            'chart'          => $chart,
            'destinations'   => $destinations,
            'recentTrips'    => $recentTrips,
            'pageTitle'      => 'Thống kê hoạt động dẫn tour'
        ]);
    }

    // TRANG 4: BÁO CÁO SAU TOUR
    public function reports()
    {
        $guide = $this->getLoggedGuide();
        $guideId = trim($guide['mahdv']);
        $db = $this->getDb();

        try {
            $stmt = $db->prepare("
                SELECT lt.malichtrinh AS schedule_id, t.tentour AS tour_name,
                       t.diemden AS destination, lt.ngaydi AS start_date, lt.ngayve AS end_date,
                       lt.trangthai AS tour_status,
                       COALESCE((
                           SELECT SUM(ct.soluongnguoilon + ct.soluongtreem)
                           FROM dat_tour dt
                           JOIN chi_tiet_dat_tour ct ON ct.madattour = dt.madattour
                           WHERE dt.malichtrinh = lt.malichtrinh
                             AND dt.trangthaidon NOT IN ('DA_HUY', 'CONG_TY_HUY')
                       ), 0) AS passenger_count,
                       r.mabaocao AS report_id, r.danh_gia_chat_luong AS quality_rating,
                       r.tinh_hinh_doan AS group_notes, r.chi_phi_phat_sinh AS extra_cost,
                       r.gui_toi_bo_phan AS recipient_department, r.kien_nghi AS recommendation,
                       r.trang_thai AS report_status, r.ngay_gui AS report_sent_at
                FROM lich_trinh_tour lt
                JOIN tour t ON t.matour = lt.matour
                LEFT JOIN bao_cao_sau_tour r
                  ON r.malichtrinh = lt.malichtrinh AND r.mahdv = ?
                WHERE lt.mahuongdanvien = ?
                  AND UPPER(COALESCE(lt.trangthaiphancong, '')) = 'DA_DONG_Y'
                  AND UPPER(COALESCE(lt.trangthai, '')) <> 'DA_HUY'
                  AND (UPPER(COALESCE(lt.trangthai, '')) = 'HOAN_THANH' OR lt.ngayve < CURRENT_DATE)
                ORDER BY lt.ngayve DESC
            ");
            $stmt->execute([$guideId, $guideId]);
            $reportableSchedules = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $reportableSchedules = [];
        }

        $selectedScheduleId = trim((string)($_GET['schedule_id'] ?? ''));
        $selectedSchedule = null;
        foreach ($reportableSchedules as $schedule) {
            if ($selectedScheduleId !== '' && trim((string)$schedule['schedule_id']) === $selectedScheduleId) {
                $selectedSchedule = $schedule;
                break;
            }
        }
        if ($selectedSchedule === null && $reportableSchedules) {
            $selectedSchedule = $reportableSchedules[0];
            $selectedScheduleId = trim((string)$selectedSchedule['schedule_id']);
        }

        $this->view('guide/reports', [
            'guide'               => $guide,
            'reportableSchedules' => $reportableSchedules,
            'selectedSchedule'    => $selectedSchedule,
            'selectedScheduleId'  => $selectedScheduleId,
            'recentReports'       => array_slice(array_values(array_filter(
                $reportableSchedules,
                static function ($schedule) {
                    return !empty($schedule['report_id']);
                }
            )), 0, 5),
            'pageTitle'           => 'Báo cáo hoàn thành lịch trình'
        ]);
    }

    public function saveReport()
    {
        $guide = $this->getLoggedGuide();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            $this->redirect('/guide/reports?error=csrf');
        }

        $guideId = trim($guide['mahdv']);
        $scheduleId = trim($_POST['schedule_id'] ?? '');
        $action = $_POST['report_action'] ?? '';
        $qualityRating = trim($_POST['quality_rating'] ?? '');
        $groupNotes = trim($_POST['group_notes'] ?? '');
        $department = trim($_POST['recipient_department'] ?? 'QUAN_TRI_VIEN');
        $recommendation = trim($_POST['recommendation'] ?? '');
        $extraCost = filter_var($_POST['extra_cost'] ?? 0, FILTER_VALIDATE_FLOAT);

        $allowedQuality = ['', 'HOAN_THANH_TOT', 'PHAT_SINH_NHE', 'CAN_LUU_Y', 'CAN_XU_LY_GAP'];
        $allowedDepts = ['QUAN_TRI_VIEN', 'DIEU_HANH', 'KE_TOAN'];

        if (
            $scheduleId === '' ||
            !in_array($action, ['draft', 'submit'], true) ||
            !in_array($qualityRating, $allowedQuality, true) ||
            !in_array($department, $allowedDepts, true) ||
            $extraCost === false || $extraCost < 0 ||
            ($action === 'submit' && ($qualityRating === '' || $groupNotes === ''))
        ) {
            $this->redirect('/guide/reports?schedule_id=' . rawurlencode($scheduleId) . '&error=invalid_report');
        }

        $db = $this->getDb();
        $db->beginTransaction();
        try {
            $scheduleStmt = $db->prepare("
                SELECT 1
                FROM lich_trinh_tour
                WHERE malichtrinh = ?
                  AND mahuongdanvien = ?
                  AND UPPER(COALESCE(trangthaiphancong, '')) = 'DA_DONG_Y'
                  AND UPPER(COALESCE(trangthai, '')) <> 'DA_HUY'
                  AND (UPPER(COALESCE(trangthai, '')) = 'HOAN_THANH' OR ngayve < CURRENT_DATE)
            ");
            $scheduleStmt->execute([$scheduleId, $guideId]);
            if (!$scheduleStmt->fetchColumn()) {
                $db->rollBack();
                $this->redirect('/guide/reports?error=unauthorized_schedule');
            }

            $existingStmt = $db->prepare("
                SELECT mabaocao, trang_thai
                FROM bao_cao_sau_tour
                WHERE malichtrinh = ? AND mahdv = ?
                FOR UPDATE
            ");
            $existingStmt->execute([$scheduleId, $guideId]);
            $existing = $existingStmt->fetch(PDO::FETCH_ASSOC);

            if ($existing && in_array(strtoupper((string)$existing['trang_thai']), ['DA_GUI', 'DA_XEM'], true)) {
                $db->rollBack();
                $this->redirect('/guide/reports?schedule_id=' . rawurlencode($scheduleId) . '&error=already_submitted');
            }

            $reportStatus = ($action === 'submit') ? 'DA_GUI' : 'NHAP';

            if ($existing) {
                $saveStmt = $db->prepare("
                    UPDATE bao_cao_sau_tour
                    SET danh_gia_chat_luong = ?, tinh_hinh_doan = ?, chi_phi_phat_sinh = ?,
                        gui_toi_bo_phan = ?, kien_nghi = ?, trang_thai = ?, ngay_gui = CURRENT_TIMESTAMP
                    WHERE mabaocao = ?
                ");
                $saveStmt->execute([
                    $qualityRating ?: null,
                    $groupNotes,
                    $extraCost,
                    $department,
                    $recommendation,
                    $reportStatus,
                    $existing['mabaocao']
                ]);
            } else {
                $saveStmt = $db->prepare("
                    INSERT INTO bao_cao_sau_tour (
                        malichtrinh, mahdv, danh_gia_chat_luong,
                        tinh_hinh_doan, chi_phi_phat_sinh, gui_toi_bo_phan, kien_nghi,
                        trang_thai, ngay_gui
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)
                ");
                $saveStmt->execute([
                    $scheduleId,
                    $guideId,
                    $qualityRating ?: null,
                    $groupNotes,
                    $extraCost,
                    $department,
                    $recommendation,
                    $reportStatus
                ]);
            }

            $db->commit();
            $this->redirect('/guide/reports?schedule_id=' . rawurlencode($scheduleId) . '&success=' . ($action === 'submit' ? 'report_submitted' : 'report_saved'));
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $this->redirect('/guide/reports?schedule_id=' . rawurlencode($scheduleId) . '&error=' . rawurlencode($e->getMessage()));
        }
    }

    // XỬ LÝ ĐIỂM DANH (TOGGLE CHECKIN)
    public function toggleCheckin()
    {
        header('Content-Type: application/json; charset=utf-8');
        $guide      = $this->getLoggedGuide();
        $guideId    = trim($guide['mahdv']);
        $detailId   = $_POST['detail_id'] ?? '';
        $scheduleId = $_POST['schedule_id'] ?? '';
        $status     = $_POST['status'] ?? 'DA_LEN_XE';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            echo json_encode(['success' => false, 'message' => 'Phiên làm việc hết hạn. Vui lòng tải lại trang.']);
            http_response_code(403);
            exit;
        }

        $db = $this->getDb();
        $check = $db->prepare("
            SELECT 1 FROM lich_trinh_tour
            WHERE malichtrinh = ? AND mahuongdanvien = ? AND trangthaiphancong = 'DA_DONG_Y'
        ");
        $check->execute([$scheduleId, $guideId]);
        if (!$check->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Bạn chưa nhận hoặc không được phân công tour này.']);
            http_response_code(403);
            exit;
        }

        $stmt = $db->prepare("
            UPDATE chi_tiet_dat_tour 
            SET trangthaidiemdanh = ?, 
                thoigiandiemdanh = (CASE WHEN ? = 'DA_LEN_XE' THEN NOW() ELSE NULL END)
            WHERE machitiet = ?
        ");
        $stmt->execute([$status, $status, $detailId]);

        echo json_encode(['success' => true, 'status' => $status]);
        exit;
    }

    // NHẬN TOUR
    public function accept()
    {
        $guide = $this->getLoggedGuide();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }
        $guideId    = trim($guide['mahdv']);
        $scheduleId = $_POST['schedule_id'] ?? '';

        if (!empty($scheduleId)) {
            $db = $this->getDb();
            $stmt = $db->prepare("
                UPDATE lich_trinh_tour
                SET trangthaiphancong = 'DA_DONG_Y', lydotuchoi = NULL
                WHERE malichtrinh = ? AND mahuongdanvien = ?
            ");
            $stmt->execute([$scheduleId, $guideId]);
        }
        header("Location: /guide?schedule_id=" . urlencode($scheduleId));
        exit;
    }

    // TỪ CHỐI TOUR
    public function reject()
    {
        $guide = $this->getLoggedGuide();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }
        $guideId    = trim($guide['mahdv']);
        $scheduleId = $_POST['schedule_id'] ?? '';
        $reason     = trim($_POST['reason'] ?? 'Bận việc cá nhân');

        if (!empty($scheduleId)) {
            $db = $this->getDb();
            $stmt = $db->prepare("
                UPDATE lich_trinh_tour
                SET trangthaiphancong = 'TU_CHOI', lydotuchoi = ?
                WHERE malichtrinh = ? AND mahuongdanvien = ?
            ");
            $stmt->execute([$reason, $scheduleId, $guideId]);
        }
        header("Location: /guide?schedule_id=" . urlencode($scheduleId));
        exit;
    }

    // CẬP NHẬT TIẾN ĐỘ
    public function updateTourStatus()
    {
        $guide = $this->getLoggedGuide();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }
        $guideId    = trim($guide['mahdv']);
        $scheduleId = $_POST['schedule_id'] ?? '';
        $status     = $_POST['status'] ?? '';

        if (!empty($scheduleId) && in_array($status, ['DANG_DI', 'HOAN_THANH'], true)) {
            $db = $this->getDb();
            $stmt = $db->prepare("
                UPDATE lich_trinh_tour
                SET trangthai = ?
                WHERE malichtrinh = ? AND mahuongdanvien = ? AND trangthaiphancong = 'DA_DONG_Y'
            ");
            $stmt->execute([$status, $scheduleId, $guideId]);
        }
        header("Location: /guide?schedule_id=" . urlencode($scheduleId));
        exit;
    }
}
