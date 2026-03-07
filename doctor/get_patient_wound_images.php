<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

if (\$_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode(['success' => false, 'message' => 'Only GET method is allowed']);
    exit();
}

try {
    \$database = new Database();
    \$db = \$database->getConnection();
    
    \$patient_id = isset(\$_GET['patient_id']) ? intval(\$_GET['patient_id']) : 0;
    
    if (\$patient_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Patient ID is required']);
        exit();
    }
    
    // Get all wound images for the patient
    \$query = ""SELECT 
                    image_id,
                    patient_id,
                    image_path,
                    risk_level,
                    ai_confidence,
                    analysis_details,
                    upload_date,
                    upload_time,
                    is_emergency,
                    CONCAT(upload_date, ' ', upload_time) as uploaded_at
                FROM skin_images 
                WHERE patient_id = :patient_id 
                ORDER BY upload_date DESC, upload_time DESC"";
    
    \$stmt = \$db->prepare(\$query);
    \$stmt->bindParam(':patient_id', \$patient_id);
    \$stmt->execute();
    
    \$images = \$stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Build full image URLs
    \$base_url = 'http://192.168.1.48/skinova_api/';
    foreach (\$images as &\$image) {
        \$image['image_url'] = \$base_url . \$image['image_path'];
        \$image['is_emergency'] = (bool)\$image['is_emergency'];
        \$image['ai_confidence'] = (float)\$image['ai_confidence'];
        
        // Decode analysis details if it's JSON
        if (!empty(\$image['analysis_details'])) {
            \$decoded = json_decode(\$image['analysis_details'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                \$image['analysis_details'] = \$decoded;
            }
        }
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Skin images retrieved successfully',
        'count' => count(\$images),
        'data' => \$images
    ]);
    
} catch (Exception \$e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Server error: ' . \$e->getMessage()
    ]);
}
?>
