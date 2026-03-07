<?php
// CORS Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$response = array();

if (!empty($_GET['user_id']) && !empty($_GET['user_type'])) {
    
    $database = new Database();
    $db = $database->getConnection();
    
    $user_id = intval($_GET['user_id']);
    $user_type = htmlspecialchars(strip_tags($_GET['user_type']));
    
    $query = "SELECT * FROM notifications 
              WHERE user_id = :user_id AND user_type = :user_type 
              ORDER BY created_at DESC";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(":user_id", $user_id);
    $stmt->bindParam(":user_type", $user_type);
    $stmt->execute();
    
    $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $response['success'] = true;
    $response['data'] = $notifications;
    
} else {
    $response['success'] = false;
    $response['message'] = 'User ID and user type are required.';
}

echo json_encode($response);
?>
