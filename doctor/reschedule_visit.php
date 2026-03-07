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
    
    if (!isset($data['visit_id']) || !isset($data['visit_date']) || !isset($data['visit_time'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Visit ID, date, and time are required'
        ]);
        exit;
    }
    
    $visitId = $data['visit_id'];
    $visitDate = $data['visit_date'];
    $visitTime = $data['visit_time'];
    $notes = isset($data['notes']) ? $data['notes'] : null;
    
    // Update visit date and time, and set status to rescheduled
    $query = "UPDATE patient_visits 
              SET visit_date = :visit_date, 
                  visit_time = :visit_time, 
                  status = 'rescheduled'";
    
    if ($notes !== null) {
        $query .= ", notes = :notes";
    }
    
    $query .= " WHERE visit_id = :visit_id";
    
    $stmt = $pdo->prepare($query);
    $params = [
        'visit_date' => $visitDate,
        'visit_time' => $visitTime,
        'visit_id' => $visitId
    ];
    
    if ($notes !== null) {
        $params['notes'] = $notes;
    }
    
    $stmt->execute($params);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Visit rescheduled successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Visit not found or no changes made'
        ]);
    }
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
