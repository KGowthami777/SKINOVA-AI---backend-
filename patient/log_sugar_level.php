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

if (!empty($data->patient_id) && !empty($data->skin_score)) {
    $database = new Database();
    $db = $database->getConnection();

    $patient_id = intval($data->patient_id);
    $skin_score = intval($data->skin_score);
    $notes = isset($data->notes) ? htmlspecialchars(strip_tags($data->notes)) : '';
    $log_date = date('Y-m-d');
    $log_time = date('H:i:s');

    // Check if sugar level already logged today
    $checkQuery = "SELECT log_id FROM skin_condition_logs WHERE patient_id = :patient_id AND log_date = :log_date";
    $checkStmt = $db->prepare($checkQuery);
    $checkStmt->bindParam(":patient_id", $patient_id);
    $checkStmt->bindParam(":log_date", $log_date);
    $checkStmt->execute();

    // If sugar level already exists for today, UPDATE instead of INSERT
    if ($checkStmt->rowCount() > 0) {
        // UPDATE existing record
        $updateQuery = "UPDATE skin_condition_logs 
                       SET skin_score = :skin_score,
                           log_time = :log_time,
                           notes = :notes
                       WHERE patient_id = :patient_id AND log_date = :log_date";
        
        $updateStmt = $db->prepare($updateQuery);
        $updateStmt->bindParam(":skin_score", $skin_score);
        $updateStmt->bindParam(":log_time", $log_time);
        $updateStmt->bindParam(":notes", $notes);
        $updateStmt->bindParam(":patient_id", $patient_id);
        $updateStmt->bindParam(":log_date", $log_date);

        try {
            if ($updateStmt->execute()) {
                $response['success'] = true;
                $response['message'] = 'Skin score updated successfully!';
                $response['updated'] = true;
            } else {
                $response['success'] = false;
                $response['message'] = 'Failed to update skin score.';
            }
        } catch (PDOException $e) {
            $response['success'] = false;
            $response['message'] = 'Database error: ' . $e->getMessage();
        }
    } else {
        // INSERT new record
        $query = "INSERT INTO skin_condition_logs (patient_id, skin_score, log_date, log_time, notes)
                  VALUES (:patient_id, :skin_score, :log_date, :log_time, :notes)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(":patient_id", $patient_id);
        $stmt->bindParam(":skin_score", $skin_score);
        $stmt->bindParam(":log_date", $log_date);
        $stmt->bindParam(":log_time", $log_time);
        $stmt->bindParam(":notes", $notes);

        try {
            if ($stmt->execute()) {
                $response['success'] = true;
                $response['message'] = 'Skin score logged successfully!';
                $response['log_id'] = $db->lastInsertId();
                $response['updated'] = false;
            } else {
                $response['success'] = false;
                $response['message'] = 'Failed to log skin score.';
            }
        } catch (PDOException $e) {
            $response['success'] = false;
            $response['message'] = 'Database error: ' . $e->getMessage();
        }
    }
} else {
    $response['success'] = false;
    $response['message'] = 'Missing required fields (patient_id, skin_score).';
}

echo json_encode($response);
?>