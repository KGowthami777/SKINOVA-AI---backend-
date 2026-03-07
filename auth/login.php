<?php
// CORS Headers
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Max-Age: 3600');
header('Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With');

include_once '../config/database.php';

// Get posted data
$data = json_decode(file_get_contents('php://input'));

// Initialize response
$response = array();

if (
    !empty($data->identifier) &&
    !empty($data->password) &&
    !empty($data->user_type)
) {
    $database = new Database();
    $db = $database->getConnection();

    $identifier = htmlspecialchars(strip_tags($data->identifier));
    $password = htmlspecialchars(strip_tags($data->password));
    $user_type = htmlspecialchars(strip_tags($data->user_type)); // 'patient' or 'doctor'

    if ($user_type == 'patient') {
        $table = 'patients';
        $id_field = 'patient_id';
        // For patients: search by phone number only
        $query = 'SELECT * FROM ' . $table . ' WHERE phone = :identifier LIMIT 1';
    } else if ($user_type == 'doctor') {
        $table = 'doctors';
        $id_field = 'doctor_id';
        // For doctors: search by username (assuming username field exists)
        $query = 'SELECT * FROM ' . $table . ' WHERE username = :identifier LIMIT 1';
    } else {
        $response['success'] = false;
        $response['message'] = 'Invalid user type specified.';
        echo json_encode($response);
        exit();
    }

    $stmt = $db->prepare($query);
    $stmt->bindParam(':identifier', $identifier);
    $stmt->execute();

    $num = $stmt->rowCount();

    if ($num > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify password
        if (password_verify($password, $row['password'])) {
            $response['success'] = true;
            $response['message'] = 'Login successful!';
            $response['user_id'] = $row[$id_field];
            $response['user_type'] = $user_type;
            $response['user_data'] = array(
                $id_field => $row[$id_field],
                'full_name' => $row['full_name'],
                'email' => $row['email'],
                'phone' => $row['phone']
            );

            // Add role-specific data
            if ($user_type == 'patient') {
                $response['user_data']['patient_id'] = $row['patient_id'];
                $response['user_data']['age'] = $row['age'];
                $response['user_data']['gender'] = $row['gender'];
            } else {
                $response['user_data']['doctor_id'] = $row['doctor_id'];
                $response['user_data']['specialization'] = $row['specialization'];
                $response['user_data']['hospital_name'] = $row['hospital_name'];
                if (isset($row['username'])) {
                    $response['user_data']['username'] = $row['username'];
                }
            }
        } else {
            $response['success'] = false;
            $response['message'] = 'Incorrect password.';
        }
    } else {
        $response['success'] = false;
        if ($user_type == 'patient') {
            $response['message'] = 'Phone number not found.';
        } else {
            $response['message'] = 'Username not found.';
        }
    }
} else {
    $response['success'] = false;
    $response['message'] = 'Please fill all fields.';
}

echo json_encode($response);
?>
