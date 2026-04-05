<?php
/**
 * Student Model
 * Xử lý business logic liên quan đến sinh viên
 */

class StudentModel extends Model {
    protected $table = 'sinhvien';

  

    public function timmasv(){
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $masv = $_SESSION['masv'] ?? null;
        if (empty($masv)) {
            return null;
        }

        return $this->findByMaSV($masv);


    }
   

    public function findByMaSV($masv) {
        $sql = "SELECT * FROM {$this->table} WHERE masv = ?";
        return $this->fetchOne($sql, [$masv], 's');
    }

  

 

    /**
     * Cập nhật sinh viên
     * @param string $masv
     * @param array $data
     * @return bool
     */
    public function updateStudent($masv, $data) {
        $sql = "UPDATE {$this->table} 
                SET hoten = ?, lop = ?, gioitinh = ?, cccd = ?, 
                    sodienthoai = ?, email = ?, diachi = ? 
                WHERE masv = ?";

        return $this->execute(
            $sql,
            [
                $data['hoten'],
                $data['lop'],
                $data['gioitinh'],
                $data['cccd'],
                $data['sodienthoai'],
                $data['email'],
                $data['diachi'],
                $masv
            ],
             'ssssssss'
        );
    }


    
  
}
     

?>