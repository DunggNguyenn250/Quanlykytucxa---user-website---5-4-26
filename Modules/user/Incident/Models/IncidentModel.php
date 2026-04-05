<?php
/**
 * Incident Model
 * Xử lý business logic và database operations cho Sự Cố
 */

class IncidentModel {
    private $db;
    protected $table = 'suco';

    public function __construct() {
        $this->db = \Database::getInstance();
    }

    /**
     * Lấy tất cả sự cố
     */
  
    public function timsuco(){
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $masv = $_SESSION['masv'] ?? null;
        if (empty($masv)) {
            return null;
        }

        return $this->findByMasv($masv);
    }

    /**
     * Tìm tất cả sự cố của phòng mà sinh viên đang ở
     */
    public function findByMasv($masv) {
        $sql = "SELECT s.* 
                FROM {$this->table} s
                JOIN hopdong h ON s.maphong = h.maphong
                WHERE h.masv = ? 
                  AND h.trangthai = 'Còn hiệu lực'
                ORDER BY s.ngaybao DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $masv);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        
        $stmt->close();
        return $data;
    }

   
}
?>
