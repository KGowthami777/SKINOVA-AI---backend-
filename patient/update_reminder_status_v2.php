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
$status = isset($data->status) ? $data->status : null;

if (!$reminder_id || !$status) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Reminder ID and status are required."
    ]);
    exit();
}

// Validate status
$valid_statuses = ['pending', 'completed', 'missed', 'cancelled'];
if (!in_array($status, $valid_statuses)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid status. Must be: pending, completed, missed, or cancelled."
    ]);
    exit();
}

try {
    // Update reminder status
    $query = "UPDATE reminders 
              SET status = :status,
                  completed_at = CASE WHEN :status = 'completed' THEN NOW() ELSE completed_at END
              WHERE reminder_id = :reminder_id";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':reminder_id', $reminder_id);
    
    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Reminder status updated successfully."
        ]);
    } else {
        throw new Exception("Failed to update reminder status");
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error: " . $e->getMessage()
    ]);
}
?>
