<?php
/**
 * Room Controller (Phía Sinh Viên - User)
 * Sinh viên xem DANH SÁCH TẤT CẢ CÁC PHÒNG để tra cứu giá/thông tin (Trạng thái Read Only).
 */
require_once __DIR__ . '/../Models/RoomModel.php';

class RoomController extends Controller {
    private $roomModel;

    public function __construct() {
        $this->ensureLoggedIn();
        $this->roomModel = new RoomModel();
    }

    private function ensureLoggedIn() {
        if (!$this->getSession('user_id')) {
            $this->redirect(BASE_URL . 'user/auth');
        }
    }

    public function index() {
        // đảm bảo session đã start (nếu base Controller chưa làm)
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // kiểm tra login
    if (!$this->getSession('user_id')) {
        $this->redirect('auth');
        return;
    }

    $roomModel = new RoomModel();
    $room = $roomModel->timphong();

    if(!isset($room) || !is_array($room)) {
        $_SESSION['error'] = 'Không tìm thấy thông tin phòng.';
        $this->redirect('auth/dashboard');
        return;
    }

    $this->view('list', [
        'title' => 'Thông tin Phòng của tôi',
        'rooms' => $room,
        'keyword' => ''
    ]);
       
    }
}
?>
