<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Only POST method is allowed']);
    exit();
}

try {
    $database = new Database();
    $db = $database->getConnection();

    // Get form data
    $patient_id = isset($_POST['patient_id']) ? intval($_POST['patient_id']) : 0;
    $risk_level = isset($_POST['risk_level']) ? trim($_POST['risk_level']) : '';
    $ai_confidence = isset($_POST['ai_confidence']) ? floatval($_POST['ai_confidence']) : 0.0;
    $is_emergency = isset($_POST['is_emergency']) ? filter_var($_POST['is_emergency'], FILTER_VALIDATE_BOOLEAN) : false;
    
    // Validate required fields
    if ($patient_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Patient ID is required']);
        exit();
    }

    if (empty($risk_level)) {
        echo json_encode(['success' => false, 'message' => 'Risk level is required']);
        exit();
    }

    // Check if image file is uploaded
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $error_message = 'No image uploaded';
        if (isset($_FILES['image']['error'])) {
            switch ($_FILES['image']['error']) {
                case UPLOAD_ERR_INI_SIZE:
                case UPLOAD_ERR_FORM_SIZE:
                    $error_message = 'File size exceeds limit';
                    break;
                case UPLOAD_ERR_PARTIAL:
                    $error_message = 'File upload incomplete';
                    break;
                case UPLOAD_ERR_NO_FILE:
                    $error_message = 'No file uploaded';
                    break;
                default:
                    $error_message = 'File upload error';
            }
        }
        echo json_encode(['success' => false, 'message' => $error_message]);
        exit();
    }

    $image = $_FILES['image'];

    // Validate file type - Accept ALL image formats
    $file_type = mime_content_type($image['tmp_name']);

    // Check if it's any image type (user-friendly - no format restrictions)
    if (strpos($file_type, 'image/') !== 0) {
        echo json_encode(['success' => false, 'message' => 'Please upload a valid image file']);
        exit();
    }

    // Validate file size (max 5MB)
    $max_size = 5 * 1024 * 1024; // 5MB
    if ($image['size'] > $max_size) {
        echo json_encode(['success' => false, 'message' => 'File size exceeds 5MB limit']);
        exit();
    }
    
    // Get the next image number for this patient
    $query = "SELECT COUNT(*) as image_count FROM skin_images WHERE patient_id = :patient_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':patient_id', $patient_id);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $image_number = $result['image_count'] + 1;

    // Create filename: patientID_imageNumber_timestamp.extension
    $file_extension = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
    $timestamp = date('YmdHis');
    $filename = "patient_{$patient_id}_img_{$image_number}_{$timestamp}.{$file_extension}";
    
    // Define upload directory
    $upload_dir = '../uploads/skin_images/';

    // Create directory if it doesn't exist
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $upload_path = $upload_dir . $filename;

    // Move uploaded file
    if (!move_uploaded_file($image['tmp_name'], $upload_path)) {
        echo json_encode(['success' => false, 'message' => 'Failed to save image file']);
        exit();
    }

    // Store relative path in database (from api root)
    $image_path = 'uploads/skin_images/' . $filename;

    // Prepare analysis details
    $upload_date = date('Y-m-d');
    $upload_time = date('H:i:s');
    $analysis_details = json_encode([
        'classification' => $risk_level,
        'confidence' => $ai_confidence,
        'timestamp' => date('Y-m-d H:i:s'),
        'is_emergency' => $is_emergency
    ]);

    // Insert into database with all required columns
    $query = "INSERT INTO skin_images
              (patient_id, image_path, risk_level, ai_confidence, analysis_details, upload_date, upload_time, is_emergency)
              VALUES
              (:patient_id, :image_path, :risk_level, :ai_confidence, :analysis_details, :upload_date, :upload_time, :is_emergency)";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':patient_id', $patient_id);
    $stmt->bindParam(':image_path', $image_path);
    $stmt->bindParam(':risk_level', $risk_level);
    $stmt->bindParam(':ai_confidence', $ai_confidence);
    $stmt->bindParam(':analysis_details', $analysis_details);
    $stmt->bindParam(':upload_date', $upload_date);
    $stmt->bindParam(':upload_time', $upload_time);
    $stmt->bindParam(':is_emergency', $is_emergency, PDO::PARAM_BOOL);
    
    if ($stmt->execute()) {
        $image_id = $db->lastInsertId();

        // If high risk/emergency, create emergency alert
        if ($is_emergency) {
            $alert_message = "HIGH RISK skin condition detected! Immediate medical attention required.";
            $alert_query = "INSERT INTO emergency_alerts (patient_id, image_id, alert_message, alert_date, alert_time)
                           VALUES (:patient_id, :image_id, :alert_message, :alert_date, :alert_time)";
            $alert_stmt = $db->prepare($alert_query);
            $alert_stmt->bindParam(':patient_id', $patient_id);
            $alert_stmt->bindParam(':image_id', $image_id);
            $alert_stmt->bindParam(':alert_message', $alert_message);
            $alert_stmt->bindParam(':alert_date', $upload_date);
            $alert_stmt->bindParam(':alert_time', $upload_time);
            $alert_stmt->execute();
        }

        echo json_encode([
            'success' => true,
            'message' => 'Skin image uploaded successfully',
            'data' => [
                'image_id' => $image_id,
                'image_path' => $image_path,
                'risk_level' => $risk_level,
                'ai_confidence' => $ai_confidence,
                'is_emergency' => $is_emergency,
                'image_number' => $image_number,
                'filename' => $filename
            ]
        ]);
    } else {
        // Delete uploaded file if database insert fails
        if (file_exists($upload_path)) {
            unlink($upload_path);
        }
        echo json_encode(['success' => false, 'message' => 'Failed to save image data']);
    }
    
} catch (Exception $e) {
    // Delete uploaded file if any error occurs
    if (isset($upload_path) && file_exists($upload_path)) {
        unlink($upload_path);
    }

    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
?>

