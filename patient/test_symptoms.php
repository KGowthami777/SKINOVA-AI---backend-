<?php
// Test file to see what data is being received
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

$rawData = file_get_contents("php://input");
$data = json_decode($rawData);

$response = array();
$response['raw_input'] = $rawData;
$response['decoded_data'] = $data;
$response['patient_id']           = $data->patient_id           ?? 'NOT SET';
$response['itching']              = $data->itching              ?? 'NOT SET';
$response['rash']                 = $data->rash                 ?? 'NOT SET';
$response['pain_discomfort']      = $data->pain_discomfort      ?? 'NOT SET';
$response['swelling']             = $data->swelling             ?? 'NOT SET';
$response['redness_inflammation'] = $data->redness_inflammation ?? 'NOT SET';
$response['blistering']           = $data->blistering           ?? 'NOT SET';
$response['dry_flaky_skin']       = $data->dry_flaky_skin       ?? 'NOT SET';
$response['additional_notes']     = $data->additional_notes     ?? 'NOT SET';

echo json_encode($response, JSON_PRETTY_PRINT);
?>