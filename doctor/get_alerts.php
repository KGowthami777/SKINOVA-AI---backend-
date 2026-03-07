<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/Database.php';

$database = new Database();
$db = $database->getConnection();

$doctor_id = isset($_GET['doctor_id']) ? $_GET['doctor_id'] : null;

if (!$doctor_id) {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "Doctor ID is required."));
    exit();
}

try {
    $query = "SELECT 
                a.*,
                p.full_name as patient_name,
                p.patient_id
              FROM patient_alerts a
              INNER JOIN patients p ON a.patient_id = p.patient_id
              WHERE a.doctor_id = :doctor_id
              ORDER BY a.created_at DESC, a.priority DESC
              LIMIT 100";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':doctor_id', $doctor_id);
    $stmt->execute();
    
    $alerts = array();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $alerts[] = array(
            "alert_id" => $row['alert_id'],
            "patient_id" => $row['patient_id'],
            "patient_name" => $row['patient_name'],
            "alert_type" => $row['alert_type'],
            "alert_message" => $row['alert_message'],
            "priority" => $row['priority'],
            "is_read" => (int)$row['is_read'],
            "created_at" => $row['created_at'],
            "alert_date" => date('Y-m-d', strtotime($row['created_at']))
        );
    }
    
    echo json_encode(array(
        "success" => true,
        "alerts" => $alerts,
        "count" => count($alerts)
    ));
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(array("success" => false, "message" => "Database error: " . $e->getMessage()));
}
?>
