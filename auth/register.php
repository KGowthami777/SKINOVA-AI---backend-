<?php
// CORS Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

// Get posted data
$data = json_decode(file_get_contents("php://input"));

// Initialize response
$response = array();

// Determine if registering patient or doctor based on fields
$is_patient = isset($data->age) && isset($data->gender);
$is_doctor = isset($data->specialization) && isset($data->hospital_name);

if ($is_patient) {
    // Patient Registration
    if (!empty($data->full_name) && !empty($data->phone) && !empty($data->password)) {
        $database = new Database();
        $db = $database->getConnection();

        $full_name = htmlspecialchars(strip_tags($data->full_name));
        $phone = htmlspecialchars(strip_tags($data->phone));
        $password = htmlspecialchars(strip_tags($data->password));
        $age = intval($data->age);
        $gender = htmlspecialchars(strip_tags($data->gender));
        $email = isset($data->email) && !empty($data->email) ? htmlspecialchars(strip_tags($data->email)) : $phone . "@temp.com";
        
        // Dynamically assign to the first available doctor in the system
        $doctor_query = "SELECT doctor_id FROM doctors ORDER BY doctor_id ASC LIMIT 1";
        $doctor_stmt = $db->prepare($doctor_query);
        $doctor_stmt->execute();
        $doctor_row = $doctor_stmt->fetch(PDO::FETCH_ASSOC);
        $doctor_id = $doctor_row ? $doctor_row['doctor_id'] : null;
        
        // Hash password
        $password_hash = password_hash($password, PASSWORD_BCRYPT);
        
        $query = "INSERT INTO patients (doctor_id, full_name, email, phone, password, age, gender)
                  VALUES (:doctor_id, :full_name, :email, :phone, :password, :age, :gender)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(":doctor_id", $doctor_id);
        $stmt->bindParam(":full_name", $full_name);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":phone", $phone);
        $stmt->bindParam(":password", $password_hash);
        $stmt->bindParam(":age", $age);
        $stmt->bindParam(":gender", $gender);

        try {
            if ($stmt->execute()) {
                $user_id = $db->lastInsertId();
                $response['success'] = true;
                $response['message'] = 'Patient registration successful!';
                $response['user_id'] = $user_id;
                $response['user_type'] = 'patient';
                $response['user_data'] = array(
                    'patient_id' => $user_id,
                    'full_name' => $full_name,
                    'phone' => $phone,
                    'age' => $age,
                    'gender' => $gender
                );
            } else {
                $response['success'] = false;
                $response['message'] = 'Registration failed.';
            }
        } catch (PDOException $e) {
            $response['success'] = false;
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $response['message'] = 'Phone number already registered.';
            } else {
                $response['message'] = 'Database error: ' . $e->getMessage();
            }
        }
    } else {
        $response['success'] = false;
        $response['message'] = 'Please fill all required fields.';
    }
} elseif ($is_doctor) {
    // Doctor Registration
    if (!empty($data->full_name) && !empty($data->email) && !empty($data->phone) && !empty($data->password)) {
        $database = new Database();
        $db = $database->getConnection();

        $full_name = htmlspecialchars(strip_tags($data->full_name));
        $email = htmlspecialchars(strip_tags($data->email));
        $phone = htmlspecialchars(strip_tags($data->phone));
        $password = htmlspecialchars(strip_tags($data->password));
        $specialization = htmlspecialchars(strip_tags($data->specialization));
        $hospital_name = htmlspecialchars(strip_tags($data->hospital_name));
        
        // Hash password
        $password_hash = password_hash($password, PASSWORD_BCRYPT);
        
        $query = "INSERT INTO doctors (full_name, email, phone, password, specialization, hospital_name)
                  VALUES (:full_name, :email, :phone, :password, :specialization, :hospital_name)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(":full_name", $full_name);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":phone", $phone);
        $stmt->bindParam(":password", $password_hash);
        $stmt->bindParam(":specialization", $specialization);
        $stmt->bindParam(":hospital_name", $hospital_name);

        try {
            if ($stmt->execute()) {
                $user_id = $db->lastInsertId();
                $response['success'] = true;
                $response['message'] = 'Doctor registration successful!';
                $response['user_id'] = $user_id;
                $response['user_type'] = 'doctor';
                $response['user_data'] = array(
                    'doctor_id' => $user_id,
                    'full_name' => $full_name,
                    'email' => $email,
                    'phone' => $phone,
                    'specialization' => $specialization,
                    'hospital_name' => $hospital_name
                );
            } else {
                $response['success'] = false;
                $response['message'] = 'Registration failed.';
            }
        } catch (PDOException $e) {
            $response['success'] = false;
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $response['message'] = 'Email or phone already registered.';
            } else {
                $response['message'] = 'Database error: ' . $e->getMessage();
            }
        }
    } else {
        $response['success'] = false;
        $response['message'] = 'Please fill all required fields.';
    }
} else {
    $response['success'] = false;
    $response['message'] = 'Invalid registration data.';
}

echo json_encode($response);
?>

