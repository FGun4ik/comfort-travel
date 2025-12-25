<?php
require_once __DIR__ . '/../models/Client.php';

class ClientController {
    private $db;
    private $client;

    public function __construct($db) {
        $this->db = $db;
        $this->client = new Client($db);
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
        $stmt = $this->client->read();
        $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        echo json_encode($clients);
    }

    private function getOne($id) {
        $this->client->id = $id;
        
        if($this->client->readOne()) {
            $client_arr = array(
                "id" => $this->client->id,
                "first_name" => $this->client->first_name,
                "last_name" => $this->client->last_name,
                "email" => $this->client->email,
                "phone" => $this->client->phone,
                "passport_number" => $this->client->passport_number
            );
            
            http_response_code(200);
            echo json_encode($client_arr);
        } else {
            http_response_code(404);
            echo json_encode(["message" => "Client not found"]);
        }
    }

    private function create() {
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->first_name) && !empty($data->last_name) && 
           !empty($data->email) && !empty($data->phone)) {
            $this->client->first_name = $data->first_name;
            $this->client->last_name = $data->last_name;
            $this->client->email = $data->email;
            $this->client->phone = $data->phone;
            $this->client->passport_number = $data->passport_number ?? '';
            
            if($this->client->create()) {
                http_response_code(201);
                echo json_encode(["message" => "Client created successfully"]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Unable to create client"]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Unable to create client. Data is incomplete"]);
        }
    }

    private function update($id) {
        $data = json_decode(file_get_contents("php://input"));
        
        $this->client->id = $id;
        $this->client->first_name = $data->first_name;
        $this->client->last_name = $data->last_name;
        $this->client->email = $data->email;
        $this->client->phone = $data->phone;
        $this->client->passport_number = $data->passport_number ?? '';
        
        if($this->client->update()) {
            http_response_code(200);
            echo json_encode(["message" => "Client updated successfully"]);
        } else {
            http_response_code(503);
            echo json_encode(["message" => "Unable to update client"]);
        }
    }

    private function delete($id) {
        $this->client->id = $id;
        
        if($this->client->delete()) {
            http_response_code(200);
            echo json_encode(["message" => "Client deleted successfully"]);
        } else {
            http_response_code(503);
            echo json_encode(["message" => "Unable to delete client"]);
        }
    }
}
?>