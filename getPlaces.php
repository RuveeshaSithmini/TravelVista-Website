
<?php
header("Content-Type: application/json");
$data = json_decode(file_get_contents("places_data.json"), true);

if (isset($_GET["id"])) {
    $id = intval($_GET["id"]);
    foreach ($data as $place) {
        if ($place["id"] == $id) {
            echo json_encode($place, JSON_PRETTY_PRINT);
            exit;
        }
    }
    echo json_encode(["message" => "Record not found"]);
} else {
    echo json_encode($data, JSON_PRETTY_PRINT);
}
?>
