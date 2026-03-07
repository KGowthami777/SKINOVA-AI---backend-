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
    
    // Get patient basic info
    $query = "SELECT * FROM patients WHERE patient_id = :patient_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":patient_id", $patient_id);
    $stmt->execute();
    $patient_info = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$patient_info) {
        $response['success'] = false;
        $response['message'] = 'Patient not found.';
        echo json_encode($response);
        exit();
    }
    
    // Get latest sugar levels
    $sugar_query = "SELECT * FROM skin_condition_logs 
                    WHERE patient_id = :patient_id 
                    ORDER BY log_date DESC, log_time DESC 
                    LIMIT 10";
    $sugar_stmt = $db->prepare($sugar_query);
    $sugar_stmt->bindParam(":patient_id", $patient_id);
    $sugar_stmt->execute();
    $skin_condition_logs = $sugar_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get latest wound images
    $wound_query = "SELECT * FROM skin_images 
                    WHERE patient_id = :patient_id 
                    ORDER BY upload_date DESC, upload_time DESC 
                    LIMIT 5";
    $wound_stmt = $db->prepare($wound_query);
    $wound_stmt->bindParam(":patient_id", $patient_id);
    $wound_stmt->execute();
    $skin_images = $wound_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get latest symptoms
    $symptom_query = "SELECT * FROM symptoms 
                      WHERE patient_id = :patient_id 
                      ORDER BY symptom_date DESC 
                      LIMIT 5";
    $symptom_stmt = $db->prepare($symptom_query);
    $symptom_stmt->bindParam(":patient_id", $patient_id);
    $symptom_stmt->execute();
    $symptoms = $symptom_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get emergency alerts
    $alert_query = "SELECT * FROM emergency_alerts 
                    WHERE patient_id = :patient_id 
                    ORDER BY alert_date DESC, alert_time DESC";
    $alert_stmt = $db->prepare($alert_query);
    $alert_stmt->bindParam(":patient_id", $patient_id);
    $alert_stmt->execute();
    $alerts = $alert_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $response['success'] = true;
    $response['patient_info'] = array(
        'patient_id' => $patient_info['patient_id'],
        'full_name' => $patient_info['full_name'],
        'email' => $patient_info['email'],
        'phone' => $patient_info['phone'],
        'age' => $patient_info['age'],
        'gender' => $patient_info['gender'],
        'address' => $patient_info['address']
    );
    $response['skin_scores'] = $skin_condition_logs;
    $response['skin_images'] = $skin_images;
    $response['symptoms'] = $symptoms;
    $response['alerts'] = $alerts;
    
} else {
    $response['success'] = false;
    $response['message'] = 'Patient ID is required.';
}

echo json_encode($response);
?>
