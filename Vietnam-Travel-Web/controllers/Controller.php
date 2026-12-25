<?php
require_once __DIR__ . '/../helpers/IdGenerator.php';

class Controller
{
    protected function view($name, $data = [])
    {
        $data['uri'] = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $data['csrf_token'] = $this->getCsrfToken();
        $data['user'] = $this->getCurrentUser();
        extract($data);

        $viewPath = __DIR__ . '/../views/' . $name . '.php';
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            die("View không tồn tại: $name");
        }
    }

    protected function getCurrentUser()
    {
        return isset($_SESSION['user_id']) ? [
            'id'       => $_SESSION['user_id'],
            'username' => $_SESSION['username'] ?? '',
            'email'    => $_SESSION['email'] ?? '',
            'role'     => $_SESSION['role'] ?? 'user',
            'avatar'   => $_SESSION['avatar'] ?? '/assets/images/default-avatar.svg'
        ] : null;
    }

    protected function isLoggedIn()
    {
        return isset($_SESSION['user_id']);
    }

    protected function isAdmin()
    {
        if (($_SESSION['role'] ?? '') !== 'admin' || empty($_SESSION['user_id'])) {
            return false;
        }

        $stmt = Database::getInstance()->getConnection()->prepare("
            SELECT 1
            FROM NHAN_VIEN
            WHERE MaNhanVien = ?
              AND UPPER(TRIM(VaiTro)) = 'ADMIN'
              AND UPPER(COALESCE(TrangThaiNhanVien, 'HOAT_DONG')) = 'HOAT_DONG'
        ");
        $stmt->execute([$_SESSION['user_id']]);
        return (bool)$stmt->fetchColumn();
    }

    protected function clearCurrentUserSession()
    {
        unset(
            $_SESSION['user_id'],
            $_SESSION['username'],
            $_SESSION['email'],
            $_SESSION['role'],
            $_SESSION['avatar'],
            $_SESSION['pin_verified']
        );
    }

    protected function requireLogin()
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('/login');
        }
    }

    protected function redirect($url)
    {
        header("Location: $url");
        exit;
    }

    protected function json($data, $statusCode = 200)
    {
        if (ob_get_level()) ob_end_clean();
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function getCsrfToken()
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function validateCsrf()
    {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            $this->json(['error' => 'Yêu cầu không hợp lệ (CSRF)'], 403);
        }
    }

    protected function validateCsrfForForm()
    {
        $token = $_POST['csrf_token'] ?? '';
        return hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }

    protected function sanitize($input)
    {
        if ($input === null) return '';
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
}
