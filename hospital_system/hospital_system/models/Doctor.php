<?php
require_once __DIR__ . '/../config/database.php';

class Doctor {
    private $conn;
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function findByEmail($email) {
        $query = "SELECT * FROM doctors WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO doctors (name, email, phone, gender, specialization, password, profile_pic, created_at)
                  VALUES (:name, :email, :phone, :gender, :specialization, :password, :profile_pic, NOW())";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":name", $data['name']);
        $stmt->bindParam(":email", $data['email']);
        $stmt->bindParam(":phone", $data['phone']);
        $stmt->bindParam(":gender", $data['gender']);
        $stmt->bindParam(":specialization", $data['specialization']);
        $stmt->bindParam(":password", $data['password']);
        $stmt->bindParam(":profile_pic", $data['profile_pic']);
        return $stmt->execute();
    }
    
public function updateProfile($id, $data) {
    $query = "UPDATE doctors SET name = :name, phone = :phone, gender = :gender, specialization = :specialization, profile_pic = :profile_pic WHERE id = :id";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':name', $data['name']);
    $stmt->bindParam(':phone', $data['phone']);
    $stmt->bindParam(':gender', $data['gender']);
    $stmt->bindParam(':specialization', $data['specialization']);
    $stmt->bindParam(':profile_pic', $data['profile_pic']);
    $stmt->bindParam(':id', $id);
    return $stmt->execute();
}


    public function verifyPassword($email, $password) {
        $user = $this->findByEmail($email);
        if (!$user) return false;
        return password_verify($password, $user['password']);
    }
}
?>
