<?php
header('Content-Type: application/json; charset=utf-8');

$file = 'places.json';
if (!file_exists($file)) {
    echo json_encode([]);
    exit;
}

$json = file_get_contents($file);
if ($json === false) {
    http_response_code(500);
    echo json_encode(["error" => "Could not read data file."]);
    exit;
}

$data = json_decode($json, true);
if ($data === null) {
    // invalid JSON
    http_response_code(500);
    echo json_encode(["error" => "Invalid data format."]);
    exit;
}

// return array
echo json_encode($data, JSON_UNESCAPED_SLASHES);
