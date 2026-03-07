<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

$database = new Database();
$pdo = $database->getConnection();

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['patient_id']) || !isset($data['doctor_id']) || 
        !isset($data['visit_date']) || !isset($data['visit_time'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Patient ID, Doctor ID, visit date, and time are required'
        ]);
        exit;
    }
    
    $patientId = $data['patient_id'];
    $doctorId = $data['doctor_id'];
    $visitDate = $data['visit_date'];
    $visitTime = $data['visit_time'];
    $notes = isset($data['notes']) ? $data['notes'] : null;
    
    // Create new visit
    $query = "INSERT INTO patient_visits (patient_id, doctor_id, visit_date, visit_time, notes)
              VALUES (:patient_id, :doctor_id, :visit_date, :visit_time, :notes)";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        'patient_id' => $patientId,
        'doctor_id' => $doctorId,
        'visit_date' => $visitDate,
        'visit_time' => $visitTime,
        'notes' => $notes
    ]);
    
    $visitId = $pdo->lastInsertId();
    
    echo json_encode([
        'success' => true,
        'message' => 'Visit scheduled successfully',
        'visit_id' => $visitId
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
