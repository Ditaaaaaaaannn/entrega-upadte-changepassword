<?php

namespace app\Models;

use config\DBConnection;
use PDO;

class UsersModel
{
    private $db;

    public function __construct(DBConnection $db)
    {
        $this->db = $db->getConnection();
    }

    public function signup($fullname, $mobileNumber, $password, $otp)
    {
        $stmt = $this->db->prepare("INSERT INTO users_tbl (full_name, mobile_number, password, otp) VALUES (:fullName, :mobileNumber, :password, :otp)");
        $stmt->bindParam(':fullName', $fullname, PDO::PARAM_STR);
        $stmt->bindParam(':mobileNumber', $mobileNumber, PDO::PARAM_INT);
        $stmt->bindParam(':password', $password, PDO::PARAM_STR);
        $stmt->bindParam(':otp', $otp, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function findByMobileNumber($mobileNumber)
    {
        $stmt = $this->db->prepare("SELECT * FROM users_tbl WHERE mobile_number = :mobileNumber LIMIT 1");
        $stmt->bindParam(':mobileNumber', $mobileNumber, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function verifyUser($mobileNumber)
    {
        $stmt = $this->db->prepare("UPDATE users_tbl SET is_verified = 1, otp = NULL WHERE mobile_number = :mobileNumber");
        $stmt->bindParam(':mobileNumber', $mobileNumber);
        return $stmt->execute();
    }

    public function updateFullName($id, $name)
    {
        $stmt = $this->db->prepare("UPDATE users_tbl SET full_name = :name WHERE id = :id");
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
    public function updatePassword($id, $newPasswordHashed)
    {
        $stmt = $this->db->prepare("UPDATE users_tbl SET password = :password WHERE id = :id");
        $stmt->bindParam(':password', $newPasswordHashed);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
