<?php
require_once __DIR__ . '/Model.php';

class User extends Model
{
    protected $table = 'KHACH_HANG';
    protected $primaryKey = 'MaKhachHang';

    // 1. TẠO TÀI KHOẢN KHÁCH HÀNG MỚI (TỰ SINH MÃ KHxxx CHAR(5))
    public function create($username, $email, $password)
    {
        $maKhachHang = IdGenerator::generate($this->db, 'customer');
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare("
            INSERT INTO KHACH_HANG (MaKhachHang, Ten, Email, MatKhau, TrangThai) 
            VALUES (?, ?, ?, ?, 'HOAT_DONG')
        ");
        $stmt->execute([$maKhachHang, $username, $email, $hashedPassword]);
        return $maKhachHang;
    }

    // 2. TÌM KHÁCH HÀNG THEO EMAIL
    public function findByEmail($email)
    {
        $stmt = $this->db->prepare("
            SELECT *, 
                   MaKhachHang AS id, 
                   Ten AS username, 
                   Email AS email, 
                   MatKhau AS password, 
                   COALESCE(NULLIF(hinh_dai_dien, ''), '/assets/images/default-avatar.svg') AS avatar,
                   TrangThai AS status,
                   'user' AS role
            FROM KHACH_HANG 
            WHERE Email = ?
        ");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 3. TÌM KHÁCH HÀNG THEO TÊN ĐĂNG NHẬP
    public function findByUsername($username)
    {
        $stmt = $this->db->prepare("
            SELECT *, 
                   MaKhachHang AS id, 
                   Ten AS username, 
                   Email AS email, 
                   MatKhau AS password, 
                   COALESCE(NULLIF(hinh_dai_dien, ''), '/assets/images/default-avatar.svg') AS avatar,
                   TrangThai AS status,
                   'user' AS role
            FROM KHACH_HANG 
            WHERE Ten = ?
        ");
        $stmt->execute([$username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function verifyPassword($input, $password)
    {
        $adminDefaultPass = $_ENV['ADMIN_DEFAULT_PASSWORD'] ?? getenv('ADMIN_DEFAULT_PASSWORD') ?: 'admin123';

        $stmtAdmin = $this->db->prepare("
            SELECT MaNhanVien AS id,
                   HoTen AS username,
                   Email AS email,
                   '' AS password,
                   '/assets/images/default-avatar.svg' AS avatar,
                   'admin' AS role,
                   TRUE AS is_admin,
                   COALESCE(TrangThaiNhanVien, 'HOAT_DONG') AS status
            FROM NHAN_VIEN
            WHERE (LOWER(Email) = LOWER(?) OR LOWER(HoTen) = LOWER(?))
              AND UPPER(TRIM(VaiTro)) = 'ADMIN'
              AND UPPER(COALESCE(TrangThaiNhanVien, 'HOAT_DONG')) = 'HOAT_DONG'
            LIMIT 1
        ");
        $stmtAdmin->execute([$input, $input]);
        $admin = $stmtAdmin->fetch(PDO::FETCH_ASSOC);

        if ($admin && hash_equals($adminDefaultPass, (string)$password)) {
            return $admin;
        }

        $stmtKhach = $this->db->prepare("
            SELECT MaKhachHang AS id,
                   Ten AS username,
                   Email AS email,
                   MatKhau AS password,
                   COALESCE(NULLIF(hinh_dai_dien, ''), '/assets/images/default-avatar.svg') AS avatar,
                   'user' AS role,
                   FALSE AS is_admin,
                   TrangThai AS status
            FROM KHACH_HANG
            WHERE LOWER(Email) = LOWER(?) OR LOWER(Ten) = LOWER(?)
            LIMIT 1
        ");
        $stmtKhach->execute([$input, $input]);
        $khach = $stmtKhach->fetch(PDO::FETCH_ASSOC);

        if ($khach && !empty($khach['password']) && password_verify((string)$password, $khach['password'])) {
            return $khach;
        }

        return false;
    }

    // 5. CẬP NHẬT ẢNH ĐẠI DIỆN
    public function updateAvatar($userId, $avatarPath)
    {
        // Bảng KHACH_HANG có thể cập nhật nếu thêm trường hoặc giữ tương thích
        return true;
    }

    // 6. CẬP NHẬT MẬT KHẨU MỚI
    public function updatePassword($userId, $passwordHash)
    {
        $stmt = $this->db->prepare("UPDATE KHACH_HANG SET MatKhau = ? WHERE MaKhachHang = ?");
        return $stmt->execute([$passwordHash, $userId]);
    }

    // 7. TÌM TÀI KHOẢN ADMIN
    public function findAdminByUsername($username)
    {
        $stmt = $this->db->prepare("
            SELECT MaNhanVien AS id, 
                   HoTen AS username, 
                   Email AS email, 
                   'admin123' AS password, 
                   '/assets/images/default-avatar.svg' AS avatar,
                   'admin' AS role, 
                   TRUE AS is_admin,
                   COALESCE(TrangThaiNhanVien, 'HOAT_DONG') AS status
            FROM NHAN_VIEN 
            WHERE (Email = ? OR HoTen = ?)
              AND UPPER(VaiTro) = 'ADMIN'
              AND UPPER(COALESCE(TrangThaiNhanVien, 'HOAT_DONG')) = 'HOAT_DONG'
            LIMIT 1
        ");
        $stmt->execute([$username, $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 8. LẤY THÔNG TIN THEO MÃ KHÁCH HÀNG
    public function getUserById($id)
    {
        // Thử tìm trong bảng KHACH_HANG
        $stmt = $this->db->prepare("
            SELECT MaKhachHang AS id, 
                   Ten AS username, 
                   Email AS email, 
                   SoDienThoai AS phone, 
                   COALESCE(NULLIF(hinh_dai_dien, ''), '/assets/images/default-avatar.svg') AS avatar,
                   TrangThai AS status
            FROM KHACH_HANG 
            WHERE MaKhachHang = ?
        ");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            // Nếu không có, tìm trong bảng NHAN_VIEN
            $stmtAdmin = $this->db->prepare("
                SELECT MaNhanVien AS id, 
                       HoTen AS username, 
                       Email AS email, 
                       SoDienThoai AS phone, 
                       '/assets/images/default-avatar.svg' AS avatar,
                       COALESCE(TrangThaiNhanVien, 'HOAT_DONG') AS status
                FROM NHAN_VIEN 
                WHERE MaNhanVien = ?
            ");
            $stmtAdmin->execute([$id]);
            $user = $stmtAdmin->fetch(PDO::FETCH_ASSOC);
        }

        return $user;
    }

    // 9. ĐẾM TỔNG SỐ KHÁCH HÀNG
    public function count()
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM KHACH_HANG");
        return (int)$stmt->fetchColumn();
    }

    // 10. CẬP NHẬT HỒ SƠ CÁ NHÂN
    public function updateProfile($userId, $username, $avatar = null)
    {
        $stmt = $this->db->prepare("UPDATE KHACH_HANG SET Ten = ? WHERE MaKhachHang = ?");
        return $stmt->execute([$username, $userId]);
    }

    // 11. DANH SÁCH TẤT CẢ KHÁCH HÀNG CHO ADMIN QUẢN LÝ
    public function getAllUsers($search = '')
    {
        $sql = "
            SELECT MaKhachHang AS id, 
                   Ten AS username, 
                   Email AS email, 
                   SoDienThoai AS phone, 
                   COALESCE(NULLIF(hinh_dai_dien, ''), '/assets/images/default-avatar.svg') AS avatar,
                   CASE WHEN UPPER(TrangThai) IN ('KHOA', 'BANNED', 'LOCKED') THEN 'banned' ELSE 'active' END AS status, 
                   NgayTao AS created_at
            FROM KHACH_HANG
            WHERE 1=1
        ";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (Ten ILIKE ? OR Email ILIKE ? OR MaKhachHang ILIKE ?)";
            $params = ["%$search%", "%$search%", "%$search%"];
        }

        $sql .= " ORDER BY NgayTao DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 12. KHÓA / MỞ KHÓA TÀI KHOẢN KHÁCH HÀNG
    public function updateBanStatus($id, $days = 0, $reason = '')
    {
        $newStatus = ($days === 0) ? 'HOAT_DONG' : 'KHOA';
        $stmt = $this->db->prepare("UPDATE KHACH_HANG SET TrangThai = ? WHERE MaKhachHang = ?");
        return $stmt->execute([$newStatus, $id]);
    }

    public function updateStatus($id, $status)
    {
        $stmt = $this->db->prepare("UPDATE KHACH_HANG SET TrangThai = ? WHERE MaKhachHang = ?");
        return $stmt->execute([$status, $id]);
    }

    // =========================================================================
    // CÁC HÀM BỔ SUNG CHO TRANG QUẢN TRỊ KHÁCH HÀNG (ADMIN USERS)
    // =========================================================================

    // 13. LẤY SỐ LIỆU CHO 4 THẺ THỐNG KÊ
    public function getCustomerStats()
    {
        $sql = "
            SELECT 
                COUNT(*) AS tong_khach,
                COUNT(CASE WHEN UPPER(COALESCE(TrangThai, '')) NOT IN ('KHOA', 'BANNED', 'LOCKED') THEN 1 END) AS dang_hoat_dong,
                COUNT(CASE WHEN UPPER(COALESCE(TrangThai, '')) IN ('KHOA', 'BANNED', 'LOCKED') THEN 1 END) AS bi_khoa,
                (SELECT COUNT(DISTINCT MaKhachHang) FROM DAT_TOUR) AS da_dat_tour
            FROM KHACH_HANG
        ";
        return $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
    }

    // 14. LẤY DANH SÁCH KHÁCH HÀNG KÈM SỐ ĐƠN TOUR & PHÂN TRANG
    public function getPaginatedCustomers($tab = 'all', $search = '', $limit = 6, $offset = 0)
    {
        $params = [];
        $where = " WHERE 1=1 ";

        if ($tab === 'active') {
            $where .= " AND UPPER(COALESCE(k.TrangThai, '')) NOT IN ('KHOA', 'BANNED', 'LOCKED') ";
        } elseif ($tab === 'locked') {
            $where .= " AND UPPER(COALESCE(k.TrangThai, '')) IN ('KHOA', 'BANNED', 'LOCKED') ";
        }

        if (!empty($search)) {
            $where .= " AND (k.Ten ILIKE ? OR k.Email ILIKE ? OR k.MaKhachHang ILIKE ?)";
            $like = '%' . $search . '%';
            $params = [$like, $like, $like];
        }

        $sql = "
            SELECT 
                k.MaKhachHang AS id,
                k.Ten AS username,
                k.Email AS email,
                COALESCE(NULLIF(k.hinh_dai_dien, ''), '/assets/images/default-avatar.svg') AS avatar,
                CASE WHEN UPPER(k.TrangThai) IN ('KHOA', 'BANNED', 'LOCKED') THEN 'banned' ELSE 'active' END AS status,
                COUNT(DISTINCT dt.MaDatTour) AS total_trips
            FROM KHACH_HANG k
            LEFT JOIN DAT_TOUR dt ON k.MaKhachHang = dt.MaKhachHang
            {$where}
            GROUP BY k.MaKhachHang, k.Ten, k.Email, k.hinh_dai_dien, k.TrangThai
            ORDER BY k.MaKhachHang DESC
            LIMIT ? OFFSET ?
        ";

        $stmt = $this->db->prepare($sql);
        $execParams = array_merge($params, [(int)$limit, (int)$offset]);
        $stmt->execute($execParams);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 15. ĐẾM TỔNG SỐ KHÁCH THEO BỘ LỌC ĐỂ PHÂN TRANG
    public function countCustomersByFilter($tab = 'all', $search = '')
    {
        $params = [];
        $where = " WHERE 1=1 ";

        if ($tab === 'active') {
            $where .= " AND UPPER(COALESCE(TrangThai, '')) NOT IN ('KHOA', 'BANNED', 'LOCKED') ";
        } elseif ($tab === 'locked') {
            $where .= " AND UPPER(COALESCE(TrangThai, '')) IN ('KHOA', 'BANNED', 'LOCKED') ";
        }

        if (!empty($search)) {
            $where .= " AND (Ten ILIKE ? OR Email ILIKE ? OR MaKhachHang ILIKE ?)";
            $like = '%' . $search . '%';
            $params = [$like, $like, $like];
        }

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM KHACH_HANG {$where}");
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }
}
