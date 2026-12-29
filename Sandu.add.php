

<?php
header("Content-Type: application/json");

$file = "Sandu.places.json";
$data = json_decode(file_get_contents($file), true);

$newRecord = [
    "id" => count($data) + 1,
    "name" => $_POST['name'],
    "province" => $_POST['province'],
    "famous_for" => $_POST['famous_for'],
    "image" => $_POST['image'],
    "description" => $_POST['description']
];

$data[] = $newRecord;
file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

echo json_encode(["success" => true, "message" => "Record added successfully!", "data" => $newRecord]);


?>

<?php
header("Content-Type: application/json");
echo json_encode([
  "success" => true,
  "message" => "Record Added Successfully! (Note: Data not saved permanently because no database connected)"
]);
