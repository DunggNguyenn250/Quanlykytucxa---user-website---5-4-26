<?php
/**
 * Auth Model
 * Xử lý logic xác thực người dùng
 */

class AuthModel extends Model {
    protected $table = 'taikhoan_user';

    /**
     * Lấy người dùng theo mã sinh viên
     * @param string $masv
     * @return array|null
     */
    public function getUserByMaSV($masv) {
        $sql = "SELECT * FROM {$this->table} WHERE masv = ?";
        return $this->fetchOne($sql, [$masv], 's');
    }

    /**
     * Kiểm tra mã sinh viên có tồn tại không
     * @param string $masv
     * @return bool
     */
    public function masvExists($masv) {
        return $this->getUserByMaSV($masv) !== null;
    }

    /**
     * Thêm tài khoản mới cho sinh viên
     * @param string $masv
     * @param string $password
     * @return bool
     */
    public function createUser($masv, $password) {
        $sql = "INSERT INTO {$this->table} (masv, password) VALUES (?, ?)";
        return $this->execute($sql, [$masv, $password], 'ss');
    }

    /**
     * Cập nhật mật khẩu theo masv
     * @param string $masv
     * @param string $newPassword
     * @return bool
     */
    public function updatePassword($masv, $newPassword) {
        $sql = "UPDATE {$this->table} SET password = ? WHERE masv = ?";
        return $this->execute($sql, [$newPassword, $masv], 'ss');
    }
}