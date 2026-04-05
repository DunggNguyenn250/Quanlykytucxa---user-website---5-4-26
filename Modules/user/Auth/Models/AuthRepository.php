<?php
/**
 * Auth Repository
 * Data Access Layer cho Authentication
 */

class AuthRepository extends Repository {
    protected $table = 'taikhoan_user';

    /**
     * Lấy người dùng theo mã sinh viên
     * @param string $masv
     * @return array|null
     */
    public function findByMaSV($masv) {
        return $this->findOneBy('masv', $masv);
    }

    /**
     * Kiểm tra masv/password hợp lệ
     * @param string $masv
     * @param string $password
     * @return array|null
     */
    public function authenticate($masv, $password) {
        $user = $this->findByMaSV($masv);
        
        if (!$user) {
            return null;
        }

        // Kiểm tra password (không hash vì yêu cầu của user)
        if ($user['password'] === $password) {
            return $user;
        }

        return null;
    }

    /**
     * Tạo người dùng mới
     * @param string $masv
     * @param string $password
     * @return bool
     */
    public function create($masv, $password) {
        $sql = "INSERT INTO {$this->table} (masv, password) VALUES (?, ?)";
        return $this->execute($sql, [$masv, $password], 'ss');
    }

    /**
     * Kiểm tra masv có tồn tại
     * @param string $masv
     * @return bool
     */
    public function existsMaSV($masv) {
        return $this->findByMaSV($masv) !== null;
    }
}
?>