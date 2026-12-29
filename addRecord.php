<?php
// Read existing records
$data = file_get_contents('data.json');
$records = json_decode($data, true);

// Get form values
$id = $_POST['id'];
$country = $_POST['country'];
$description = $_POST['description'];
$feedback = $_POST['feedback'];
$cost = $_POST['cost'];

// Handle picture upload
$pictureName = "";
if (isset($_FILES['picture']) && $_FILES['picture']['error'] == 0) {
    $targetDir = "images/";
    $pictureName = basename($_FILES["picture"]["name"]);
    $targetFilePath = $targetDir . $pictureName;
    
    // Save uploaded file to images/ folder
    move_uploaded_file($_FILES["picture"]["tmp_name"], $targetFilePath);
}

// Create new record
$newRecord = [
    "id" => intval($id),
    "country" => $country,
    "description" => $description,
    "feedback" => $feedback,
    "cost" => $cost,
    "picture" => $targetFilePath // save picture path
];

// Add to records
$records[] = $newRecord;

// Save back to JSON
file_put_contents('data.json', json_encode($records, JSON_PRETTY_PRINT));

// Response
echo json_encode(["message" => "Record added successfully"]);
?>