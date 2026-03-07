<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/Database.php';

$database = new Database();
$db = $database->getConnection();

try {
    // Get current date/time
    $current_datetime = date('Y-m-d H:i:s');
    $current_date = date('Y-m-d');
    
    // Update reminders that are past their time today and still pending to 'missed'
    $query = "UPDATE reminders 
              SET status = 'missed'
              WHERE (status = 'pending' OR status IS NULL)
              AND reminder_date < :current_date";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':current_date', $current_date);
    $stmt->execute();
    
    $updated_count = $stmt->rowCount();
    
    echo json_encode([
        "success" => true,
        "message" => "Updated $updated_count missed reminders.",
        "updated_count" => $updated_count
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error: " . $e->getMessage()
    ]);
}
?>
