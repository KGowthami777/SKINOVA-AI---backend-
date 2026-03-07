<?php
// CORS Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$response = array();

$database = new Database();
$db = $database->getConnection();

// Get all unresolved emergency alerts
$query = "SELECT 
            ea.*,
            p.full_name as patient_name,
            p.phone,
            p.age,
            p.gender,
            wi.risk_level,
            wi.image_path
          FROM emergency_alerts ea
          JOIN patients p ON ea.patient_id = p.patient_id
          LEFT JOIN skin_images wi ON ea.image_id = wi.image_id
          WHERE ea.is_resolved = 0
          ORDER BY ea.alert_date DESC, ea.alert_time DESC";

$stmt = $db->prepare($query);
$stmt->execute();

$alerts = array();

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $alert = array(
        'alert_id' => $row['alert_id'],
        'patient_id' => $row['patient_id'],
        'patient_name' => $row['patient_name'],
        'phone' => $row['phone'],
        'age' => $row['age'],
        'gender' => $row['gender'],
        'alert_message' => $row['alert_message'],
        'risk_level' => $row['risk_level'],
        'image_path' => $row['image_path'],
        'alert_date' => $row['alert_date'],
        'alert_time' => $row['alert_time'],
        'created_at' => $row['created_at']
    );
    array_push($alerts, $alert);
}

$response['success'] = true;
$response['data'] = $alerts;
$response['count'] = count($alerts);

echo json_encode($response);
?>
