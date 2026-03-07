<?php
// CORS Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$response = array();

if (!empty($_GET['patient_id'])) {
    $database = new Database();
    $db = $database->getConnection();

    $patient_id = intval($_GET['patient_id']);
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 30;

$query = "SELECT symptom_id, patient_id, itching, rash, pain_discomfort,
                     swelling, redness_inflammation, blistering, dry_flaky_skin,
                     additional_notes, symptom_date, created_at
              FROM symptoms
              WHERE patient_id = :patient_id
              ORDER BY symptom_date DESC, created_at DESC
              LIMIT :limit";

    $stmt = $db->prepare($query);
    $stmt->bindParam(":patient_id", $patient_id);
    $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
    $stmt->execute();

    $symptoms_list = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $symptom = array(
            'symptom_id'           => intval($row['symptom_id']),
            'patient_id'           => intval($row['patient_id']),
            'itching'              => intval($row['itching']),
            'rash'                 => intval($row['rash']),
            'pain_discomfort'      => intval($row['pain_discomfort']),
            'swelling'             => intval($row['swelling']),
            'redness_inflammation' => intval($row['redness_inflammation']),
            'blistering'           => intval($row['blistering']),
            'dry_flaky_skin'       => intval($row['dry_flaky_skin']),
            'additional_notes'     => $row['additional_notes'],
            'symptom_date'         => $row['symptom_date'],
            'created_at'           => $row['created_at']
        );
        array_push($symptoms_list, $symptom);
    }

    $response['success'] = true;
    $response['symptoms'] = $symptoms_list;
    $response['count'] = count($symptoms_list);
} else {
    $response['success'] = false;
    $response['message'] = 'Patient ID is required.';
}

echo json_encode($response);
?>
