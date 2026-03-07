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

    $query = "SELECT image_id, patient_id, image_path, risk_level, ai_confidence, 
                     upload_date, upload_time, is_emergency, created_at
              FROM skin_images
              WHERE patient_id = :patient_id
              ORDER BY upload_date DESC, upload_time DESC
              LIMIT :limit";

    $stmt = $db->prepare($query);
    $stmt->bindParam(":patient_id", $patient_id);
    $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
    $stmt->execute();

    $images_list = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $image = array(
            'image_id' => intval($row['image_id']),
            'patient_id' => intval($row['patient_id']),
            'image_path' => $row['image_path'],
            'risk_level' => $row['risk_level'],
            'ai_confidence' => floatval($row['ai_confidence']),
            'upload_date' => $row['upload_date'],
            'upload_time' => $row['upload_time'],
            'is_emergency' => intval($row['is_emergency']),
            'created_at' => $row['created_at']
        );
        array_push($images_list, $image);
    }

    $response['success'] = true;
    $response['images'] = $images_list;
    $response['count'] = count($images_list);
} else {
    $response['success'] = false;
    $response['message'] = 'Patient ID is required.';
}

echo json_encode($response);
?>
