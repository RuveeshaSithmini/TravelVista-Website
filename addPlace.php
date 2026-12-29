
<?php
$data = json_decode(file_get_contents("places_data.json"), true);

$newRecord = [
    "id" => intval($_POST["id"]),
    "name" => $_POST["name"],
    "location" => $_POST["location"],
    "year" => intval($_POST["year"]),
    "description" => $_POST["description"],
    "ticketPrice" => $_POST["ticketPrice"]
];

$data[] = $newRecord;

file_put_contents("places_data.json", json_encode($data, JSON_PRETTY_PRINT));

echo "✅ New Place Successfully Added!";
?>
