<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/Database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

$patient_id = isset($data->patient_id) ? $data->patient_id : null;
$alert_type = isset($data->alert_type) ? $data->alert_type : null;
$alert_message = isset($data->alert_message) ? $data->alert_message : null;
$priority = isset($data->priority) ? $data->priority : 'medium';

if (!$patient_id || !$alert_type || !$alert_message) {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "Missing required fields."));
    exit();
}

try {
    // Get doctor_id for this patient
    $doctorQuery = "SELECT doctor_id FROM patients WHERE patient_id = :patient_id";
    $doctorStmt = $db->prepare($doctorQuery);
    $doctorStmt->bindParam(':patient_id', $patient_id);
    $doctorStmt->execute();
    $doctorRow = $doctorStmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$doctorRow || !$doctorRow['doctor_id']) {
        echo json_encode(array("success" => false, "message" => "No doctor assigned to this patient."));
        exit();
    }
    
    $doctor_id = $doctorRow['doctor_id'];
    
    $query = "INSERT INTO patient_alerts 
              (patient_id, doctor_id, alert_type, alert_message, priority) 
              VALUES (:patient_id, :doctor_id, :alert_type, :alert_message, :priority)";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':patient_id', $patient_id);
    $stmt->bindParam(':doctor_id', $doctor_id);
    $stmt->bindParam(':alert_type', $alert_type);
    $stmt->bindParam(':alert_message', $alert_message);
    $stmt->bindParam(':priority', $priority);
    
    if ($stmt->execute()) {
        echo json_encode(array(
            "success" => true,
            "message" => "Alert created successfully.",
            "alert_id" => $db->lastInsertId()
        ));
    } else {
        http_response_code(500);
        echo json_encode(array("success" => false, "message" => "Failed to create alert."));
    }
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(array("success" => false, "message" => "Database error: " . $e->getMessage()));
}
?>
