
<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");

$dataFile = 'maldives_data.json';

function getPlacesData() {
    global $dataFile;
    if (!file_exists($dataFile)) {
        file_put_contents($dataFile, '[]');
    }
    return json_decode(file_get_contents($dataFile), true);
}

function savePlacesData($data) {
    global $dataFile;
    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));
}

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $places = getPlacesData();
    
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $foundPlace = null;
        foreach ($places as $place) {
            if ($place['id'] == $id) {
                $foundPlace = $place;
                break;
            }
        }
        echo $foundPlace ? json_encode($foundPlace) : json_encode(["error" => "Place not found"]);
    } else {
        echo json_encode($places);
    }
    exit;
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid input data"]);
        exit;
    }
    
    $requiredFields = ['name', 'description', 'location', 'known_for', 'best_time', 'image'];
    foreach ($requiredFields as $field) {
        if (empty($input[$field])) {
            http_response_code(400);
            echo json_encode(["error" => "Missing required field: $field"]);
            exit;
        }
    }
    
    $places = getPlacesData();
    $newId = empty($places) ? 1 : max(array_column($places, 'id')) + 1;
    
    $newPlace = [
        "id" => $newId,
        "name" => $input['name'],
        "description" => $input['description'],
        "location" => $input['location'],
        "known_for" => $input['known_for'],
        "best_time" => $input['best_time'],
        "attractions" => $input['attractions'] ?? [],
        "image" => $input['image']
    ];
    
    $places[] = $newPlace;
    savePlacesData($places);
    
    echo json_encode([
        "success" => true,
        "message" => "Destination added successfully",
        "place" => $newPlace
    ]);
    exit;
}

http_response_code(405);
echo json_encode(["error" => "Method not allowed"]);
?>