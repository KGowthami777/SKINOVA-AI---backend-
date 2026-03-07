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
    
    if (!isset($data['visit_id']) || !isset($data['status'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Visit ID and status are required'
        ]);
        exit;
    }
    
    $visitId = $data['visit_id'];
    $status = $data['status'];
    $notes = isset($data['notes']) ? $data['notes'] : null;
    
    // Validate status
    $validStatuses = ['pending', 'completed', 'canceled', 'rescheduled'];
    if (!in_array($status, $validStatuses)) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid status. Must be: pending, completed, canceled, or rescheduled'
        ]);
        exit;
    }
    
    // Update visit status
    $query = "UPDATE patient_visits 
              SET status = :status";
    
    if ($notes !== null) {
        $query .= ", notes = :notes";
    }
    
    $query .= " WHERE visit_id = :visit_id";
    
    $stmt = $pdo->prepare($query);
    $params = [
        'status' => $status,
        'visit_id' => $visitId
    ];
    
    if ($notes !== null) {
        $params['notes'] = $notes;
    }
    
    $stmt->execute($params);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Visit status updated successfully'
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
