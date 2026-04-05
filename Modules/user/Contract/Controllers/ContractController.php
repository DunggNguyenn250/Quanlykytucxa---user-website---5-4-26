<?php
require_once __DIR__ . '/../Models/ContractModel.php';

class ContractController extends Controller {
    private $contractRepo;

    public function __construct() {
        $this->ensureLoggedIn();
        $this->contractRepo = new ContractModel();
    }

    private function ensureLoggedIn() {
        if (!$this->getSession('user_id')) {
            $this->redirect(BASE_URL . 'auth');
        }
    }

    public function index() {
       // đảm bảo session đã start
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // kiểm tra login
    if (!$this->getSession('user_id')) {
        $this->redirect('auth');
        return;
    }
        // dùng ContractModel thay vì StudentModel
    $contractModel = new ContractModel();

    // gọi hàm tìm dữ liệu; thay 'timmasv' bằng tên hàm thực tế nếu khác
    $hopdong = $contractModel->timhopdong();

        if (!$hopdong) {
        $_SESSION['error'] = 'Không tìm thấy thông tin hợp đồng.';
        $this->redirect('auth/dashboard');
        return;
    }

    // truyền trực tiếp biến 'student' vào view (không dùng 'students' => [$student])
    $this->view('list', [
        'title'   => 'Thông tin Sinh viên',
        'hopdong' => $hopdong
    ]);



    }
}
    ?>