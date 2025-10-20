<?php
// php/run_code.php

header('Content-Type: application/json');

$clientId = "40f8b5f3138e4b4c01ceedfbe43ee50f"; // Replace with your Client ID
$clientSecret = "74e05a9eefe2ceaf19f33504ab42fcc4615fd547b5fee35a42ee60e1570c1ddb"; // Replace with your Client Secret

$input = json_decode(file_get_contents('php://input'), true);
$script = $input['script'] ?? '';
$language = $input['language'] ?? '';
$stdin = $input['stdin'] ?? ''; // <-- NEW: Get the standard input

$versionIndex = "0"; 
if ($language === 'cpp17') $versionIndex = "1";
if ($language === 'c') $versionIndex = "5";
if ($language === 'java') $versionIndex = "4";
if ($language === 'python3') $versionIndex = "4";
if ($language === 'nodejs') $versionIndex = "4";
if ($language === 'go') $versionIndex = "4";

$data = [
    'clientId' => $clientId,
    'clientSecret' => $clientSecret,
    'script' => $script,
    'language' => $language,
    'versionIndex' => $versionIndex,
    'stdin' => $stdin, // <-- NEW: Add stdin to the API request payload
];

$ch = curl_init('https://api.jdoodle.com/v1/execute');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [ 'Content-Type: application/json' ]);

$response = curl_exec($ch);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo json_encode(['error' => 'API request failed: ' . $error]);
} else {
    echo $response;
}
?>