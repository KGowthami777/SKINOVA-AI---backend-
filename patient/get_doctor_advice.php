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

    $query = "SELECT da.*, d.full_name as doctor_name, d.specialization
              FROM doctor_advice da
              JOIN doctors d ON da.doctor_id = d.doctor_id
              WHERE da.patient_id = :patient_id
              ORDER BY da.advice_date DESC, da.advice_time DESC";

    $stmt = $db->prepare($query);
    $stmt->bindParam(":patient_id", $patient_id);
    $stmt->execute();

    $advice_list = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $advice = array(
            'advice_id' => $row['advice_id'],
            'doctor_name' => $row['doctor_name'],
            'specialization' => $row['specialization'],
            'advice_text' => $row['advice_text'],
            'prescription' => $row['prescription'],
            'advice_date' => $row['advice_date'],
            'advice_time' => $row['advice_time'],
            'next_visit_date' => $row['next_visit_date'],
            'status' => $row['status'],
            'is_read' => $row['is_read'],
            'created_at' => $row['created_at']
        );
        array_push($advice_list, $advice);
    }

    $response['success'] = true;
    $response['data'] = $advice_list;

} else {
    $response['success'] = false;
    $response['message'] = 'Patient ID is required.';
}

echo json_encode($response);
?>
