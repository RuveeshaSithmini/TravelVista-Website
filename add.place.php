<?php
header('Content-Type: application/json; charset=utf-8');

$file = 'places.json';

// simple required fields
$required = ['name','location','description'];
foreach ($required as $r) {
    if (!isset($_POST[$r]) || trim($_POST[$r]) === '') {
        echo json_encode(['success'=>false,'message'=>"Missing field: $r"]);
        exit;
    }
}

// read existing
$data = [];
if (file_exists($file)) {
    $json = file_get_contents($file);
    $data = json_decode($json, true);
    if (!is_array($data)) $data = [];
}

// generate next id
$maxId = 0;
foreach ($data as $item) {
    if (isset($item['id']) && is_numeric($item['id'])) {
        $maxId = max($maxId, intval($item['id']));
    }
}
$newId = $maxId + 1;

// collect fields (allow image to be data URI or URL)
$new = [
    'id' => $newId,
    'name' => trim($_POST['name']),
    'location' => trim($_POST['location']),
    'description' => trim($_POST['description']),
    'image' => isset($_POST['image']) ? trim($_POST['image']) : 'images/placeholder.jpg',
    'rating' => isset($_POST['rating']) ? trim($_POST['rating']) : '',
    'category' => isset($_POST['category']) ? trim($_POST['category']) : '',
    'best_time' => isset($_POST['best_time']) ? trim($_POST['best_time']) : '',
    'opened' => isset($_POST['opened']) ? trim($_POST['opened']) : '',
    'features' => isset($_POST['features']) ? $_POST['features'] : [],
    'added_on' => date('Y-m-d H:i:s')
];

$data[] = $new;

// write back with exclusive lock
$written = file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);
if ($written === false) {
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'Failed to write data file.']);
    exit;
}

echo json_encode(['success'=>true,'message'=>'New place added successfully.','id'=>$newId]);
