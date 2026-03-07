<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/Database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

$reminder_id = isset($data->reminder_id) ? $data->reminder_id : null;
$is_active = isset($data->is_active) ? $data->is_active : null;

if (!$reminder_id || $is_active === null) {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "Missing required fields."));
    exit();
}

try {
    $query = "UPDATE reminders SET is_active = :is_active WHERE reminder_id = :reminder_id";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':is_active', $is_active, PDO::PARAM_INT);
    $stmt->bindParam(':reminder_id', $reminder_id);
    
    if ($stmt->execute()) {
        echo json_encode(array(
            "success" => true,
            "message" => "Reminder status updated successfully."
        ));
    } else {
        http_response_code(500);
        echo json_encode(array("success" => false, "message" => "Failed to update reminder."));
    }
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(array("success" => false, "message" => "Database error: " . $e->getMessage()));
}
?>
