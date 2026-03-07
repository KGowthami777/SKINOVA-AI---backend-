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
    
    if (!isset($data['doctor_id'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Doctor ID is required'
        ]);
        exit;
    }
    
    $doctorId = $data['doctor_id'];
    
    // Get all scheduled visits for this doctor
    $query = "SELECT 
                v.visit_id,
                v.patient_id,
                v.visit_date,
                v.visit_time,
                v.status,
                v.notes,
                v.created_at,
                v.updated_at,
                p.full_name as patient_name,
                p.phone as patient_phone
              FROM patient_visits v
              INNER JOIN patients p ON v.patient_id = p.patient_id
              WHERE v.doctor_id = :doctor_id
              ORDER BY v.visit_date DESC, v.visit_time DESC";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute(['doctor_id' => $doctorId]);
    
    $visits = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'visits' => $visits,
        'count' => count($visits)
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
