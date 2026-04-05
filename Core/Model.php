<?php
/**
 * Base Model Class
 * Lớp cơ sở cho tất cả các model
 * Cung cấp các phương thức chung cho làm việc với dữ liệu
 */

abstract class Model {
    protected $db;
    protected $table;

    /**
     * Constructor - Khởi tạo kết nối database
     */
    public function __construct() {
        require_once __DIR__ . '/../Config/Database.php';
        $this->db = Database::getInstance();
    }

    /**
     * Thực thi prepared statement query
     * @param string $sql - SQL query
     * @param array $params - Mảng parameters
     * @param string $types - Các kiểu dữ liệu (s=string, i=integer, d=double, b=blob)
     * @return mysqli_result|bool
     */
    protected function executeQuery($sql, $params = [], $types = '') {
        $stmt = $this->db->prepare($sql);
        
        if (!$stmt) {
            error_log('Prepare failed: ' . $this->db->error);
            return false;
        }

        if (!empty($params) && !empty($types)) {
            $stmt->bind_param($types, ...$params);
        }

        if (!$stmt->execute()) {
            error_log('Execute failed: ' . $stmt->error);
            return false;
        }

        return $stmt->get_result();
    }

    /**
     * Lấy một bản ghi duy nhất
     * @param string $sql
     * @param array $params
     * @param string $types
     * @return array|null
     */
    protected function fetchOne($sql, $params = [], $types = '') {
        $result = $this->executeQuery($sql, $params, $types);
        if ($result && $row = $result->fetch_assoc()) {
            return $row;
        }
        return null;
    }

    /**
     * Lấy tất cả bản ghi
     * @param string $sql
     * @param array $params
     * @param string $types
     * @return array
     */
    protected function fetchAll($sql, $params = [], $types = '') {
        $result = $this->executeQuery($sql, $params, $types);
        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    /**
     * Đếm số lượng bản ghi
     * @param string $sql
     * @param array $params
     * @param string $types
     * @return int
     */
    protected function count($sql, $params = [], $types = '') {
        $result = $this->executeQuery($sql, $params, $types);
        if ($result) {
            $row = $result->fetch_assoc();
            return $row['total'] ?? 0;
        }
        return 0;
    }

    /**
     * Thực thi câu lệnh INSERT/UPDATE/DELETE
     * @param string $sql
     * @param array $params
     * @param string $types
     * @return bool
     */
    protected function execute($sql, $params = [], $types = '') {
        $stmt = $this->db->prepare($sql);
        
        if (!$stmt) {
            error_log('Prepare failed: ' . $this->db->error);
            return false;
        }

        if (!empty($params) && !empty($types)) {
            $stmt->bind_param($types, ...$params);
        }

        return $stmt->execute();
    }

    /**
     * Lấy ID của bản ghi vừa được insert
     * @return int
     */
    protected function getLastInsertId() {
        return $this->db->insert_id;
    }

    /**
     * Lấy số hàng bị ảnh hưởng
     * @return int
     */
    protected function getAffectedRows() {
        return $this->db->affected_rows;
    }

    /**
     * Lấy thông báo lỗi
     * @return string
     */
    protected function getError() {
        return $this->db->error;
    }
}
?>
