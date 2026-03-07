<?php
include_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Create sample doctor account
$username = 'dr_john';
$full_name = 'Dr. John Smith';
$email = 'drjohn@hospital.com';
$phone = '9876543210';
$password = password_hash('doctor123', PASSWORD_BCRYPT);
$specialization = 'Diabetology';
$license_number = 'MED12345';
$hospital_name = 'City General Hospital';
$experience_years = 10;

$query = 'INSERT INTO doctors (username, full_name, email, phone, password, specialization, license_number, hospital_name, experience_years) 
          VALUES (:username, :full_name, :email, :phone, :password, :specialization, :license_number, :hospital_name, :experience_years)';

$stmt = $db->prepare($query);
$stmt->bindParam(':username', $username);
$stmt->bindParam(':full_name', $full_name);
$stmt->bindParam(':email', $email);
$stmt->bindParam(':phone', $phone);
$stmt->bindParam(':password', $password);
$stmt->bindParam(':specialization', $specialization);
$stmt->bindParam(':license_number', $license_number);
$stmt->bindParam(':hospital_name', $hospital_name);
$stmt->bindParam(':experience_years', $experience_years);

if ($stmt->execute()) {
    echo 'Doctor account created successfully!' . PHP_EOL;
    echo 'Username: dr_john' . PHP_EOL;
    echo 'Password: doctor123' . PHP_EOL;
} else {
    echo 'Failed to create doctor account.' . PHP_EOL;
    print_r($stmt->errorInfo());
}
?>
