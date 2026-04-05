<?php
/**
 * Room Model
 * Xử lý business logic và database operations cho Phòng
 */

class RoomModel {
    private $db;
    protected $table = 'phong';

    public function __construct() {
        $this->db = \Database::getInstance();
    }

    /**
     * Lấy tất cả phòng
     */
  
    public function timphong(){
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
     * Tìm phòng theo mã
     */
    public function findByMasv($masv) {
        $sql = "SELECT p.* 
                FROM {$this->table} p
                JOIN hopdong h ON p.maphong = h.maphong
                WHERE h.masv = ? 
                  AND h.trangthai = 'Còn hiệu lực'";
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

    /**
     * Tìm phòng theo mã phòng
     */
    public function findByMaPhong($maphong) {
        $sql = "SELECT * FROM {$this->table} WHERE maphong = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $maphong);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $stmt->close();
        return $data;
    }

    /**
     * Tìm kiếm phòng
     */
    public function search($keyword) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE maphong LIKE ? OR sophong LIKE ? OR toa LIKE ?
                ORDER BY toa, sophong ASC";
        $search = '%' . $keyword . '%';
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('sss', $search, $search, $search);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        $stmt->close();
        return $data;
    }

    /**
     * Thêm phòng
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} 
                (maphong, sophong, toa, succhua, phonghientai, gia, trangthai) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('sssiiis', $data['maphong'], $data['sophong'], $data['toa'], 
                          $data['succhua'], $data['phonghientai'], $data['gia'], 
                          $data['trangthai']);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    /**
     * Cập nhật phòng
     */
    public function update($maphong, $data) {
        $sql = "UPDATE {$this->table} 
                SET sophong=?, toa=?, succhua=?, phonghientai=?, gia=?, trangthai=? 
                WHERE maphong=?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ssiiiss', $data['sophong'], $data['toa'], $data['succhua'], 
                          $data['phonghientai'], $data['gia'], $data['trangthai'], $maphong);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    /**
     * Xóa phòng
     */
    public function delete($maphong) {
        $sql = "DELETE FROM {$this->table} WHERE maphong = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $maphong);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    /**
     * Kiểm tra mã phòng tồn tại
     */
    public function existsMaPhong($maphong) {
        return $this->findByMaPhong($maphong) !== null;
    }
}
?>
