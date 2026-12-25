<?php
session_start();
ini_set('log_errors', '1');
ini_set('display_errors', $_ENV['APP_DEBUG'] ?? '0');

require_once __DIR__ . '/../controllers/GuideController.php';
require_once __DIR__ . '/../controllers/HomeController.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/AdminController.php';
require_once __DIR__ . '/../controllers/ProfileController.php';
require_once __DIR__ . '/../controllers/TourController.php';
require_once __DIR__ . '/../controllers/AdminTourController.php';
require_once __DIR__ . '/../controllers/AdminBookingController.php';
require_once __DIR__ . '/../controllers/ChatController.php';
require_once __DIR__ . '/../controllers/ContactController.php';
require_once __DIR__ . '/../controllers/CommunityController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$routes = [
    'GET' => [
        '/'                            => ['HomeController', 'index'],
        '/about'                       => ['HomeController', 'about'],
        '/community-guidelines'        => ['HomeController', 'communityGuidelines'],
        '/community'                   => ['CommunityController', 'index'],
        '/login'                       => ['AuthController', 'showLogin'],
        '/register'                    => ['AuthController', 'showRegister'],
        '/forgot-password'             => ['AuthController', 'showForgotPassword'],
        '/reset-password'              => ['AuthController', 'showResetPassword'],
        '/logout'                      => ['AuthController', 'logout'],
        '/profile'                     => ['ProfileController', 'index'],
        '/contact'                     => ['ContactController', 'index'],
        '/tours'                       => ['TourController', 'index'],
        '/my-bookings'                 => ['TourController', 'myBookings'],
        '/tour/momo-callback'          => ['TourController', 'momoCallback'],
        '/tour/vnpay-return'           => ['TourController', 'vnpayReturn'],
        '/tour/search-image'           => ['TourController', 'searchByImage'],
        '/tour/searchByImage'          => ['TourController', 'searchByImage'],
        '/tour/check-seats'            => ['TourController', 'checkRemainingSeats'],
        '/chat/messages'               => ['ChatController', 'getMessages'],
        '/guide'                       => ['GuideController', 'index'],
        '/guide/checkin'               => ['GuideController', 'checkin'],
        '/guide/statistics'            => ['GuideController', 'statistics'],
        '/guide/reports'               => ['GuideController', 'reports'],
        '/admin/login'                 => ['AdminController', 'showLogin'],
        '/admin/logout'                => ['AdminController', 'logout'],
        '/admin/verify-pin'            => ['AdminController', 'showVerifyPin'],
        '/admin/dashboard'             => ['AdminController', 'dashboard'],
        '/admin/api/notifications'     => ['AdminController', 'getNotificationApi'],
        '/admin/notifications'         => ['AdminController', 'getNotificationApi'],
        '/admin/users'                 => ['AdminController', 'users'],
        '/admin/employees'             => ['AdminController', 'employees'],
        '/admin/locations'             => ['AdminController', 'locations'],
        '/admin/reports'               => ['AdminController', 'reports'],
        '/admin/guide-reports'         => ['AdminController', 'guideReports'],
        '/admin/chat'                  => ['ChatController', 'adminChat'],
        '/admin/tours'                 => ['AdminTourController', 'index'],
        '/admin/tours/create'          => ['AdminTourController', 'create'],
        '/admin/tours/stats'           => ['AdminTourController', 'tourStats'],
        '/admin/pickup-points'         => ['AdminTourController', 'pickupPoints'],
        '/admin/promotions'            => ['AdminTourController', 'promotions'],
        '/admin/ai-samples'            => ['AdminTourController', 'landmarkSamples'],
        '/admin/bookings'              => ['AdminBookingController', 'index'],
        '/admin/schedules/assignments' => ['AdminTourController', 'assignments'],
    ],
    'POST' => [
        '/login'                             => ['AuthController', 'login'],
        '/register'                          => ['AuthController', 'register'],
        '/forgot-password'                   => ['AuthController', 'requestPasswordReset'],
        '/reset-password'                    => ['AuthController', 'resetPassword'],
        '/profile/update'                    => ['ProfileController', 'update'],
        '/profile/avatar'                    => ['ProfileController', 'uploadAvatar'],
        '/profile/cover'                     => ['ProfileController', 'uploadCover'],
        '/contact/store'                     => ['ContactController', 'store'],
        '/community/store'                   => ['CommunityController', 'store'],
        '/community/comment'                 => ['CommunityController', 'comment'],
        '/community/comment/delete'          => ['CommunityController', 'deleteComment'],
        '/community/report'                  => ['CommunityController', 'report'],
        '/community/post/delete'             => ['CommunityController', 'delete'],
        '/tour/checkout'                     => ['TourController', 'checkout'],
        '/tour/process-booking'              => ['TourController', 'processBooking'],
        '/tour/cancel'                       => ['TourController', 'cancelBooking'],
        '/tour/paypal-confirm'               => ['TourController', 'confirmPayPalPayment'],
        '/tour/vnpay-payment'                => ['TourController', 'processVnpayPayment'],
        '/tour/process-vnpay'                => ['TourController', 'processVnpayPayment'],
        '/tour/momo-payment'                 => ['TourController', 'processMomoPayment'],
        '/tour/momo-callback'                => ['TourController', 'momoCallback'],
        '/tour/review'                       => ['TourController', 'review'],
        '/tour/search-image'                 => ['TourController', 'searchByImage'],
        '/tour/searchByImage'                => ['TourController', 'searchByImage'],
        '/chat/send'                         => ['ChatController', 'sendMessage'],
        '/ai/chat.php'                       => ['ChatController', 'sendMessage'],
        '/guide/accept'                      => ['GuideController', 'accept'],
        '/guide/reject'                      => ['GuideController', 'reject'],
        '/guide/update-status'               => ['GuideController', 'updateTourStatus'],
        '/guide/reports/save'                => ['GuideController', 'saveReport'],
        '/guide/toggle-checkin'              => ['GuideController', 'toggleCheckin'],
        '/admin/login'                       => ['AuthController', 'login'],
        '/admin/verify-pin'                  => ['AdminController', 'verifyPin'],
        '/admin/locations/store'             => ['AdminController', 'storeLocation'],
        '/admin/employees/store'             => ['AdminController', 'storeEmployee'],
        '/admin/employees/update-role'       => ['AdminController', 'updateEmployeeRole'],
        '/admin/employees/update-status'     => ['AdminController', 'updateEmployeeStatus'],
        '/admin/chat/send'                   => ['ChatController', 'adminSendMessage'],
        '/admin/tours/store'                 => ['AdminTourController', 'store'],
        '/admin/tours/reviews/reply'         => ['AdminTourController', 'replyReview'],
        '/admin/tours/reviews/delete-reply'  => ['AdminTourController', 'deleteReply'],
        '/admin/pickup-points/store'         => ['AdminTourController', 'storePickupPoint'],
        '/admin/pickup-points/update'        => ['AdminTourController', 'updatePickupPoint'],
        '/admin/pickup-points/delete'        => ['AdminTourController', 'deletePickupPoint'],
        '/admin/pickup-points/toggle'        => ['AdminTourController', 'togglePickupPoint'],
        '/admin/schedules/update-guide'      => ['AdminTourController', 'updateGuideAssignment'],
        '/admin/promotions/store'            => ['AdminTourController', 'storePromotion'],
        '/admin/ai-samples/store'            => ['AdminTourController', 'storeLandmarkSample'],
    ]
];

