<?php
header('Content-Type: application/json; charset=utf-8');

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$file = 'places.json';
if (!file_exists($file)) {
    echo json_encode(["error" => "No data file found."]);
    exit;
}

$data = json_decode(file_get_contents($file), true);
if (!is_array($data)) {
    echo json_encode(["error" => "Data file corrupted."]);
    exit;
}

if ($q === '') {
    echo json_encode(["error" => "No query provided."]);
    exit;
}

// try by id (numeric)
if (is_numeric($q)) {
    $id = intval($q);
    foreach ($data as $rec) {
        if (isset($rec['id']) && intval($rec['id']) === $id) {
            echo json_encode($rec, JSON_UNESCAPED_SLASHES);
            exit;
        }
    }
    echo json_encode(["error" => "Record with id {$id} not found."]);
    exit;
}

// otherwise search by name (case-insensitive)
$qLower = mb_strtolower($q);
foreach ($data as $rec) {
    if (isset($rec['name']) && mb_strtolower($rec['name']) === $qLower) {
        echo json_encode($rec, JSON_UNESCAPED_SLASHES);
        exit;
    }
}

// nothing found
echo json_encode(["error" => "No matching record found for '{$q}'."]);
