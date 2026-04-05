<?php
/**
 * Incident Controller (Phía Sinh Viên)
 * Sinh viên chỉ được XEM sự cố và THÊM (Báo cáo) sự cố. Không có quyền sửa/xóa/import/export.
 */
require_once __DIR__ . '/../Models/IncidentModel.php';

class IncidentController extends Controller {
    private $incidentRepo;

    public function __construct() {
        $this->ensureLoggedIn();
        $this->incidentRepo = new IncidentModel();
    }

    private function ensureLoggedIn() {
        if (!$this->getSession('user_id')) {
            $this->redirect(BASE_URL . 'user/auth');
        }
    }

    // Hiển thị danh sách sự cố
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

    $incidentModel = new IncidentModel();
    $incident = $incidentModel->timsuco();

    // Nếu model trả về mảng rỗng thì có thể không xem như là lỗi (chỉ đơn giản là chưa có sự cố), 
    // nhưng theo logic hiện tại nếu !$incident thì báo không tìm thấy.
    if (!isset($incident) || !is_array($incident)) {
        $_SESSION['error'] = 'Không tìm thấy thông tin sự cố.';
        $this->redirect('auth/dashboard');
        return;
    }

    // Truyền trực tiếp mảng danh sách sự cố
    $this->view('list', [
        'title' => 'Thông tin Sự cố',
        'incidents' => $incident
    ]);

    }

   

}
?>
