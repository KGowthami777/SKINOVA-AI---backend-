<?php
// CORS Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$response = array();

// Get doctor_id from query parameter
if (empty($_GET['doctor_id'])) {
    $response['success'] = false;
    $response['message'] = 'Doctor ID is required';
    echo json_encode($response);
    exit();
}

$doctor_id = intval($_GET['doctor_id']);

$database = new Database();
$db = $database->getConnection();

// Get all patients assigned to this doctor with their latest data
$query = "SELECT
            p.patient_id,
            p.full_name,
            p.age,
            p.gender,
            p.phone,
            p.email,
            (SELECT skin_score FROM skin_condition_logs WHERE patient_id = p.patient_id ORDER BY log_date DESC, log_time DESC LIMIT 1) as last_sugar,
            (SELECT risk_level FROM skin_images WHERE patient_id = p.patient_id ORDER BY upload_date DESC, upload_time DESC LIMIT 1) as risk_level,
            (SELECT upload_date FROM skin_images WHERE patient_id = p.patient_id ORDER BY upload_date DESC, upload_time DESC LIMIT 1) as last_upload_date,
            (SELECT COUNT(*) FROM emergency_alerts WHERE patient_id = p.patient_id AND is_resolved = 0) as pending_alerts
          FROM patients p
          WHERE p.doctor_id = :doctor_id
          ORDER BY p.full_name ASC";

$stmt = $db->prepare($query);
$stmt->bindParam(":doctor_id", $doctor_id, PDO::PARAM_INT);
$stmt->execute();

$patients = array();

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

    // Get symptoms for this patient
    $symptom_query = "SELECT itching, rash, pain_discomfort, swelling, redness_inflammation, blistering, dry_flaky_skin
                      FROM symptoms
                      WHERE patient_id = :patient_id
                      ORDER BY symptom_date DESC LIMIT 1";
    $symptom_stmt = $db->prepare($symptom_query);
    $symptom_stmt->bindParam(":patient_id", $row['patient_id']);
    $symptom_stmt->execute();
    $symptom_data = $symptom_stmt->fetch(PDO::FETCH_ASSOC);

    $symptoms = array();
    if ($symptom_data) {
        if ($symptom_data['itching'])              $symptoms[] = 'Itching';
        if ($symptom_data['rash'])                 $symptoms[] = 'Rash';
        if ($symptom_data['pain_discomfort'])      $symptoms[] = 'Pain/Discomfort';
        if ($symptom_data['swelling'])             $symptoms[] = 'Swelling';
        if ($symptom_data['redness_inflammation']) $symptoms[] = 'Redness/Inflammation';
        if ($symptom_data['blistering'])           $symptoms[] = 'Blistering';
        if ($symptom_data['dry_flaky_skin'])       $symptoms[] = 'Dry/Flaky Skin';
    }

    $patient = array(
        'patient_id'       => $row['patient_id'],
        'full_name'        => $row['full_name'],
        'age'              => $row['age'],
        'gender'           => $row['gender'],
        'phone'            => $row['phone'],
        'email'            => $row['email'],
        'last_sugar'       => $row['last_sugar'] ? intval($row['last_sugar']) : null,
        'risk_level'       => $row['risk_level'] ? $row['risk_level'] : 'Not Assessed',
        'last_upload_date' => $row['last_upload_date'],
        'symptoms'         => $symptoms,
        'pending_alerts'   => intval($row['pending_alerts'])
    );
    array_push($patients, $patient);
}

$response['success'] = true;
$response['data'] = $patients;
$response['message'] = 'Found ' . count($patients) . ' patient(s) for doctor ID ' . $doctor_id;
echo json_encode($response);
?>
