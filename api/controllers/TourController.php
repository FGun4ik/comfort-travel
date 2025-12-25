<?php
require_once __DIR__ . '/../models/Tour.php';

class TourController {
    private $db;
    private $tour;

    public function __construct($db) {
        $this->db = $db;
        $this->tour = new Tour($db);
    }

    public function handleRequest($method, $id = null) {
        switch($method) {
            case 'GET':
                if($id) {
                    $this->getOne($id);
                } else {
                    $this->getAll();
                }
                break;
            case 'POST':
                $this->create();
                break;
            case 'PUT':
                $this->update($id);
                break;
            case 'DELETE':
                $this->delete($id);
                break;
            default:
                http_response_code(405);
                echo json_encode(["message" => "Method not allowed"]);
        }
    }

    private function getAll() {
        $stmt = $this->tour->read();
        $tours = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        echo json_encode($tours);
    }

    private function getOne($id) {
        $this->tour->id = $id;
        
        if($this->tour->readOne()) {
            $tour_arr = array(
                "id" => $this->tour->id,
                "name" => $this->tour->name,
                "country_id" => $this->tour->country_id,
                "client_id" => $this->tour->client_id,
                "price" => $this->tour->price,
                "duration_days" => $this->tour->duration_days,
                "start_date" => $this->tour->start_date,
                "end_date" => $this->tour->end_date,
                "status" => $this->tour->status
            );
            
            http_response_code(200);
            echo json_encode($tour_arr);
        } else {
            http_response_code(404);
            echo json_encode(["message" => "Tour not found"]);
        }
    }

    private function create() {
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->name) && !empty($data->country_id) && 
           !empty($data->price) && !empty($data->start_date)) {
            $this->tour->name = $data->name;
            $this->tour->country_id = $data->country_id;
            $this->tour->client_id = $data->client_id ?? null;
            $this->tour->price = $data->price;
            $this->tour->duration_days = $data->duration_days;
            $this->tour->start_date = $data->start_date;
            $this->tour->end_date = $data->end_date;
            $this->tour->status = $data->status ?? 'available';
            
            if($this->tour->create()) {
                http_response_code(201);
                echo json_encode(["message" => "Tour created successfully"]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Unable to create tour"]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Unable to create tour. Data is incomplete"]);
        }
    }

    private function update($id) {
        $data = json_decode(file_get_contents("php://input"));
        
        $this->tour->id = $id;
        $this->tour->name = $data->name;
        $this->tour->country_id = $data->country_id;
        $this->tour->client_id = $data->client_id ?? null;
        $this->tour->price = $data->price;
        $this->tour->duration_days = $data->duration_days;
        $this->tour->start_date = $data->start_date;
        $this->tour->end_date = $data->end_date;
        $this->tour->status = $data->status ?? 'available';
        
        if($this->tour->update()) {
            http_response_code(200);
            echo json_encode(["message" => "Tour updated successfully"]);
        } else {
            http_response_code(503);
            echo json_encode(["message" => "Unable to update tour"]);
        }
    }

    private function delete($id) {
        $this->tour->id = $id;
        
        if($this->tour->delete()) {
            http_response_code(200);
            echo json_encode(["message" => "Tour deleted successfully"]);
        } else {
            http_response_code(503);
            echo json_encode(["message" => "Unable to delete tour"]);
        }
    }
}
?>