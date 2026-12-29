<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the raw POST data
    $rawData = file_get_contents('php://input');
    $newPlace = json_decode($rawData, true);
    
    // Validate the new record (check required fields)
    if (
        !isset($newPlace['Location']) ||
        !isset($newPlace['Period_Built']) ||
        !isset($newPlace['Main_Purpose']) ||
        !isset($newPlace['Key_Structures']) ||
        !isset($newPlace['Architectural_Style']) ||
        !isset($newPlace['Cultural_Significance']) ||
        !isset($newPlace['Tourist_Value']) ||
        !isset($newPlace['UNESCO_Status']) ||
        !isset($newPlace['Notable_Facts']) ||
        !isset($newPlace['attractions']) ||
        !isset($newPlace['image'])
    ) {
        echo json_encode(["error" => "Missing required fields"]);
        exit;
    }

    // Read the current data
    $jsonData = file_get_contents('Egypt_places.json');
    $data = json_decode($jsonData, true);

    // Generate a new ID (get max ID and add 1)
    $maxId = 0;
    foreach ($data as $place) {
        if ($place['id'] > $maxId) {
            $maxId = $place['id'];
        }
    }
    $newPlace['id'] = $maxId + 1;

    // Add the new record
    $data[] = $newPlace;

    // Save the updated data
    file_put_contents('Egypt_places.json', json_encode($data, JSON_PRETTY_PRINT));

    echo json_encode([
        "success" => true,
        "message" => "Place added successfully",
        "place" => $newPlace
    ]);
} else {
    echo json_encode(["error" => "Only POST requests are allowed"]);
}
?>
