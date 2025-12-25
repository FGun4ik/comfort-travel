<?php
require_once __DIR__ . '/../models/Country.php';

class CountryController {
    private $db;
    private $country;

    public function __construct($db) {
        $this->db = $db;
        $this->country = new Country($db);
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
        $stmt = $this->country->read();
        $countries = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        echo json_encode($countries);
    }

    private function getOne($id) {
        $this->country->id = $id;
        
        if($this->country->readOne()) {
            $country_arr = array(
                "id" => $this->country->id,
                "name" => $this->country->name,
                "code" => $this->country->code,
                "description" => $this->country->description
            );
            
            http_response_code(200);
            echo json_encode($country_arr);
        } else {
            http_response_code(404);
            echo json_encode(["message" => "Country not found"]);
        }
    }

    private function create() {
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->name) && !empty($data->code)) {
            $this->country->name = $data->name;
            $this->country->code = $data->code;
            $this->country->description = $data->description ?? '';
            
            if($this->country->create()) {
                http_response_code(201);
                echo json_encode(["message" => "Country created successfully"]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Unable to create country"]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Unable to create country. Data is incomplete"]);
        }
    }

    private function update($id) {
        $data = json_decode(file_get_contents("php://input"));
        
        $this->country->id = $id;
        $this->country->name = $data->name;
        $this->country->code = $data->code;
        $this->country->description = $data->description ?? '';
        
        if($this->country->update()) {
            http_response_code(200);
            echo json_encode(["message" => "Country updated successfully"]);
        } else {
            http_response_code(503);
            echo json_encode(["message" => "Unable to update country"]);
        }
    }

    private function delete($id) {
        $this->country->id = $id;
        
        if($this->country->delete()) {
            http_response_code(200);
            echo json_encode(["message" => "Country deleted successfully"]);
        } else {
            http_response_code(503);
            echo json_encode(["message" => "Unable to delete country"]);
        }
    }
}
?>