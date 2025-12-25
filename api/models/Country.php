<?php
class Country {
    private $conn;
    private $table_name = "countries";

    public $id;
    public $name;
    public $code;
    public $description;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Получить все страны
    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Получить одну страну
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row) {
            $this->name = $row['name'];
            $this->code = $row['code'];
            $this->description = $row['description'];
            return true;
        }
        return false;
    }

    // Создать страну
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (name, code, description) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(1, $this->name);
        $stmt->bindParam(2, $this->code);
        $stmt->bindParam(3, $this->description);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Обновить страну
    public function update() {
        $query = "UPDATE " . $this->table_name . " SET name = ?, code = ?, description = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(1, $this->name);
        $stmt->bindParam(2, $this->code);
        $stmt->bindParam(3, $this->description);
        $stmt->bindParam(4, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Удалить страну
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>