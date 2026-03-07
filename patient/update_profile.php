<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/Database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

$patient_id = isset($data->patient_id) ? $data->patient_id : null;
$full_name = isset($data->full_name) ? $data->full_name : null;
$age = isset($data->age) ? $data->age : null;
$gender = isset($data->gender) ? $data->gender : null;
$phone = isset($data->phone) ? $data->phone : null;
$password = isset($data->password) ? $data->password : null;

if (!$patient_id || !$full_name || !$age || !$gender || !$phone) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Missing required fields: patient_id, full_name, age, gender, phone"
    ]);
    exit();
}

try {
    // Update patient profile
    if (!empty($password)) {
        // Update with password
        $query = "UPDATE patients 
                  SET full_name = :full_name,
                      age = :age,
                      gender = :gender,
                      phone = :phone,
                      password = :password
                  WHERE patient_id = :patient_id";
        
        $stmt = $db->prepare($query);
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt->bindParam(':password', $hashed_password);
    } else {
        // Update without password
        $query = "UPDATE patients 
                  SET full_name = :full_name,
                      age = :age,
                      gender = :gender,
                      phone = :phone
                  WHERE patient_id = :patient_id";
        
        $stmt = $db->prepare($query);
    }
    
    $stmt->bindParam(':full_name', $full_name);
    $stmt->bindParam(':age', $age);
    $stmt->bindParam(':gender', $gender);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':patient_id', $patient_id);
    
    if ($stmt->execute()) {
        // Get updated patient data
        $query = "SELECT patient_id, full_name, phone, age, gender, email 
                  FROM patients 
                  WHERE patient_id = :patient_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':patient_id', $patient_id);
        $stmt->execute();
        $patient = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo json_encode([
            "success" => true,
            "message" => "Profile updated successfully",
            "user_data" => [
                "patient_id" => (int)$patient['patient_id'],
                "full_name" => $patient['full_name'],
                "phone" => $patient['phone'],
                "age" => (int)$patient['age'],
                "gender" => $patient['gender'],
                "email" => $patient['email']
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
