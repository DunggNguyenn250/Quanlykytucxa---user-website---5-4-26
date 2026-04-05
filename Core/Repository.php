<?php
/**
 * Base Repository Class
 * Repository Pattern cho Data Access Layer (DAL)
 * Tách logic truy cập dữ liệu khỏi Business Logic
 */

abstract class Repository {
    protected $db;
    protected $table;

    /**
     * Constructor
     */
    public function __construct() {
        require_once __DIR__ . '/../Config/Database.php';
        $this->db = Database::getInstance();
    }

    /**
     * Lấy tất cả bản ghi
     * @return array
     */
    public function getAll() {
        $sql = "SELECT * FROM {$this->table}";
        return $this->fetchAll($sql);
    }

    /**
     * Lấy bản ghi theo ID
     * @param int $id
     * @return array|null
     */
    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = ?";
        return $this->fetchOne($sql, [$id], 'i');
    }

    /**
     * Đếm tổng số bản ghi
     * @return int
     */
    public function count() {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        $result = $this->fetchOne($sql);
        return $result ? $result['total'] : 0;
    }

    /**
     * Phân trang
     * @param int $page - Trang hiện tại (bắt đầu từ 1)
     * @param int $perPage - Số bản ghi mỗi trang
     * @return array
     */
    public function paginate($page = 1, $perPage = 10) {
        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT * FROM {$this->table} LIMIT ? OFFSET ?";
        $rows = $this->fetchAll($sql, [$perPage, $offset], 'ii');

        $total = $this->count();
        $totalPages = ceil($total / $perPage);

        return [
            'data' => $rows,
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages
        ];
    }

    /**
     * Tìm kiếm
     * @param string $column - Cột để tìm
     * @param mixed $value - Giá trị tìm kiếm
     * @return array
     */
    public function findBy($column, $value) {
        $sql = "SELECT * FROM {$this->table} WHERE {$column} = ?";
        return $this->fetchAll($sql, [$value], 's');
    }

    /**
     * Tìm kiếm một bản ghi
     * @param string $column
     * @param mixed $value
     * @return array|null
     */
    public function findOneBy($column, $value) {
        $sql = "SELECT * FROM {$this->table} WHERE {$column} = ? LIMIT 1";
        return $this->fetchOne($sql, [$value], 's');
    }

    // ===== Các phương thức trợ giúp =====

    /**
     * Thực thi prepared statement query
     * @param string $sql
     * @param array $params
     * @param string $types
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
     * Thực thi INSERT/UPDATE/DELETE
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
     * Lấy ID của bản ghi vừa insert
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

     public function getNameByMaSV($masv) {
        // Truy vấn trực tiếp bảng sinhvien
        $sql = "SELECT hoten FROM sinhvien WHERE masv = ? LIMIT 1";
        $row = $this->fetchOne($sql, [$masv], 's');
        return $row ? ($row['hoten'] ?? null) : null;
    }

}
?>
