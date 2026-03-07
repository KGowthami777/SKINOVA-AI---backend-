<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/Database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

$doctor_id = isset($data->doctor_id) ? $data->doctor_id : null;
$full_name = isset($data->full_name) ? $data->full_name : null;
$email = isset($data->email) ? $data->email : null;
$phone = isset($data->phone) ? $data->phone : null;
$specialization = isset($data->specialization) ? $data->specialization : null;
$hospital_name = isset($data->hospital_name) ? $data->hospital_name : null;
$password = isset($data->password) ? $data->password : null;

if (!$doctor_id || !$full_name || !$email || !$phone || !$specialization || !$hospital_name) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Missing required fields: doctor_id, full_name, email, phone, specialization, hospital_name"
    ]);
    exit();
}

try {
    // Update doctor profile
    if (!empty($password)) {
        // Update with password
        $query = "UPDATE doctors 
                  SET full_name = :full_name,
                      email = :email,
                      phone = :phone,
                      specialization = :specialization,
                      hospital_name = :hospital_name,
                      password = :password
                  WHERE doctor_id = :doctor_id";
        
        $stmt = $db->prepare($query);
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt->bindParam(':password', $hashed_password);
    } else {
        // Update without password
        $query = "UPDATE doctors 
                  SET full_name = :full_name,
                      email = :email,
                      phone = :phone,
                      specialization = :specialization,
                      hospital_name = :hospital_name
                  WHERE doctor_id = :doctor_id";
        
        $stmt = $db->prepare($query);
    }
    
    $stmt->bindParam(':full_name', $full_name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':specialization', $specialization);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->bindParam(':doctor_id', $doctor_id);
    
    if ($stmt->execute()) {
        // Get updated doctor data
        $query = "SELECT doctor_id, full_name, email, phone, specialization, hospital_name 
                  FROM doctors 
                  WHERE doctor_id = :doctor_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':doctor_id', $doctor_id);
        $stmt->execute();
        $doctor = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo json_encode([
            "success" => true,
            "message" => "Profile updated successfully",
            "user_data" => [
                "doctor_id" => (int)$doctor['doctor_id'],
                "full_name" => $doctor['full_name'],
                "email" => $doctor['email'],
                "phone" => $doctor['phone'],
                "specialization" => $doctor['specialization'],
                "hospital_name" => $doctor['hospital_name']
            ]
        ]);
    } else {
        throw new Exception("Failed to update profile");
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error: " . $e->getMessage()
    ]);
}
?>
