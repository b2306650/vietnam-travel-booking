<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Tour.php';
require_once __DIR__ . '/../helpers/UploadTrait.php';
require_once __DIR__ . '/../helpers/ScheduleCancellationService.php';

class AdminTourController extends Controller
{
    use UploadTrait;
    private $tourModel;

    public function __construct()
    {
        $this->tourModel = new Tour();
        if (!$this->isAdmin()) {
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

    public function index()
    {
        $db = Database::getInstance()->getConnection();

        $sql = "
            SELECT t.*, t.diem_khoi_hanh,
                   COALESCE(dd.TenDiaDiem, 'Chưa xác định') AS TenDiaDiem, 
                   COALESCE(dd.VungMien, 'Việt Nam') AS VungMien,
                   COALESCE((
                       SELECT MIN(gv.GiaTien)
                       FROM GIA_VE_TOUR gv 
                       JOIN LICH_TRINH_TOUR lt ON gv.MaLichTrinh = lt.MaLichTrinh
                       WHERE lt.MaTour = t.MaTour AND gv.LoaiKhach = 'NGUOI_LON'
                   ), 0) AS base_price
            FROM TOUR t 
            LEFT JOIN DIA_DIEM dd ON UPPER(t.MaDiaDiem) = UPPER(dd.MaDiaDiem)
            ORDER BY t.NgayTao DESC NULLS LAST, t.MaTour DESC
        ";

        $tours = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/layout', [
            'tours' => $tours,
            'view'  => 'tours/index'
        ]);
    }

    public function create()
    {
        $db = Database::getInstance()->getConnection();
        $locations = $db->query("SELECT * FROM DIA_DIEM ORDER BY TenDiaDiem ASC")->fetchAll(PDO::FETCH_ASSOC);
        $guides = $db->query("
            SELECT mahdv AS MaNhanVien, hoten AS HoTen, sodienthoai AS SoDienThoai 
            FROM HUONG_DAN_VIEN 
            ORDER BY hoten ASC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $departureMap = [];
        try {
            $pickupRows = $db->query("SELECT thanh_pho, ten_diem_don FROM diem_don_mac_dinh ORDER BY thanh_pho ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($pickupRows as $row) {
                $city = trim((string)$row['thanh_pho']);
                if ($city !== '') {
                    $departureMap[$city][] = $row['ten_diem_don'];
                }
            }
        } catch (Throwable $e) {
        }

        $this->view('admin/layout', [
            'locations'    => $locations,
            'guides'       => $guides,
            'departureMap' => $departureMap,
            'csrf_token'   => $this->getCsrfToken(),
            'view'         => 'tours/create'
        ]);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code($_SERVER['REQUEST_METHOD'] === 'POST' ? 403 : 405);
            return;
        }

        $guideList   = $_POST['schedule_guides'] ?? [];
        $title       = trim($_POST['title'] ?? '');
        $maDiaDiem   = trim($_POST['ma_dia_diem'] ?? '');
        $departurePoint = trim($_POST['diem_khoi_hanh'] ?? '');
        if ($departurePoint === '__custom__') {
            $departurePoint = trim($_POST['diem_khoi_hanh_custom'] ?? '');
        }
        $destination = trim($_POST['destination'] ?? '');
        $theme       = trim($_POST['theme'] ?? 'Khám phá');
        $description = trim($_POST['description'] ?? '');
        $diemDonChiTiet = trim($_POST['diem_don_chi_tiet'] ?? '');
        $capacity    = (int)($_POST['capacity'] ?? 30);
        if ($capacity <= 0) $capacity = 30;

        $startDates   = $_POST['start_dates'] ?? [];
        $endDates     = $_POST['end_dates'] ?? [];
        $seatsList    = $_POST['schedule_seats'] ?? [];
        $adultPrices  = $_POST['schedule_adult_prices'] ?? [];
        $childPrices  = $_POST['schedule_child_prices'] ?? [];

        $validSchedules = [];
        $maxDuration = 1;

        for ($i = 0; $i < count($startDates); $i++) {
            $sDate   = trim($startDates[$i] ?? '');
            $eDate   = trim($endDates[$i] ?? '');
            $seats   = !empty($seatsList[$i]) ? (int)$seatsList[$i] : $capacity;
            $adPrice = filter_var($adultPrices[$i] ?? 0, FILTER_VALIDATE_FLOAT);
            $chPrice = filter_var($childPrices[$i] ?? 0, FILTER_VALIDATE_FLOAT);
            $maHDV   = !empty($guideList[$i]) ? trim($guideList[$i]) : null;
            if ($sDate !== '' && $eDate !== '' && $adPrice > 0) {
                $start = DateTimeImmutable::createFromFormat('!Y-m-d', $sDate);
                $end   = DateTimeImmutable::createFromFormat('!Y-m-d', $eDate);

                if ($start && $end && $end >= $start) {
                    $dur = $start->diff($end)->days + 1;
                    if ($dur > $maxDuration) $maxDuration = $dur;

                    $validSchedules[] = [
                        'start'       => $sDate,
                        'end'         => $eDate,
                        'seats'       => $seats > 0 ? $seats : 25,
                        'adult_price' => $adPrice,
                        'child_price' => $chPrice >= 0 ? $chPrice : 0,
                        'guide_id'    => $maHDV
                    ];
                }
            }
        }

        if (
            $title === '' || strlen($title) > 255 || $destination === '' ||
            $maDiaDiem === '' || $departurePoint === '' || empty($validSchedules)
        ) {
            header('Content-Type: application/json; charset=utf-8', true, 400);
            echo json_encode(['status' => 'error', 'message' => 'Vui lòng điền đầy đủ thông tin và ít nhất một đợt khởi hành kèm giá vé!']);
            exit;
        }

        $coverImage = 'https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&w=800&q=80';
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $uploadedCover = $this->handleUpload($_FILES['cover_image'], 'tours');
            if ($uploadedCover) {
                $coverImage = $uploadedCover;
            }
        }

        $itineraryList = [];
        $titles = $_POST['timeline_title'] ?? [];
        $contents = $_POST['timeline_content'] ?? [];
        for ($i = 0; $i < count($titles); $i++) {
            if (!empty($titles[$i])) {
                $itineraryList[] = [
                    'day'     => $i + 1,
                    'title'   => $titles[$i],
                    'content' => $contents[$i] ?? ''
                ];
            }
        }
        $itineraryJson = json_encode($itineraryList, JSON_UNESCAPED_UNICODE);

        $db = Database::getInstance()->getConnection();
        $locationStmt = $db->prepare('SELECT 1 FROM DIA_DIEM WHERE MaDiaDiem = ?');
        $locationStmt->execute([$maDiaDiem]);
        if (!$locationStmt->fetchColumn() || mb_strlen($departurePoint, 'UTF-8') > 100) {
            header('Content-Type: application/json; charset=utf-8', true, 422);
            echo json_encode(['status' => 'error', 'message' => 'Địa danh hoặc điểm khởi hành không hợp lệ.']);
            exit;
        }

