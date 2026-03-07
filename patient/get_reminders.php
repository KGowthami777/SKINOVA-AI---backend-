<?php
// CORS Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$response = array();

if (!empty($_GET['patient_id'])) {
    
    $database = new Database();
    $db = $database->getConnection();
    
    $patient_id = intval($_GET['patient_id']);
    
    $query = "SELECT * FROM reminders 
              WHERE patient_id = :patient_id AND is_completed = 0
              ORDER BY reminder_date ASC, reminder_time ASC";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(":patient_id", $patient_id);
    $stmt->execute();
    
    $reminders = array();
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $reminder = array(
            'reminder_id' => $row['reminder_id'],
            'reminder_title' => $row['reminder_title'],
            'reminder_message' => $row['reminder_message'],
            'reminder_date' => $row['reminder_date'],
            'reminder_time' => $row['reminder_time'],
            'is_recurring' => $row['is_recurring'],
            'recurrence_pattern' => $row['recurrence_pattern'],
            'created_at' => $row['created_at']
        );
        array_push($reminders, $reminder);
    }
    
    $response['success'] = true;
    $response['data'] = $reminders;
    
} else {
    $response['success'] = false;
    $response['message'] = 'Patient ID is required.';
}

echo json_encode($response);
?>
