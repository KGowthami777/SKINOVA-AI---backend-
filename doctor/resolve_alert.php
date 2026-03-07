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
    !empty($data->alert_id) &&
    !empty($data->doctor_id)
) {
    
    $database = new Database();
    $db = $database->getConnection();
    
    $alert_id = intval($data->alert_id);
    $doctor_id = intval($data->doctor_id);
    
    $resolved_at = date('Y-m-d H:i:s');
    
    $query = "UPDATE emergency_alerts 
              SET is_resolved = 1, resolved_by_doctor_id = :doctor_id, resolved_at = :resolved_at 
              WHERE alert_id = :alert_id";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(":alert_id", $alert_id);
    $stmt->bindParam(":doctor_id", $doctor_id);
    $stmt->bindParam(":resolved_at", $resolved_at);
    
    try {
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Alert resolved successfully!';
        } else {
            $response['success'] = false;
            $response['message'] = 'Failed to resolve alert.';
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
