<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/Database.php';

$database = new Database();
$db = $database->getConnection();

$patient_id = isset($_GET['patient_id']) ? $_GET['patient_id'] : null;

if (!$patient_id) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Patient ID is required"
    ]);
    exit();
}

try {
    // First, auto-update missed reminders
    $current_date = date('Y-m-d');
    $update_query = "UPDATE reminders 
                     SET status = 'missed'
                     WHERE (status = 'pending' OR status IS NULL)
                     AND reminder_date < :current_date
                     AND patient_id = :patient_id";
    
    $update_stmt = $db->prepare($update_query);
    $update_stmt->bindParam(':current_date', $current_date);
    $update_stmt->bindParam(':patient_id', $patient_id);
    $update_stmt->execute();
    
    // Get all reminders
    $query = "SELECT 
                reminder_id,
                reminder_title,
                reminder_time,
                reminder_date,
                'medication' as reminder_type,
                1 as is_active,
                COALESCE(status, 'pending') as status,
                completed_at,
                is_recurring,
                created_at
              FROM reminders 
              WHERE patient_id = :patient_id
              ORDER BY reminder_date DESC, reminder_time DESC";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':patient_id', $patient_id);
    $stmt->execute();
    
    $reminders = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $reminders[] = [
            'reminder_id' => (int)$row['reminder_id'],
            'reminder_title' => $row['reminder_title'],
            'reminder_time' => $row['reminder_time'],
            'reminder_date' => $row['reminder_date'],
            'reminder_type' => $row['reminder_type'],
            'is_active' => (bool)$row['is_active'],
            'status' => $row['status'],
            'completed_at' => $row['completed_at'],
            'is_recurring' => (int)$row['is_recurring'],
            'created_at' => $row['created_at']
        ];
    }
    
    echo json_encode([
        "success" => true,
        "data" => $reminders
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error: " . $e->getMessage()
    ]);
}
?>
