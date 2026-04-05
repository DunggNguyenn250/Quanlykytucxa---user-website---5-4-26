<?php

class ContractModel {
    private $db;
    protected $table = 'hopdong';

    public function __construct() {
        $this->db = \Database::getInstance();
    }

    public function timhopdong(){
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
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $masv);
        $stmt->execute();
        $result = $stmt->get_result();
        // Return a single contract (or the first one found) for simplicity, matching the existing flow
        $data = $result->fetch_assoc();
        $stmt->close();
        return $data;
    }



}



?>