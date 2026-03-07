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
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 30;

    $query = "SELECT * FROM skin_condition_logs
              WHERE patient_id = :patient_id
              ORDER BY log_date DESC, log_time DESC
              LIMIT :limit";

    $stmt = $db->prepare($query);
    $stmt->bindParam(":patient_id", $patient_id);
    $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
    $stmt->execute();

    $sugar_logs = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $log = array(
            'log_id' => $row['log_id'],
            'skin_score' => $row['skin_score'],
            'log_date' => $row['log_date'],
            'log_time' => $row['log_time'],
            'notes' => $row['notes'],
            'created_at' => $row['created_at']
        );
        array_push($sugar_logs, $log);
    }

    $response['success'] = true;
    $response['skin_scores'] = $sugar_logs; // Changed from 'data' to match Android model

} else {
    $response['success'] = false;
    $response['message'] = 'Patient ID is required.';
}

echo json_encode($response);
?>