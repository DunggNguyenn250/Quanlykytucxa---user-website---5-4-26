<?php
/**
 * User Router
 * Chuyên định tuyến các module dành riêng cho Sinh Viên (User) thuộc thư mục Modules/user
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once BASE_PATH . '/Core/Repository.php';

// Lưu ý: Các URL đi vào đây thường bị xóa mất chữ 'user' (nếu bạn làm router tổng phân luồng từ index)
// Hoặc nếu nó vẫn còn chữ 'user' ở mảng URL thì ta cần triệt tiêu nó.
$url = $_GET['url'] ?? '';
$path = trim($url, '/');

if (($qpos = strpos($path, '?')) !== false) {
    $path = substr($path, 0, $qpos);
}

// Phân tích path: user/module/action/param1/param2...
$segments = explode('/', filter_var($path, FILTER_SANITIZE_URL));
$segments = array_values(array_filter($segments));


if (isset($segments[0]) && $segments[0] === 'user') {
    array_shift($segments); // bỏ 'user'
}



// Handle 'dashboard' shortcut -> nhảy về trang xem hồ sơ
if (isset($segments[0]) && $segments[0] === 'dashboard') {
    $segments = ['auth', 'dashboard'];
}

// Default: mặc định nếu gõ /user thì về màn hình đăng nhập
$module = $segments[0] ?? 'auth';
$action = $segments[1] ?? 'index';
$params = array_slice($segments, 2);



$modulePath = BASE_PATH . '/Modules/user/' . ucfirst($module);

if (!is_dir($modulePath)) {
    // Nếu sinh viên gõ bậy bạ một module không tồn tại, đá về trang cá nhân của họ
    if ($_SESSION['user_id'] ?? null) {
        header('Location: ' . BASE_URL . '/auth/dashboard');
    } else {
        header('Location: ' . BASE_URL . '/auth');
    }
    exit;
}

// Load controller
$controllerName = ucfirst($module) . 'Controller';
$controllerPath = $modulePath . '/Controllers/' . $controllerName . '.php';

if (!file_exists($controllerPath)) {
    die('Controller không tìm thấy: ' . htmlspecialchars($controllerName));
}

require_once $controllerPath;

if (!class_exists($controllerName)) {
    die('Class không tồn tại: ' . htmlspecialchars($controllerName));
}

$controller = new $controllerName();

$method = $action;
if (!method_exists($controller, $method)) {
    // Fallback to index if action not found
    if (method_exists($controller, 'index')) {
        $method = 'index';
        $params = [];
    } else {
         die('Method không tồn tại: ' . htmlspecialchars($method));
    }
}

call_user_func_array([$controller, $method], $params);
?>