        foreach ($validSchedules as $schedule) {
            if (!empty($schedule['guide_id']) && !$this->isGuideEmployee($db, $schedule['guide_id'])) {
                header('Content-Type: application/json; charset=utf-8', true, 422);
                echo json_encode(['status' => 'error', 'message' => 'Hướng dẫn viên được chọn không hợp lệ.']);
                exit;
            }
        }

        $db->beginTransaction();

        try {
            $maTour = IdGenerator::generate($db, 'tour');
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title))) . '-' . time();

            $stmt = $db->prepare("
                INSERT INTO TOUR (MaTour, MaDiaDiem, diem_khoi_hanh, diem_don_chi_tiet, TenTour, DuongDan, DiemDen, ChuDe, SoNgay, SoChoToiDa, Anhbia, MoTa, LichTrinh, TrangThai, NgayTao)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'DANG_BAN', CURRENT_TIMESTAMP)
            ");
            $stmt->execute([
                $maTour,
                $maDiaDiem,
                $departurePoint,
                $diemDonChiTiet !== '' ? $diemDonChiTiet : null,
                $title,
                $slug,
                $destination,
                $theme,
                $maxDuration,
                $capacity,
                $coverImage,
                $description,
                $itineraryJson
            ]);

            if (isset($_FILES['gallery_images']) && !empty($_FILES['gallery_images']['name'][0])) {
                $files = $_FILES['gallery_images'];
                $totalFiles = count($files['name']);

                for ($i = 0; $i < $totalFiles; $i++) {
                    if ($files['error'][$i] === UPLOAD_ERR_OK) {
                        $singleFile = [
                            'name'     => $files['name'][$i],
                            'type'     => $files['type'][$i],
                            'tmp_name' => $files['tmp_name'][$i],
                            'error'    => $files['error'][$i],
                            'size'     => $files['size'][$i]
                        ];

                        $galleryPath = $this->handleUpload($singleFile, 'tours');
                        if ($galleryPath) {
                            $maHinhAnh = IdGenerator::generate($db, 'tour_image');
                            $stmtImg = $db->prepare("
                                INSERT INTO HINH_ANH_TOUR (MaHinhAnh, MaTour, DuongDanAnh, GhiChu)
                                VALUES (?, ?, ?, ?)
                            ");
                            $stmtImg->execute([$maHinhAnh, $maTour, $galleryPath, 'Ảnh chi tiết']);
                        }
                    }
                }
            }

            foreach ($validSchedules as $sch) {
                $maLichTrinh = IdGenerator::generate($db, 'schedule');
                $maHDV = !empty($sch['guide_id']) ? $sch['guide_id'] : null;
                $trangThaiPhanCong = $maHDV ? 'CHO_XAC_NHAN' : null;

                $stmtLT = $db->prepare("
                    INSERT INTO LICH_TRINH_TOUR (MaLichTrinh, MaTour, NgayDi, NgayVe, SoChoTrong, TrangThai, MaHuongDanVien, TrangThaiPhanCong)
                    VALUES (?, ?, ?, ?, ?, 'CON_CHO', ?, ?)
                ");
                $stmtLT->execute([
                    $maLichTrinh,
                    $maTour,
                    $sch['start'],
                    $sch['end'],
                    $sch['seats'],
                    $maHDV,
                    $trangThaiPhanCong
                ]);

                $maGiaNL = IdGenerator::generate($db, 'ticket_price');
                $stmtGiaNL = $db->prepare("INSERT INTO GIA_VE_TOUR (MaGiaVe, MaLichTrinh, LoaiKhach, GiaTien) VALUES (?, ?, 'NGUOI_LON', ?)");
                $stmtGiaNL->execute([$maGiaNL, $maLichTrinh, $sch['adult_price']]);

                $maGiaTE = IdGenerator::generate($db, 'ticket_price');
                $stmtGiaTE = $db->prepare("INSERT INTO GIA_VE_TOUR (MaGiaVe, MaLichTrinh, LoaiKhach, GiaTien) VALUES (?, ?, 'TRE_EM', ?)");
                $stmtGiaTE->execute([$maGiaTE, $maLichTrinh, $sch['child_price']]);
            }
            $db->commit();

            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['status' => 'success', 'redirect' => '/admin/tours?success=created']);
            exit;
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            header('Content-Type: application/json; charset=utf-8', true, 500);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit;
        }
    }

    public function toggleStatus($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code($_SERVER['REQUEST_METHOD'] === 'POST' ? 403 : 405);
            return;
        }
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT TrangThai FROM TOUR WHERE MaTour = ?");
        $stmt->execute([$id]);
        $currentStatus = $stmt->fetchColumn();

        if ($currentStatus === false) {
            $this->redirect('/admin/tours?error=not_found');
        }

        $newStatus = ($currentStatus === 'DANG_BAN') ? 'TAM_DUNG' : 'DANG_BAN';
        $update = $db->prepare("UPDATE TOUR SET TrangThai = ? WHERE MaTour = ?");
        $update->execute([$newStatus, $id]);

        $this->redirect('/admin/tours?success=status_updated');
    }

    public function detail($id)
    {
        $db = Database::getInstance()->getConnection();
        $todayStr = date('Y-m-d');

        $stmt = $db->prepare("
            SELECT t.*, t.diem_khoi_hanh, dd.TenDiaDiem, dd.VungMien,
                   COALESCE((
                       SELECT MIN(gv.GiaTien)
                       FROM GIA_VE_TOUR gv
                       JOIN LICH_TRINH_TOUR lt ON gv.MaLichTrinh = lt.MaLichTrinh
                       WHERE lt.MaTour = t.MaTour AND gv.LoaiKhach = 'NGUOI_LON'
                   ), 0) AS GiaNguoiLon,
                   COALESCE((
                       SELECT MIN(gv.GiaTien)
                       FROM GIA_VE_TOUR gv
                       JOIN LICH_TRINH_TOUR lt ON gv.MaLichTrinh = lt.MaLichTrinh
                       WHERE lt.MaTour = t.MaTour AND gv.LoaiKhach = 'TRE_EM'
                   ), 0) AS GiaTreEm,
                   (SELECT COALESCE(SUM(lt.SoChoTrong), 0)
                    FROM LICH_TRINH_TOUR lt
                    WHERE lt.MaTour = t.MaTour
                      AND COALESCE(lt.TrangThai, '') NOT IN ('DA_HUY', 'HOAN_THANH')
                      AND COALESCE(lt.NgayVe, lt.NgayDi) >= ?) AS SoChoConTrong,
                   (SELECT COUNT(DISTINCT dt.MaDatTour)
                    FROM CHI_TIET_DAT_TOUR ct
                    JOIN DAT_TOUR dt ON ct.MaDatTour = dt.MaDatTour
                    JOIN LICH_TRINH_TOUR lt ON lt.MaLichTrinh = ct.MaLichTrinh
                    WHERE lt.MaTour = t.MaTour
                      AND dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')
                      AND COALESCE(lt.TrangThai, '') NOT IN ('DA_HUY', 'HOAN_THANH')
                      AND COALESCE(lt.NgayVe, lt.NgayDi) >= ?) AS SoDonDat,
                   (SELECT COALESCE(SUM(ct.SoLuongNguoiLon + ct.SoLuongTreEm), 0)
                    FROM CHI_TIET_DAT_TOUR ct
                    JOIN DAT_TOUR dt ON ct.MaDatTour = dt.MaDatTour
                    JOIN LICH_TRINH_TOUR lt ON lt.MaLichTrinh = ct.MaLichTrinh
                    WHERE lt.MaTour = t.MaTour
                      AND dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')
                      AND COALESCE(lt.TrangThai, '') NOT IN ('DA_HUY', 'HOAN_THANH')
                      AND COALESCE(lt.NgayVe, lt.NgayDi) >= ?) AS TongSoKhach
            FROM TOUR t
            JOIN DIA_DIEM dd ON dd.MaDiaDiem = t.MaDiaDiem
            WHERE t.MaTour = ?
        ");
        $stmt->execute([$todayStr, $todayStr, $todayStr, $id]);
        $tour = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$tour) {
            $this->redirect('/admin/tours?error=not_found');
        }

        $scheduleStmt = $db->prepare("
            SELECT lt.*,
                   COALESCE((SELECT MIN(gv.GiaTien) FROM GIA_VE_TOUR gv WHERE gv.MaLichTrinh = lt.MaLichTrinh AND gv.LoaiKhach = 'NGUOI_LON'), 0) AS GiaNguoiLon,
                   COALESCE((SELECT MIN(gv.GiaTien) FROM GIA_VE_TOUR gv WHERE gv.MaLichTrinh = lt.MaLichTrinh AND gv.LoaiKhach = 'TRE_EM'), 0) AS GiaTreEm,
                   COALESCE((
                       SELECT SUM(ct.SoLuongNguoiLon + ct.SoLuongTreEm)
                       FROM CHI_TIET_DAT_TOUR ct
                       JOIN DAT_TOUR dt ON ct.MaDatTour = dt.MaDatTour
                       WHERE ct.MaLichTrinh = lt.MaLichTrinh
                         AND dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')
                   ), 0) AS SoKhachDaDat
            FROM LICH_TRINH_TOUR lt
            WHERE lt.MaTour = ?
            ORDER BY lt.NgayDi ASC
        ");
        $scheduleStmt->execute([$id]);

        $this->view('admin/layout', [
            'tour'      => $tour,
            'schedules' => $scheduleStmt->fetchAll(PDO::FETCH_ASSOC),
            'todayStr'  => $todayStr,
            'view'      => 'tours/detail'
        ]);
    }

    public function edit($id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT t.*, t.diem_khoi_hanh, dd.VungMien
            FROM TOUR t
            JOIN DIA_DIEM dd ON dd.MaDiaDiem = t.MaDiaDiem
            WHERE t.MaTour = ?
        ");
        $stmt->execute([$id]);
        $tour = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$tour) {
            $this->redirect('/admin/tours?error=not_found');
        }

        $locations = $db->query("SELECT * FROM DIA_DIEM ORDER BY TenDiaDiem ASC")->fetchAll(PDO::FETCH_ASSOC);

        $departureMap = [];
        try {
            $pickupRows = $db->query("SELECT thanh_pho, ten_diem_don FROM diem_don_mac_dinh ORDER BY thanh_pho ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($pickupRows as $row) {
                $city = trim((string)$row['thanh_pho']);
                if ($city !== '') {
                    $departureMap[$city][] = $row['ten_diem_don'];
                }
            }
        } catch (Throwable $e) {
        }

        $priceStmt = $db->prepare("
            SELECT lt.MaLichTrinh,
                   COALESCE((SELECT MIN(gv.GiaTien) FROM GIA_VE_TOUR gv WHERE gv.MaLichTrinh = lt.MaLichTrinh AND gv.LoaiKhach = 'NGUOI_LON'), 0) AS GiaNguoiLon,
                   COALESCE((SELECT MIN(gv.GiaTien) FROM GIA_VE_TOUR gv WHERE gv.MaLichTrinh = lt.MaLichTrinh AND gv.LoaiKhach = 'TRE_EM'), 0) AS GiaTreEm
            FROM LICH_TRINH_TOUR lt
            WHERE lt.MaTour = ? AND lt.NgayDi >= CURRENT_DATE AND lt.TrangThai = 'CON_CHO'
              AND NOT EXISTS (
                  SELECT 1 FROM CHI_TIET_DAT_TOUR ct
                  JOIN DAT_TOUR dt ON ct.MaDatTour = dt.MaDatTour
                  WHERE ct.MaLichTrinh = lt.MaLichTrinh AND dt.TrangThaiDon <> 'DA_HUY'
              )
            ORDER BY lt.NgayDi ASC
            LIMIT 1
        ");
        $priceStmt->execute([$id]);
        $editableSchedule = $priceStmt->fetch(PDO::FETCH_ASSOC) ?: null;

        $this->view('admin/layout', [
            'tour'             => $tour,
            'locations'        => $locations,
            'departureMap'     => $departureMap,
            'editableSchedule' => $editableSchedule,
            'csrf_token'       => $this->getCsrfToken(),
            'view'             => 'tours/edit'
        ]);
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code($_SERVER['REQUEST_METHOD'] === 'POST' ? 403 : 405);
            return;
        }
        $db = Database::getInstance()->getConnection();

        $stmt = $db->prepare("SELECT * FROM TOUR WHERE MaTour = ?");
        $stmt->execute([$id]);
        $oldTour = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$oldTour) {
            header('Content-Type: application/json; charset=utf-8', true, 404);
            echo json_encode(['status' => 'error', 'message' => 'Không tìm thấy tour.']);
            exit;
        }

        $coverImage = $oldTour['Anhbia'] ?? $oldTour['anhbia'] ?? '';

        $chosenCoverUrl = trim($_POST['cover_image_url'] ?? '');
        if (!empty($chosenCoverUrl) && strpos($chosenCoverUrl, 'blob:') !== 0) {
            $coverImage = $chosenCoverUrl;
        }

        if (isset($_FILES['cover_image']) && ($_FILES['cover_image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $uploadedImage = $this->handleUpload($_FILES['cover_image'], 'tours');
            if ($uploadedImage) {
                $coverImage = $uploadedImage;
            }
        }

        $existingUrls = json_decode($_POST['gallery_existing_urls'] ?? '[]', true) ?: [];
        $newUploadedUrls = [];
        if (isset($_FILES['gallery_images']) && !empty($_FILES['gallery_images']['name'][0])) {
            $files = $_FILES['gallery_images'];
            $totalFiles = count($files['name']);

            for ($i = 0; $i < $totalFiles; $i++) {
                if ($files['error'][$i] === UPLOAD_ERR_OK) {
                    $singleFile = [
                        'name'     => $files['name'][$i],
                        'type'     => $files['type'][$i],
                        'tmp_name' => $files['tmp_name'][$i],
                        'error'    => $files['error'][$i],
                        'size'     => $files['size'][$i]
                    ];
                    $uploaded = $this->handleUpload($singleFile, 'tours');
                    if ($uploaded) {
                        $newUploadedUrls[] = $uploaded;
                    }
                }
            }
        }

        $title          = trim($_POST['title'] ?? '');
        $maDiaDiem      = trim($_POST['ma_dia_diem'] ?? '');
        $departure      = trim($_POST['diem_khoi_hanh'] ?? '');
        if ($departure === '__custom__') {
            $departure = trim($_POST['diem_khoi_hanh_custom'] ?? '');
        }
        $diemDonChiTiet = trim($_POST['diem_don_chi_tiet'] ?? '');
        $slug           = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title))) . '-' . $id;
        $destination    = trim($_POST['destination'] ?? '');
        $theme          = trim($_POST['theme'] ?? '');
        $duration       = filter_var($_POST['duration_days'] ?? null, FILTER_VALIDATE_INT);
        $description    = trim($_POST['description'] ?? '');
        $basePrice      = filter_var($_POST['base_price'] ?? null, FILTER_VALIDATE_FLOAT);
        $childPrice     = filter_var($_POST['child_price'] ?? 0, FILTER_VALIDATE_FLOAT);
        $titles         = $_POST['timeline_title'] ?? [];
        $contents       = $_POST['timeline_content'] ?? [];

        if (
            $title === '' || strlen($title) > 255 || $maDiaDiem === '' ||
            $departure === '' || mb_strlen($departure, 'UTF-8') > 100 ||
            $destination === '' || $theme === '' || $duration === false || $duration < 1 ||
            $description === '' || !is_array($titles) || !is_array($contents)
        ) {
            header('Content-Type: application/json; charset=utf-8', true, 400);
            echo json_encode(['status' => 'error', 'message' => 'Thông tin chưa hợp lệ. Vui lòng kiểm tra lại.']);
            exit;
        }

        $itineraryList = [];
        foreach ($titles as $index => $dayTitle) {
            $dayTitle = trim((string)$dayTitle);
            $content = trim((string)($contents[$index] ?? ''));
            if ($dayTitle !== '') {
                $itineraryList[] = [
                    'day'     => count($itineraryList) + 1,
                    'title'   => $dayTitle,
                    'content' => $content
                ];
            }
        }
        $itineraryJson = json_encode($itineraryList, JSON_UNESCAPED_UNICODE);

        $db->beginTransaction();
        try {
            $update = $db->prepare("
                UPDATE TOUR
                SET MaDiaDiem = ?, diem_khoi_hanh = ?, diem_don_chi_tiet = ?, TenTour = ?, DuongDan = ?, DiemDen = ?, ChuDe = ?,
                    SoNgay = ?, MoTa = ?, LichTrinh = ?, Anhbia = ?
                WHERE MaTour = ?
            ");
            $update->execute([
                $maDiaDiem,
                $departure,
                $diemDonChiTiet !== '' ? $diemDonChiTiet : null,
                $title,
                $slug,
                $destination,
                $theme,
                $duration,
                $description,
                $itineraryJson,
                $coverImage,
                $id
            ]);

            $db->prepare("DELETE FROM HINH_ANH_TOUR WHERE MaTour = ?")->execute([$id]);

            $allGalleryToSave = array_unique(array_merge([$coverImage], $existingUrls, $newUploadedUrls));
            foreach ($allGalleryToSave as $imgUrl) {
                if (!empty($imgUrl)) {
                    $maHA = IdGenerator::generate($db, 'tour_image');
                    $stmtImg = $db->prepare("
                        INSERT INTO HINH_ANH_TOUR (MaHinhAnh, MaTour, DuongDanAnh, GhiChu)
                        VALUES (?, ?, ?, 'Ảnh chi tiết')
                    ");
                    $stmtImg->execute([$maHA, $id, $imgUrl]);
                }
            }

            $scheduleId = trim($_POST['price_schedule_id'] ?? '');
            if ($scheduleId !== '' && $basePrice !== false && $basePrice !== null && $basePrice >= 0) {
                foreach (['NGUOI_LON' => $basePrice, 'TRE_EM' => ($childPrice !== false ? $childPrice : 0)] as $guestType => $price) {
                    $priceStmt = $db->prepare("
                        SELECT MaGiaVe FROM GIA_VE_TOUR
                        WHERE MaLichTrinh = ? AND LoaiKhach = ?
                        ORDER BY MaGiaVe ASC LIMIT 1
                    ");
                    $priceStmt->execute([$scheduleId, $guestType]);
                    $priceId = $priceStmt->fetchColumn();
                    if ($priceId) {
                        $db->prepare("UPDATE GIA_VE_TOUR SET GiaTien = ? WHERE MaGiaVe = ?")
                            ->execute([$price, $priceId]);
                    } else {
                        $newPriceId = IdGenerator::generate($db, 'ticket_price');
                        $db->prepare("
                            INSERT INTO GIA_VE_TOUR (MaGiaVe, MaLichTrinh, LoaiKhach, GiaTien)
                            VALUES (?, ?, ?, ?)
                        ")->execute([$newPriceId, $scheduleId, $guestType, $price]);
                    }
                }
            }

            $db->commit();

            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['status' => 'success', 'redirect' => '/admin/tours?success=updated']);
            exit;
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            header('Content-Type: application/json; charset=utf-8', true, 500);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit;
        }
    }


    public function landmarkSamples()
    {
        $db = Database::getInstance()->getConnection();
        $samples = $db->query('SELECT * FROM TIM_KIEM_ANH_AI ORDER BY NgayTimKiem DESC')->fetchAll(PDO::FETCH_ASSOC);
        $this->view('admin/layout', [
            'samples' => $samples,
            'view'    => 'ai-samples'
        ]);
    }

    public function storeLandmarkSample()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $label = trim($_POST['label'] ?? '');
        $imageUrl = isset($_FILES['sample_image']) ? $this->handleUpload($_FILES['sample_image'], 'ai-landmarks') : null;

        if ($label === '' || !$imageUrl) {
            $this->redirect('/admin/ai-samples?error=invalid');
        }

        $db = Database::getInstance()->getConnection();
        $user = $this->getCurrentUser();
        $maTK = IdGenerator::generate($db, 'ai_search');

        $stmt = $db->prepare('INSERT INTO TIM_KIEM_ANH_AI (MaTimKiem, MaKhachHang, MaDiaDiem, DuongDanAnhTaiLen, DiemDenNhanDien) VALUES (?, ?, (SELECT MaDiaDiem FROM DIA_DIEM LIMIT 1), ?, ?)');
        $stmt->execute([$maTK, $user['id'], $imageUrl, $label]);
        $this->redirect('/admin/ai-samples?saved=1');
    }

    public function deleteLandmarkSample($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare('DELETE FROM TIM_KIEM_ANH_AI WHERE MaTimKiem = ?');
        $stmt->execute([$id]);
        $this->redirect('/admin/ai-samples?deleted=1');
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

    public function schedules($tourId)
    {
        $db = Database::getInstance()->getConnection();
        ScheduleCancellationService::cancelUnderfilledDueSchedules($db);

        $stmtTour = $db->prepare("SELECT * FROM TOUR WHERE MaTour = ?");
        $stmtTour->execute([$tourId]);
        $tour = $stmtTour->fetch(PDO::FETCH_ASSOC);

        if (!$tour) {
            $this->redirect('/admin/tours?error=not_found');
        }

        $stmtSchedules = $db->prepare("
            SELECT lt.*,
                   h.hoten AS TenHuongDanVien,
                   h.sodienthoai AS SdtHuongDanVien,
                   COALESCE((SELECT GiaTien FROM GIA_VE_TOUR WHERE MaLichTrinh = lt.MaLichTrinh AND LoaiKhach = 'NGUOI_LON' LIMIT 1), 0) AS GiaNguoiLon,
                   COALESCE((SELECT GiaTien FROM GIA_VE_TOUR WHERE MaLichTrinh = lt.MaLichTrinh AND LoaiKhach = 'TRE_EM' LIMIT 1), 0) AS GiaTreEm,
                   (SELECT COUNT(DISTINCT dt.MaDatTour) FROM CHI_TIET_DAT_TOUR ct JOIN DAT_TOUR dt ON ct.MaDatTour = dt.MaDatTour WHERE ct.MaLichTrinh = lt.MaLichTrinh AND dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')) AS SoDonDat,
                   (SELECT COALESCE(SUM(ct.SoLuongNguoiLon + ct.SoLuongTreEm), 0)
                    FROM CHI_TIET_DAT_TOUR ct
                    JOIN DAT_TOUR dt ON ct.MaDatTour = dt.MaDatTour
                    WHERE ct.MaLichTrinh = lt.MaLichTrinh
                      AND dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')) AS SoKhachDaDat,
                   (SELECT COALESCE(SUM(ct.ThanhTien), 0) FROM CHI_TIET_DAT_TOUR ct JOIN DAT_TOUR dt ON ct.MaDatTour = dt.MaDatTour WHERE ct.MaLichTrinh = lt.MaLichTrinh AND dt.TrangThaiThanhToan = 'DA_THANH_TOAN' AND dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')) AS DoanhThuDot
            FROM LICH_TRINH_TOUR lt
            LEFT JOIN HUONG_DAN_VIEN h ON lt.MaHuongDanVien = h.MaHDV OR lt.MaHuongDanVien = h.mahdv
            WHERE lt.MaTour = ?
            ORDER BY lt.NgayDi ASC
        ");
        $stmtSchedules->execute([$tourId]);
        $schedules = $stmtSchedules->fetchAll(PDO::FETCH_ASSOC);

        $guides = $db->query("
            SELECT mahdv AS MaNhanVien, hoten AS HoTen, sodienthoai AS SoDienThoai 
            FROM HUONG_DAN_VIEN 
            ORDER BY hoten ASC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/layout', [
            'tour'      => $tour,
            'schedules' => $schedules,
            'guides'    => $guides,
            'view'      => 'tours/schedules'
        ]);
    }

    public function storeSchedule($tourId)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $ngayDi    = $_POST['start_date'] ?? '';
        $ngayVe    = $_POST['end_date'] ?? '';
        $soCho     = filter_var($_POST['seats'] ?? null, FILTER_VALIDATE_INT);
        $giaNL     = filter_var($_POST['adult_price'] ?? null, FILTER_VALIDATE_FLOAT);
        $giaTE     = filter_var($_POST['child_price'] ?? 0, FILTER_VALIDATE_FLOAT);
        $maHDV     = !empty($_POST['tour_guide']) ? trim($_POST['tour_guide']) : null;
        $trangThaiPhanCong = $maHDV ? 'CHO_XAC_NHAN' : null;

        $start = DateTimeImmutable::createFromFormat('!Y-m-d', $ngayDi);
        $end = DateTimeImmutable::createFromFormat('!Y-m-d', $ngayVe);
        $validDates = $start && $end &&
            $start->format('Y-m-d') === $ngayDi &&
            $end->format('Y-m-d') === $ngayVe &&
            $end >= $start &&
            $start >= new DateTimeImmutable('today');

        if (!$validDates || $soCho === false || $soCho < 1 || $giaNL === false || $giaNL <= 0 || $giaTE === false || $giaTE < 0) {
            $this->redirect('/admin/tours/schedules/' . rawurlencode($tourId) . '?error=invalid');
        }

        $db = Database::getInstance()->getConnection();
        $tourStmt = $db->prepare("SELECT 1 FROM TOUR WHERE MaTour = ?");
        $tourStmt->execute([$tourId]);
        if (!$tourStmt->fetchColumn()) {
            $this->redirect('/admin/tours?error=not_found');
        }

        if ($maHDV !== null && !$this->isGuideEmployee($db, $maHDV)) {
            $this->redirect('/admin/tours/schedules/' . rawurlencode($tourId) . '?error=invalid_guide');
        }

        $db->beginTransaction();

        try {
            $maLichTrinh = IdGenerator::generate($db, 'schedule');

            $stmtLT = $db->prepare("
                INSERT INTO LICH_TRINH_TOUR (MaLichTrinh, MaTour, NgayDi, NgayVe, SoChoTrong, TrangThai, MaHuongDanVien, TrangThaiPhanCong)
                VALUES (?, ?, ?, ?, ?, 'CON_CHO', ?, ?)
            ");
            $stmtLT->execute([$maLichTrinh, $tourId, $ngayDi, $ngayVe, $soCho, $maHDV, $trangThaiPhanCong]);

            $maGiaNL = IdGenerator::generate($db, 'ticket_price');
            $maGiaTE = IdGenerator::generate($db, 'ticket_price');

            $stmtGia = $db->prepare("INSERT INTO GIA_VE_TOUR (MaGiaVe, MaLichTrinh, LoaiKhach, GiaTien) VALUES (?, ?, ?, ?)");
            $stmtGia->execute([$maGiaNL, $maLichTrinh, 'NGUOI_LON', $giaNL]);
            $stmtGia->execute([$maGiaTE, $maLichTrinh, 'TRE_EM', $giaTE]);

            $db->commit();
            $this->redirect('/admin/tours/schedules/' . rawurlencode($tourId) . '?success=created');
        } catch (Exception $e) {
            $db->rollBack();
            $this->redirect('/admin/tours/schedules/' . rawurlencode($tourId) . '?error=failed');
        }
    }

    public function reassignSchedule($scheduleId)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $guideId = trim($_POST['tour_guide'] ?? '');
        $db = Database::getInstance()->getConnection();

        $scheduleStmt = $db->prepare("
            SELECT MaTour, TrangThai, NgayVe
            FROM LICH_TRINH_TOUR
            WHERE MaLichTrinh = ?
        ");
        $scheduleStmt->execute([$scheduleId]);
        $schedule = $scheduleStmt->fetch(PDO::FETCH_ASSOC);

        if (!$schedule) {
            $this->redirect('/admin/tours?error=schedule_not_found');
        }

        $tourId = $schedule['matour'] ?? $schedule['MaTour'];
        $status = strtoupper(trim((string)($schedule['trangthai'] ?? $schedule['TrangThai'] ?? '')));
        $endDate = $schedule['ngayve'] ?? $schedule['NgayVe'] ?? '';

        if (in_array($status, ['DA_HUY', 'HOAN_THANH'], true) || ($endDate !== '' && $endDate < date('Y-m-d'))) {
            $this->redirect('/admin/tours/schedules/' . rawurlencode($tourId) . '?error=schedule_closed');
        }

        if ($guideId !== '' && !$this->isGuideEmployee($db, $guideId)) {
            $this->redirect('/admin/tours/schedules/' . rawurlencode($tourId) . '?error=invalid_guide');
        }

        $stmt = $db->prepare("
            UPDATE LICH_TRINH_TOUR
            SET MaHuongDanVien = ?,
                TrangThaiPhanCong = ?,
                LyDoTuChoi = NULL
            WHERE MaLichTrinh = ?
        ");

        $stmt->execute([
            $guideId !== '' ? $guideId : null,
            $guideId !== '' ? 'CHO_XAC_NHAN' : null,
            $scheduleId
        ]);

        $this->redirect('/admin/tours/schedules/' . rawurlencode($tourId) . '?success=assignment_updated');
    }

    public function updateGuideAssignment()
    {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Phiên làm việc không hợp lệ (CSRF).']);
            exit;
        }

        $malichtrinh     = trim($_POST['malichtrinh'] ?? '');
        $mahuongdanvien  = trim($_POST['mahuongdanvien'] ?? '');

        if (empty($malichtrinh)) {
            echo json_encode(['status' => 'error', 'message' => 'Thiếu thông tin mã lịch trình!']);
            exit;
        }

        $db = $this->tourModel->getDb();

        try {
            if ($mahuongdanvien !== '' && !$this->isGuideEmployee($db, $mahuongdanvien)) {
                echo json_encode(['status' => 'error', 'message' => 'Hướng dẫn viên được chọn không hợp lệ hoặc đang nghỉ.']);
                exit;
            }

            $curStmt = $db->prepare("
                SELECT mahuongdanvien, trangthaiphancong, lydotuchoi, trangthai, ngaydi, ngayve
                FROM lich_trinh_tour
                WHERE malichtrinh = :mlt
            ");
            $curStmt->execute([':mlt' => $malichtrinh]);
            $current = $curStmt->fetch(PDO::FETCH_ASSOC);

            if (!$current) {
                echo json_encode(['status' => 'error', 'message' => 'Không tìm thấy đợt khởi hành.']);
                exit;
            }

            $schStatus = strtoupper(trim((string)($current['trangthai'] ?? '')));
            $today = date('Y-m-d');
            if (
                in_array($schStatus, ['DA_HUY', 'HOAN_THANH', 'DANG_DI', 'DANG_DIEN_RA'], true) ||
                (!empty($current['ngaydi']) && $current['ngaydi'] <= $today)
            ) {
                echo json_encode(['status' => 'error', 'message' => 'Đợt đã khóa, không thể thay đổi hướng dẫn viên.']);
                exit;
            }

            $oldGuide  = trim((string)($current['mahuongdanvien'] ?? ''));
            $oldStatus = strtoupper(trim((string)($current['trangthaiphancong'] ?? '')));
            $valHdv    = !empty($mahuongdanvien) ? $mahuongdanvien : null;

            if ($valHdv === null) {
                $newAssignStatus = null;
                $newReason = null;
            } elseif ($valHdv === $oldGuide && in_array($oldStatus, ['DA_DONG_Y', 'CHO_XAC_NHAN'], true)) {
                $newAssignStatus = $oldStatus;
                $newReason = $current['lydotuchoi'] ?? null;
            } else {
                $newAssignStatus = 'CHO_XAC_NHAN';
                $newReason = null;
            }

            $stmt = $db->prepare("
                UPDATE lich_trinh_tour
                SET mahuongdanvien = :mhdv,
                    trangthaiphancong = :ttpc,
                    lydotuchoi = :lydo
                WHERE malichtrinh = :mlt
            ");
            $stmt->execute([
                ':mhdv' => $valHdv,
                ':ttpc' => $newAssignStatus,
                ':lydo' => $newReason,
                ':mlt'  => $malichtrinh
            ]);

            echo json_encode([
                'status'        => 'success',
                'assign_status' => $newAssignStatus ?? 'NONE',
                'reason'        => $newReason ?? '',
                'message'       => 'Cập nhật phân công thành công!'
            ]);
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => 'Lỗi CSDL: ' . $e->getMessage()]);
        }
        exit;
    }
    public function promotions()
    {
        $db = Database::getInstance()->getConnection();
        $tab = $_GET['tab'] ?? 'all';
        $search = trim($_GET['search'] ?? '');
        $currentPage = max(1, (int)($_GET['page'] ?? 1));
        $limit = 6;
        $offset = ($currentPage - 1) * $limit;

        $statsSql = "
            SELECT
                COUNT(*) AS tong_ma,
                COUNT(CASE WHEN (DangHoatDong = TRUE OR DangHoatDong::text IN ('1', 'true', 't')) AND NgayKetThuc >= CURRENT_DATE THEN 1 END) AS dang_kich_hoat,
                (SELECT COUNT(*) FROM DAT_TOUR WHERE MaKhuyenMai IS NOT NULL AND TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')) AS luot_da_dung,
                COUNT(CASE WHEN (DangHoatDong = TRUE OR DangHoatDong::text IN ('1', 'true', 't')) AND NgayKetThuc BETWEEN CURRENT_DATE AND (CURRENT_DATE + INTERVAL '30 days') THEN 1 END) AS sap_het_han
            FROM KHUYEN_MAI
        ";
        try {
            $stats = $db->query($statsSql)->fetch(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            $stats = ['tong_ma' => 0, 'dang_kich_hoat' => 0, 'luot_da_dung' => 0, 'sap_het_han' => 0];
        }

        $where = " WHERE 1=1 ";
        $params = [];

        if ($tab === 'active') {
            $where .= " AND (km.DangHoatDong = TRUE OR km.DangHoatDong::text IN ('1', 'true', 't')) AND km.NgayKetThuc >= CURRENT_DATE ";
        } elseif ($tab === 'inactive') {
            $where .= " AND (km.DangHoatDong = FALSE OR km.DangHoatDong::text IN ('0', 'false', 'f') OR km.NgayKetThuc < CURRENT_DATE) ";
        }

        if (!empty($search)) {
            $where .= " AND (km.MaGiamGia ILIKE ? OR km.MoTa ILIKE ?)";
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        $countStmt = $db->prepare("SELECT COUNT(*) FROM KHUYEN_MAI km {$where}");
        $countStmt->execute($params);
        $totalRecords = (int)$countStmt->fetchColumn();
        $totalPages = (int)ceil($totalRecords / $limit);

        $listSql = "
            SELECT
                km.*,
                COALESCE(used.used_count, 0) AS so_luot_da_dung,
                COALESCE(km.SoLuotDung, 0) AS luot_con
            FROM KHUYEN_MAI km
            LEFT JOIN (
                SELECT MaKhuyenMai, COUNT(*) AS used_count
                FROM DAT_TOUR
                WHERE MaKhuyenMai IS NOT NULL
                  AND TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')
                GROUP BY MaKhuyenMai
            ) used ON km.MaKhuyenMai = used.MaKhuyenMai
            {$where}
            ORDER BY km.NgayBatDau DESC, km.MaKhuyenMai DESC
            LIMIT ? OFFSET ?
        ";

        $stmtList = $db->prepare($listSql);
        $execParams = array_merge($params, [(int)$limit, (int)$offset]);
        $stmtList->execute($execParams);
        $promotions = $stmtList->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/layout', [
            'promotions'   => $promotions,
            'stats'        => $stats,
            'tab'          => $tab,
            'search'       => $search,
            'currentPage'  => $currentPage,
            'totalPages'   => $totalPages,
            'totalRecords' => $totalRecords,
            'csrf_token'   => $this->getCsrfToken(),
            'view'         => 'promotions'
        ]);
    }
    public function storePromotion()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $code = strtoupper(trim($_POST['code'] ?? ''));
        $description = trim($_POST['description'] ?? '');
        $percent = filter_var($_POST['discount_percent'] ?? 0, FILTER_VALIDATE_FLOAT);
        $amount = filter_var($_POST['discount_amount'] ?? 0, FILTER_VALIDATE_FLOAT);
        $minimum = filter_var($_POST['minimum_order'] ?? 0, FILTER_VALIDATE_FLOAT);
        $maximum = filter_var($_POST['maximum_discount'] ?? 0, FILTER_VALIDATE_FLOAT);
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
        $startDate = $_POST['start_date'] ?? '';
        $endDate = $_POST['end_date'] ?? '';
        $start = DateTimeImmutable::createFromFormat('!Y-m-d', $startDate);
        $end = DateTimeImmutable::createFromFormat('!Y-m-d', $endDate);
        $validDates = $start && $end &&
            $start->format('Y-m-d') === $startDate &&
            $end->format('Y-m-d') === $endDate &&
            $end >= $start;

        if (
            $code === '' || strlen($code) > 50 || $description === '' ||
            $percent === false || $percent < 0 || $percent > 100 ||
            $amount === false || $amount < 0 ||
            $minimum === false || $minimum < 0 ||
            $maximum === false || $maximum < 0 ||
            $quantity === false || $quantity < 0 || !$validDates ||
            ($percent == 0 && $amount == 0)
        ) {
            $this->redirect('/admin/promotions?error=invalid');
        }

        $db = Database::getInstance()->getConnection();
        $duplicateStmt = $db->prepare("SELECT 1 FROM KHUYEN_MAI WHERE UPPER(MaGiamGia) = UPPER(?)");
        $duplicateStmt->execute([$code]);
        if ($duplicateStmt->fetchColumn()) {
            $this->redirect('/admin/promotions?error=duplicate');
        }

        $promotionId = IdGenerator::generate($db, 'promotion');
        $stmt = $db->prepare("
            INSERT INTO KHUYEN_MAI (
                MaKhuyenMai, MaGiamGia, MoTa, PhanTramGiam, SoTienGiam,
                DonToiThieu, GiamToiDa, SoLuotDung, NgayBatDau, NgayKetThuc, DangHoatDong
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, TRUE)
        ");
        $stmt->execute([
            $promotionId,
            $code,
            $description,
            $percent,
            $amount,
            $minimum,
            $maximum,
            $quantity,
            $startDate,
            $endDate
        ]);

        $this->redirect('/admin/promotions?success=created');
    }

    public function togglePromotion($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            UPDATE KHUYEN_MAI
            SET DangHoatDong = NOT DangHoatDong
            WHERE MaKhuyenMai = ?
            RETURNING MaKhuyenMai
        ");
        $stmt->execute([$id]);
        if (!$stmt->fetchColumn()) {
            $this->redirect('/admin/promotions?error=not_found');
        }

        $this->redirect('/admin/promotions?success=status_updated');
    }

    public function cancelSchedule($scheduleId)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            $this->redirect('/admin/tours');
        }

        $db = Database::getInstance()->getConnection();
        try {
            $maTour = ScheduleCancellationService::cancel($db, (string)$scheduleId);
            if (!$maTour) {
                $this->redirect('/admin/tours?error=schedule_not_found');
            }

            $this->redirect('/admin/tours/schedules/' . $maTour . '?success=schedule_cancelled_refund_requested');
        } catch (Throwable $e) {
            error_log('Schedule cancellation failed: ' . $e->getMessage());
            $this->redirect('/admin/tours?error=cancel_failed');
        }
    }

    public function tourReviews($tourId)
    {
        $db = Database::getInstance()->getConnection();
        $stmtTour = $db->prepare("SELECT * FROM TOUR WHERE MaTour = ? OR matour = ?");
        $stmtTour->execute([$tourId, $tourId]);
        $tour = $stmtTour->fetch(PDO::FETCH_ASSOC);

        if (!$tour) {
            $this->redirect('/admin/tours/stats?error=not_found');
        }

        $stmtReviews = $db->prepare("
            SELECT d.*, 
                   COALESCE(k.ten, 'Khách hàng') AS TenKhachHang 
            FROM DANH_GIA_TOUR d
            LEFT JOIN KHACH_HANG k ON d.MaKhachHang = k.MaKhachHang 
                                   OR d.makhachhang = k.makhachhang 
                                   OR d.makhachhang = k.MaKhachHang 
                                   OR d.MaKhachHang = k.makhachhang
            WHERE d.MaTour = ? OR d.matour = ?
            ORDER BY d.NgayDanhGia DESC
        ");
        $stmtReviews->execute([$tourId, $tourId]);
        $reviews = $stmtReviews->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/layout', [
            'tour' => $tour,
            'reviews' => $reviews,
            'view' => 'tours/reviews'
        ]);
    }

    public function replyReview()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            exit;
        }

        $reviewId = trim($_POST['ma_danh_gia'] ?? '');
        $replyContent = trim($_POST['phan_hoi'] ?? '');
        $tourId = trim($_POST['tour_id'] ?? '');

        if ($reviewId === '' || $replyContent === '') {
            $this->redirect('/admin/tours/reviews/' . rawurlencode($tourId) . '?error=invalid');
        }

        $db = Database::getInstance()->getConnection();
        try {
            $stmt = $db->prepare("UPDATE DANH_GIA_TOUR SET PhanHoi = ? WHERE MaDanhGia = ? OR madanhgia = ?");
            $stmt->execute([$replyContent, $reviewId, $reviewId]);
        } catch (Throwable $e) {
            $stmt = $db->prepare("UPDATE DANH_GIA_TOUR SET phanhoi = ? WHERE madanhgia = ?");
            $stmt->execute([$replyContent, $reviewId]);
        }

        $this->redirect('/admin/tours/reviews/' . rawurlencode($tourId) . '?success=replied');
    }

    public function deleteReply()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            exit;
        }

        $reviewId = trim($_POST['ma_danh_gia'] ?? '');
        $tourId = trim($_POST['tour_id'] ?? '');

        if ($reviewId === '') {
            $this->redirect('/admin/tours/stats');
        }

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE DANH_GIA_TOUR SET PhanHoi = NULL WHERE MaDanhGia = ? OR madanhgia = ?");
        $stmt->execute([$reviewId, $reviewId]);

        $this->redirect('/admin/tours/reviews/' . rawurlencode($tourId) . '?success=reply_deleted');
    }

    public function schedulePassengers($scheduleId)
    {
        $db = Database::getInstance()->getConnection();

        // 1. Lấy thông tin đợt khởi hành và tour
        $stmtSch = $db->prepare("
            SELECT lt.*, t.TenTour 
            FROM LICH_TRINH_TOUR lt
            JOIN TOUR t ON lt.MaTour = t.MaTour
            WHERE lt.MaLichTrinh = ? OR lt.malichtrinh = ?
        ");
        $stmtSch->execute([$scheduleId, $scheduleId]);
        $schedule = $stmtSch->fetch(PDO::FETCH_ASSOC);

        if (!$schedule) {
            $this->redirect('/admin/tours?error=schedule_not_found');
        }

        // 2. Lấy thông tin người đặt: Dùng đúng tên cột dt.tennguoilienhe và dt.sdtlienhe
        $stmtGuests = $db->prepare("
            SELECT dt.*, ct.*, 
                   COALESCE(dt.tennguoilienhe, k.ten, 'Khách lẻ') AS TenKhachHang,
                   COALESCE(dt.sdtlienhe, k.sodienthoai, 'N/A') AS SoDienThoai
            FROM CHI_TIET_DAT_TOUR ct
            JOIN DAT_TOUR dt ON ct.MaDatTour = dt.MaDatTour OR ct.madattour = dt.madattour
            LEFT JOIN KHACH_HANG k ON dt.MaKhachHang = k.MaKhachHang OR dt.makhachhang = k.makhachhang
            WHERE ct.MaLichTrinh = ? OR ct.malichtrinh = ?
        ");
        $stmtGuests->execute([$scheduleId, $scheduleId]);
        $passengers = $stmtGuests->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/layout', [
            'schedule' => $schedule,
            'passengers' => $passengers,
            'view' => 'tours/passengers'
        ]);
    }

    public function assignments()
    {
        $db = $this->tourModel->getDb();

        $sql = "
            SELECT
                lt.malichtrinh,
                lt.matour,
                t.tentour,
                lt.ngaydi,
                lt.ngayve,
                lt.sochotrong,
                lt.trangthai,
                lt.mahuongdanvien,
                COALESCE(lt.trangthaiphancong, CASE WHEN lt.mahuongdanvien IS NOT NULL THEN 'CHO_XAC_NHAN' ELSE NULL END) AS trangthaiphancong,
                lt.lydotuchoi,
                hdv.hoten AS ten_hdv,
                hdv.sodienthoai AS sdt_hdv
            FROM lich_trinh_tour lt
            JOIN tour t ON t.matour = lt.matour
            LEFT JOIN huong_dan_vien hdv ON hdv.mahdv = lt.mahuongdanvien
            ORDER BY lt.ngaydi DESC
        ";
        $schedules = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        $guideSql = "
            SELECT mahdv, hoten, sodienthoai
            FROM huong_dan_vien
            WHERE UPPER(COALESCE(trangthai, 'HOAT_DONG')) NOT IN ('KHOA', 'NGHI_PHEP')
            ORDER BY hoten ASC
        ";
        $guides = $db->query($guideSql)->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/layout', [
            'schedules' => $schedules,
            'guides'    => $guides,
            'view'      => 'tours/assignments'
        ]);
    }

    public function pickupPoints()
    {
        $db = Database::getInstance()->getConnection();
        $grouped = [];
        try {
            try {
                $rows = $db->query("
                    SELECT id, thanh_pho, ten_diem_don, COALESCE(dang_hoat_dong, TRUE) AS dang_hoat_dong
                    FROM diem_don_mac_dinh
                    ORDER BY thanh_pho ASC, id ASC
                ")->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                $rows = $db->query("
                    SELECT id, thanh_pho, ten_diem_don, TRUE AS dang_hoat_dong
                    FROM diem_don_mac_dinh
                    ORDER BY thanh_pho ASC, id ASC
                ")->fetchAll(PDO::FETCH_ASSOC);
            }

            foreach ($rows as $row) {
                $grouped[$row['thanh_pho']][] = $row;
            }
        } catch (Throwable $e) {
        }

        $this->view('admin/layout', [
            'groupedPickups' => $grouped,
            'cities'         => array_keys($grouped),
            'csrf_token'     => $this->getCsrfToken(),
            'view'           => 'tours/pickup-points'
        ]);
    }

    public function storePickupPoint()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $citySelect = trim($_POST['thanh_pho_select'] ?? '');
        $cityNew    = trim($_POST['thanh_pho_new'] ?? '');
        $thanhPho   = ($citySelect === '__new__' || $citySelect === '') ? $cityNew : $citySelect;
        $tenDiemDon = trim($_POST['ten_diem_don'] ?? '');

        if ($thanhPho === '' || $tenDiemDon === '') {
            $this->redirect('/admin/pickup-points?error=invalid');
        }

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("INSERT INTO diem_don_mac_dinh (thanh_pho, ten_diem_don) VALUES (?, ?)");
        $stmt->execute([$thanhPho, $tenDiemDon]);

        $this->redirect('/admin/pickup-points?success=created');
    }

    public function updatePickupPoint()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $id         = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $thanhPho   = trim($_POST['thanh_pho'] ?? '');
        $tenDiemDon = trim($_POST['ten_diem_don'] ?? '');
        $isActive   = ((int)($_POST['dang_hoat_dong'] ?? 1)) === 1 ? 1 : 0;

        if (!$id || $thanhPho === '' || $tenDiemDon === '') {
            $this->redirect('/admin/pickup-points?error=invalid');
        }

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            UPDATE diem_don_mac_dinh
            SET thanh_pho = ?,
                ten_diem_don = ?,
                dang_hoat_dong = CASE WHEN ? = 1 THEN TRUE ELSE FALSE END
            WHERE id = ?
        ");
        $stmt->execute([$thanhPho, $tenDiemDon, $isActive, $id]);

        $this->redirect('/admin/pickup-points?success=updated');
    }

    public function togglePickupPoint()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id) {
            $this->redirect('/admin/pickup-points?error=invalid');
        }

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            UPDATE diem_don_mac_dinh
            SET dang_hoat_dong = NOT COALESCE(dang_hoat_dong, TRUE)
            WHERE id = ?
        ");
        $stmt->execute([$id]);

        $this->redirect('/admin/pickup-points?success=toggled');
    }

    public function deletePickupPoint()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id) {
            $this->redirect('/admin/pickup-points?error=invalid');
        }

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("DELETE FROM diem_don_mac_dinh WHERE id = ?");
        $stmt->execute([$id]);

        $this->redirect('/admin/pickup-points?success=deleted');
    }
    private function isGuideEmployee(PDO $db, string $guideId): bool
    {
        $stmt = $db->prepare("
            SELECT 1
            FROM huong_dan_vien
            WHERE mahdv = ?
              AND UPPER(COALESCE(trangthai, 'HOAT_DONG')) NOT IN ('KHOA', 'NGHI_PHEP')
        ");
        $stmt->execute([$guideId]);
        return (bool)$stmt->fetchColumn();
    }
}
