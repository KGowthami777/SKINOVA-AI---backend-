<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/Database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

$alert_id = isset($data->alert_id) ? $data->alert_id : null;

if (!$alert_id) {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "Alert ID is required."));
    exit();
}

try {
    $query = "UPDATE patient_alerts SET is_read = 1 WHERE alert_id = :alert_id";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':alert_id', $alert_id);
    
    if ($stmt->execute()) {
        echo json_encode(array("success" => true, "message" => "Alert marked as read."));
    } else {
        http_response_code(500);
        echo json_encode(array("success" => false, "message" => "Failed to update alert."));
    }
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(array("success" => false, "message" => "Database error: " . $e->getMessage()));
}
?>
