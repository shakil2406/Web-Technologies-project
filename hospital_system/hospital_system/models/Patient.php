<?php
require_once __DIR__ . '/../config/database.php';

class Patient {
    private $conn;
    private $table = 'patients';

    public function __construct(){
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll(){
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function search($query){
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE name LIKE :q OR symptoms LIKE :q ORDER BY created_at DESC");
        $stmt->execute([':q' => "%$query%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id){
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data){
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (name, email, phone, gender, symptoms) VALUES (:name,:email,:phone,:gender,:symptoms)");
        return $stmt->execute([
            ':name'=>$data['name'],
            ':email'=>$data['email'],
            ':phone'=>$data['phone'],
            ':gender'=>$data['gender'],
            ':symptoms'=>$data['symptoms']
        ]);
    }

    public function update($id, $data){
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET name=:name, email=:email, phone=:phone, gender=:gender, symptoms=:symptoms WHERE id=:id");
        return $stmt->execute([
            ':name'=>$data['name'],
            ':email'=>$data['email'],
            ':phone'=>$data['phone'],
            ':gender'=>$data['gender'],
            ':symptoms'=>$data['symptoms'],
            ':id'=>$id
        ]);
    }

    public function delete($id){
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=:id");
        return $stmt->execute([':id'=>$id]);
    }
}
?>
