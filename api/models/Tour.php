<?php
class Tour {
    private $conn;
    private $table_name = "tours";

    public $id;
    public $name;
    public $country_id;
    public $client_id;
    public $price;
    public $duration_days;
    public $start_date;
    public $end_date;
    public $status;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = "SELECT t.*, c.name as country_name, 
                  cl.first_name, cl.last_name, cl.email
                  FROM " . $this->table_name . " t
                  LEFT JOIN countries c ON t.country_id = c.id
                  LEFT JOIN clients cl ON t.client_id = cl.id
                  ORDER BY t.start_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $query = "SELECT t.*, c.name as country_name, 
                  cl.first_name, cl.last_name, cl.email
                  FROM " . $this->table_name . " t
                  LEFT JOIN countries c ON t.country_id = c.id
                  LEFT JOIN clients cl ON t.client_id = cl.id
                  WHERE t.id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row) {
            $this->name = $row['name'];
            $this->country_id = $row['country_id'];
            $this->client_id = $row['client_id'];
            $this->price = $row['price'];
            $this->duration_days = $row['duration_days'];
            $this->start_date = $row['start_date'];
            $this->end_date = $row['end_date'];
            $this->status = $row['status'];
            return true;
        }
        return false;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (name, country_id, client_id, price, duration_days, start_date, end_date, status) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(1, $this->name);
        $stmt->bindParam(2, $this->country_id);
        $stmt->bindParam(3, $this->client_id);
        $stmt->bindParam(4, $this->price);
        $stmt->bindParam(5, $this->duration_days);
        $stmt->bindParam(6, $this->start_date);
        $stmt->bindParam(7, $this->end_date);
        $stmt->bindParam(8, $this->status);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET name = ?, country_id = ?, client_id = ?, price = ?, 
                      duration_days = ?, start_date = ?, end_date = ?, status = ? 
                  WHERE id = ?";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(1, $this->name);
        $stmt->bindParam(2, $this->country_id);
        $stmt->bindParam(3, $this->client_id);
        $stmt->bindParam(4, $this->price);
        $stmt->bindParam(5, $this->duration_days);
        $stmt->bindParam(6, $this->start_date);
        $stmt->bindParam(7, $this->end_date);
        $stmt->bindParam(8, $this->status);
        $stmt->bindParam(9, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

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