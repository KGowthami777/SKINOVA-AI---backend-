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

if (!empty($data->patient_id)) {
    $database = new Database();
    $db = $database->getConnection();

    $patient_id = intval($data->patient_id);
    $symptom_date = date('Y-m-d');

    // Check if symptoms already logged today
    $checkQuery = "SELECT symptom_id FROM symptoms WHERE patient_id = :patient_id AND symptom_date = :symptom_date";
    $checkStmt = $db->prepare($checkQuery);
    $checkStmt->bindParam(":patient_id", $patient_id);
    $checkStmt->bindParam(":symptom_date", $symptom_date);
    $checkStmt->execute();

    // Get skin symptom values
    $itching              = isset($data->itching)              ? intval($data->itching)              : 0;
    $rash                 = isset($data->rash)                 ? intval($data->rash)                 : 0;
    $pain_discomfort      = isset($data->pain_discomfort)      ? intval($data->pain_discomfort)      : 0;
    $swelling             = isset($data->swelling)             ? intval($data->swelling)             : 0;
    $redness_inflammation = isset($data->redness_inflammation) ? intval($data->redness_inflammation) : 0;
    $blistering           = isset($data->blistering)           ? intval($data->blistering)           : 0;
    $dry_flaky_skin       = isset($data->dry_flaky_skin)       ? intval($data->dry_flaky_skin)       : 0;
    $additional_notes     = isset($data->additional_notes)     ? htmlspecialchars(strip_tags($data->additional_notes)) : '';

    // If symptoms already exist for today, UPDATE instead of INSERT
    if ($checkStmt->rowCount() > 0) {
        // UPDATE existing record
        $updateQuery = "UPDATE symptoms 
                       SET itching              = :itching,
                           rash                 = :rash,
                           pain_discomfort      = :pain_discomfort,
                           swelling             = :swelling,
                           redness_inflammation = :redness_inflammation,
                           blistering           = :blistering,
                           dry_flaky_skin       = :dry_flaky_skin,
                           additional_notes     = :additional_notes
                       WHERE patient_id = :patient_id AND symptom_date = :symptom_date";

        $updateStmt = $db->prepare($updateQuery);
        $updateStmt->bindParam(":itching",              $itching);
        $updateStmt->bindParam(":rash",                 $rash);
        $updateStmt->bindParam(":pain_discomfort",      $pain_discomfort);
        $updateStmt->bindParam(":swelling",             $swelling);
        $updateStmt->bindParam(":redness_inflammation", $redness_inflammation);
        $updateStmt->bindParam(":blistering",           $blistering);
        $updateStmt->bindParam(":dry_flaky_skin",       $dry_flaky_skin);
        $updateStmt->bindParam(":additional_notes",     $additional_notes);
        $updateStmt->bindParam(":patient_id",           $patient_id);
        $updateStmt->bindParam(":symptom_date",         $symptom_date);
        try {
            if ($updateStmt->execute()) {
                $response['success'] = true;
                $response['message'] = 'Symptoms updated successfully!';
                $response['updated'] = true;
            } else {
                $response['success'] = false;
                $response['message'] = 'Failed to update symptoms.';
            }
        } catch (PDOException $e) {
            $response['success'] = false;
            $response['message'] = 'Database error: ' . $e->getMessage();
        }
    } else {
        // INSERT new record
$query = "INSERT INTO symptoms
                    (patient_id, itching, rash, pain_discomfort, swelling,
                     redness_inflammation, blistering, dry_flaky_skin, additional_notes, symptom_date)
                  VALUES
                    (:patient_id, :itching, :rash, :pain_discomfort, :swelling,
                     :redness_inflammation, :blistering, :dry_flaky_skin, :additional_notes, :symptom_date)";

        $stmt = $db->prepare($query);
        $stmt->bindParam(":patient_id",           $patient_id);
        $stmt->bindParam(":itching",              $itching);
        $stmt->bindParam(":rash",                 $rash);
        $stmt->bindParam(":pain_discomfort",      $pain_discomfort);
        $stmt->bindParam(":swelling",             $swelling);
        $stmt->bindParam(":redness_inflammation", $redness_inflammation);
        $stmt->bindParam(":blistering",           $blistering);
        $stmt->bindParam(":dry_flaky_skin",       $dry_flaky_skin);
        $stmt->bindParam(":additional_notes",     $additional_notes);
        $stmt->bindParam(":symptom_date",         $symptom_date);

        try {
            if ($stmt->execute()) {
                $response['success'] = true;
                $response['message'] = 'Symptoms saved successfully!';
                $response['symptom_id'] = $db->lastInsertId();
                $response['updated'] = false;
            } else {
                $response['success'] = false;
                $response['message'] = 'Failed to save symptoms.';
            }
        } catch (PDOException $e) {
            $response['success'] = false;
            $response['message'] = 'Database error: ' . $e->getMessage();
        }
    }
} else {
    $response['success'] = false;
    $response['message'] = 'Patient ID is required.';
}

echo json_encode($response);
?>