if (isset($routes[$method][$uri])) {
    [$controllerName, $methodName] = $routes[$method][$uri];
    $controller = new $controllerName();
    $controller->$methodName();
    exit;
}

if ($method === 'GET' && preg_match('/^\/tour\/detail\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new TourController())->show($matches[1]);
    exit;
}

if ($method === 'GET' && preg_match('/^\/tour\/success\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new TourController())->success($matches[1]);
    exit;
}

if ($method === 'POST' && preg_match('/^\/admin\/users\/ban\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminController())->banUser($matches[1]);
    exit;
}

if ($method === 'POST' && preg_match('/^\/admin\/tours\/toggle\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminTourController())->toggleStatus($matches[1]);
    exit;
}

if ($method === 'GET' && preg_match('/^\/admin\/tours\/detail\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminTourController())->detail($matches[1]);
    exit;
}

if ($method === 'GET' && preg_match('/^\/admin\/tours\/edit\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminTourController())->edit($matches[1]);
    exit;
}

if ($method === 'POST' && preg_match('/^\/admin\/tours\/update\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminTourController())->update($matches[1]);
    exit;
}

if ($method === 'GET' && preg_match('/^\/admin\/tours\/reviews\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminTourController())->tourReviews($matches[1]);
    exit;
}

if ($method === 'POST' && preg_match('/^\/admin\/tours\/reviews\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminTourController())->replyReview();
    exit;
}

if ($method === 'GET' && preg_match('/^\/admin\/tours\/schedules\/passengers\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminTourController())->schedulePassengers($matches[1]);
    exit;
}

if ($method === 'GET' && preg_match('/^\/admin\/tours\/schedules\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminTourController())->schedules($matches[1]);
    exit;
}

if ($method === 'POST' && preg_match('/^\/admin\/tours\/schedules\/store\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminTourController())->storeSchedule($matches[1]);
    exit;
}

if ($method === 'POST' && preg_match('/^\/admin\/tours\/schedules\/assign\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminTourController())->reassignSchedule($matches[1]);
    exit;
}

if ($method === 'POST' && preg_match('/^\/admin\/tours\/schedules\/cancel\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminTourController())->cancelSchedule($matches[1]);
    exit;
}

if ($method === 'POST' && preg_match('/^\/admin\/tours\/schedules\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    $id = $matches[1];
    if ($id !== 'assign' && $id !== 'cancel') {
        (new AdminTourController())->storeSchedule($id);
        exit;
    }
}

if ($method === 'POST' && preg_match('/^\/admin\/promotions\/toggle\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminTourController())->togglePromotion($matches[1]);
    exit;
}

if ($method === 'POST' && preg_match('/^\/admin\/ai-samples\/delete\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminTourController())->deleteLandmarkSample($matches[1]);
    exit;
}

if ($method === 'POST' && preg_match('/^\/admin\/bookings\/confirm\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminBookingController())->confirm($matches[1]);
    exit;
}

if ($method === 'POST' && preg_match('/^\/admin\/bookings\/cancel\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminBookingController())->cancel($matches[1]);
    exit;
}

if ($method === 'POST' && preg_match('/^\/admin\/bookings\/refund-complete\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminBookingController())->completeCancellationRefund($matches[1]);
    exit;
}

if ($method === 'POST' && preg_match('/^\/admin\/bookings\/reject-cancellation\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminBookingController())->rejectCancellationRequest($matches[1]);
    exit;
}

if ($method === 'POST' && preg_match('/^\/admin\/bookings\/mark-paid\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminBookingController())->markPaid($matches[1]);
    exit;
}

if ($method === 'GET' && preg_match('/^\/admin\/bookings\/detail\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminBookingController())->detail($matches[1]);
    exit;
}

if ($method === 'POST' && preg_match('/^\/admin\/reports\/(ignore|handle)\/([A-Za-z0-9_-]+)(\/delete)?$/D', $uri, $matches)) {
    $reportId = $matches[2];
    $action = $matches[1] === 'handle' && isset($matches[3]) ? 'delete' : 'ignore';
    (new AdminController())->handleReport($reportId, $action);
    exit;
}

if ($method === 'POST' && preg_match('/^\/admin\/guide-reports\/review\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    (new AdminController())->reviewGuideReport($matches[1]);
    exit;
}

if ($method === 'POST' && preg_match('/^\/admin\/locations\/(update|delete)\/([A-Za-z0-9_-]+)$/D', $uri, $matches)) {
    $controller = new AdminController();
    $matches[1] === 'update'
        ? $controller->updateLocation($matches[2])
        : $controller->deleteLocation($matches[2]);
    exit;
}

$staticFile = __DIR__ . $uri;
if (file_exists($staticFile) && is_file($staticFile)) {
    $extension = strtolower(pathinfo($staticFile, PATHINFO_EXTENSION));
    $mimeTypes = [
        'css'  => 'text/css',
        'js'   => 'application/javascript',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif'  => 'image/gif',
        'svg'  => 'image/svg+xml',
        'webp' => 'image/webp'
    ];
    if (isset($mimeTypes[$extension])) {
        header('Content-Type: ' . $mimeTypes[$extension]);
        readfile($staticFile);
        exit;
    }
}

http_response_code(404);
echo "404 - Không tìm thấy trang yêu cầu.";
exit;
