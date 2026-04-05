<?php
/**
 * Cơ sở dữ liệu - Cấu hình kết nối
 * File cấu hình trung tâm cho tất cả kết nối database
 */

class Database {
    private $host = 'localhost';
    private $db_name = 'quanlykytucxa';
    private $username = 'root';
    private $password = '';
    private $port = 3307; // thêm port vì bạn đã đổi sang 3307
    private $conn;

    /**
     * Kết nối tới database
     * @return mysqli object hoặc null nếu thất bại
     */
    public function connect() {
        $this->conn = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->db_name,
            $this->port
        );

        // Kiểm tra lỗi kết nối
        if ($this->conn->connect_error) {
            error_log('Database Connection Failed: ' . $this->conn->connect_error);
            die('Lỗi kết nối cơ sở dữ liệu. Vui lòng kiểm tra lại.');
        }

        // Thiết lập charset
        $this->conn->set_charset('utf8mb4');

        return $this->conn;
    }

    /**
     * Lấy đối tượng kết nối
     * @return mysqli object
     */
    public static function getInstance() {
        static $instance = null;
        if ($instance === null) {
            $db = new self();
            $instance = $db->connect();
        }
        return $instance;
    }
}
?>
