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
    !empty($data->doctor_id) &&
    !empty($data->patient_id) &&
    !empty($data->advice_text)
) {

    $database = new Database();
    $db = $database->getConnection();

    $doctor_id   = intval($data->doctor_id);
    $patient_id  = intval($data->patient_id);
    $raw_advice  = $data->advice_text; // keep raw for Next Visit parsing
    $advice_text = htmlspecialchars(strip_tags($data->advice_text));
    $prescription = isset($data->prescription) ? htmlspecialchars(strip_tags($data->prescription)) : '';
    $advice_date = date('Y-m-d');
    $advice_time = date('H:i:s');

    $query = "INSERT INTO doctor_advice (doctor_id, patient_id, advice_text, prescription, advice_date, advice_time)
              VALUES (:doctor_id, :patient_id, :advice_text, :prescription, :advice_date, :advice_time)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":doctor_id",    $doctor_id);
    $stmt->bindParam(":patient_id",   $patient_id);
    $stmt->bindParam(":advice_text",  $advice_text);
    $stmt->bindParam(":prescription", $prescription);
    $stmt->bindParam(":advice_date",  $advice_date);
    $stmt->bindParam(":advice_time",  $advice_time);

    try {
        if ($stmt->execute()) {

            $advice_id = $db->lastInsertId();

            // Notification for patient
            createNotification($db, $patient_id, 'patient', 'New Doctor Advice', 'You have received new advice from your doctor.');

            // Parse "Next Visit: <date>" from advice and auto-schedule a visit
            if (preg_match('/Next Visit[:\s]+(.+)/i', $raw_advice, $matches)) {
                $next_visit_str = trim($matches[1]);
                $parsed_date = date_create_from_format('M j, Y', $next_visit_str)
                            ?: date_create_from_format('M d, Y', $next_visit_str)
                            ?: date_create_from_format('Y-m-d', $next_visit_str)
                            ?: date_create_from_format('d/m/Y', $next_visit_str)
                            ?: date_create(str_replace(',', '', $next_visit_str));

                if ($parsed_date) {
                    $visit_date  = date_format($parsed_date, 'Y-m-d');
                    $visit_time  = '09:00:00';
                    $visit_notes = "Scheduled from advice #$advice_id";

                    $visit_query = "INSERT INTO patient_visits (patient_id, doctor_id, visit_date, visit_time, status, notes)
                                    VALUES (:patient_id, :doctor_id, :visit_date, :visit_time, 'pending', :notes)";
                    $visit_stmt = $db->prepare($visit_query);
                    $visit_stmt->bindParam(":patient_id", $patient_id);
                    $visit_stmt->bindParam(":doctor_id",  $doctor_id);
                    $visit_stmt->bindParam(":visit_date", $visit_date);
                    $visit_stmt->bindParam(":visit_time", $visit_time);
                    $visit_stmt->bindParam(":notes",      $visit_notes);
                    $visit_stmt->execute();
                    $response['visit_scheduled'] = $visit_date;
                }
            }

            $response['success']   = true;
            $response['message']   = 'Advice sent successfully!';
            $response['advice_id'] = $advice_id;

        } else {
            $response['success'] = false;
            $response['message'] = 'Failed to send advice.';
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

function createNotification($db, $user_id, $user_type, $title, $message) {
    $query = "INSERT INTO notifications (user_id, user_type, title, message, notification_type)
              VALUES (:user_id, :user_type, :title, :message, 'advice')";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":user_id",    $user_id);
    $stmt->bindParam(":user_type",  $user_type);
    $stmt->bindParam(":title",      $title);
    $stmt->bindParam(":message",    $message);
    return $stmt->execute();
}
?>
