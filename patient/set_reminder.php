<?php
// CORS Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$data = json_decode(file_get_contents("php://input"));
$response = array();

if (
    !empty($data->patient_id) &&
    !empty($data->reminder_title) &&
    !empty($data->reminder_date) &&
    !empty($data->reminder_time)
) {
    
    $database = new Database();
    $db = $database->getConnection();
    
    $patient_id = intval($data->patient_id);
    $reminder_title = htmlspecialchars(strip_tags($data->reminder_title));
    $reminder_message = isset($data->reminder_message) ? htmlspecialchars(strip_tags($data->reminder_message)) : '';
    $reminder_date = htmlspecialchars(strip_tags($data->reminder_date));
    $reminder_time = htmlspecialchars(strip_tags($data->reminder_time));
    $is_recurring = isset($data->is_recurring) ? intval($data->is_recurring) : 0;
    $recurrence_pattern = isset($data->recurrence_pattern) ? htmlspecialchars(strip_tags($data->recurrence_pattern)) : null;
    
    $query = "INSERT INTO reminders (patient_id, reminder_title, reminder_message, reminder_date, reminder_time, is_recurring, recurrence_pattern) 
              VALUES (:patient_id, :reminder_title, :reminder_message, :reminder_date, :reminder_time, :is_recurring, :recurrence_pattern)";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(":patient_id", $patient_id);
    $stmt->bindParam(":reminder_title", $reminder_title);
    $stmt->bindParam(":reminder_message", $reminder_message);
    $stmt->bindParam(":reminder_date", $reminder_date);
    $stmt->bindParam(":reminder_time", $reminder_time);
    $stmt->bindParam(":is_recurring", $is_recurring);
    $stmt->bindParam(":recurrence_pattern", $recurrence_pattern);
    
    try {
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Reminder set successfully!';
            $response['reminder_id'] = $db->lastInsertId();
        } else {
            $response['success'] = false;
            $response['message'] = 'Failed to set reminder.';
        }
    } catch (PDOException $e) {
        $response['success'] = false;
        $response['message'] = 'Database error: ' . $e->getMessage();
    }
    
} else {
    $response['success'] = false;
    $response['message'] = 'Missing required fields.';
}

echo json_encode($response);
?>
