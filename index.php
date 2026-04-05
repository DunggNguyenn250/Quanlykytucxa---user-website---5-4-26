<?php
/**
 * QuanLyKTX - Trang Chủ (Index)
 * Xác định hiển thị login hay dashboard
 */

session_start();

// Định nghĩa base path
define('BASE_PATH', __DIR__);
define('BASE_URL', 'http://localhost/HellomynameisPencilan/QuanLyKTX_MVC/user/');

// Load database config
require_once BASE_PATH . '/Config/Database.php';

// Load Core Controller
require_once BASE_PATH . '/Core/Controller.php';

// THÊM DÒNG NÀY: Load Core Model để tất cả các Model con có thể kế thừa
require_once BASE_PATH . '/Core/Model.php';

// Gọi Router để xử lý request
require_once BASE_PATH . '/UserRouter.php';
?>