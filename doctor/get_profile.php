<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

include_once '../config/database.php';

// Get doctor_id from query parameter
$doctor_id = isset($_GET['doctor_id']) ? intval($_GET['doctor_id']) : 0;

if ($doctor_id <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid doctor_id'
    ]);
    exit;
}

// Database connection
$database = new Database();
$db = $database->getConnection();

// Get doctor data from database
$query = "SELECT doctor_id, full_name, email, phone, specialization, hospital_name, created_at FROM doctors WHERE doctor_id = :doctor_id";
$stmt = $db->prepare($query);
$stmt->bindParam(":doctor_id", $doctor_id, PDO::PARAM_INT);

if ($stmt->execute()) {
    $doctor = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($doctor) {
        echo json_encode([
            'success' => true,
            'message' => 'Profile fetched successfully',
            'user_data' => [
                'doctor_id' => (int)$doctor['doctor_id'],
                'full_name' => $doctor['full_name'],
                'email' => $doctor['email'],
                'phone' => $doctor['phone'],
                'specialization' => $doctor['specialization'],
                'hospital_name' => $doctor['hospital_name'],
                'created_at' => $doctor['created_at']
            ]
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Doctor not found'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Database error'
    ]);
}
?>
