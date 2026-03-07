<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

include_once '../config/database.php';

// Get patient_id from query parameter
$patient_id = isset($_GET['patient_id']) ? intval($_GET['patient_id']) : 0;

if ($patient_id <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid patient_id'
    ]);
    exit;
}

// Database connection
$database = new Database();
$db = $database->getConnection();

// Get patient data from database
$query = "SELECT patient_id, full_name, phone, age, gender, email, created_at FROM patients WHERE patient_id = :patient_id";
$stmt = $db->prepare($query);
$stmt->bindParam(":patient_id", $patient_id, PDO::PARAM_INT);

if ($stmt->execute()) {
    $patient = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($patient) {
        echo json_encode([
            'success' => true,
            'message' => 'Profile fetched successfully',
            'user_data' => [
                'patient_id' => (int)$patient['patient_id'],
                'full_name' => $patient['full_name'],
                'phone' => $patient['phone'],
                'age' => (int)$patient['age'],
                'gender' => $patient['gender'],
                'email' => $patient['email'] ?? '',
                'created_at' => $patient['created_at']
            ]
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Patient not found'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Database error'
    ]);
}
?>
