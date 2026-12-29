<?php
header("Content-Type: application/json");

$data = [
  [
    "id" => 1,
    "name" => "Sigiriya",
    "province" => "Central",
    "famous_for" => "Ancient Fortress",
    "image" => "image/sigiriya.jpg",
    "description" => "Sigiriya or Lion Rock is an ancient rock fortress and UNESCO World Heritage site."
  ],
  [
    "id" => 2,
    "name" => "Kandy",
    "province" => "Central",
    "famous_for" => "Temple of the Tooth",
    "image" => "image/kandy.jpg",
    "description" => "Home of the Temple of the Sacred Tooth Relic, an important Buddhist site."
  ],
  [
    "id" => 3,
    "name" => "Galle",
    "province" => "Southern",
    "famous_for" => "Historic Fort",
    "image" => "image/galle.jpg",
    "description" => "A coastal city famous for its Dutch fort and colonial architecture."
  ],
  [
    "id" => 4,
    "name" => "Nuwara Eliya",
    "province" => "Central",
    "famous_for" => "Tea Plantations",
    "image" => "image/nuwaraeliya.jpg",
    "description" => "Known as 'Little England', surrounded by scenic tea estates."
  ],
  [
    "id" => 5,
    "name" => "Anuradhapura",
    "province" => "North Central",
    "famous_for" => "Ancient Ruins",
    "image" => "image/anuradhapura.jpg",
    "description" => " historical place."
  ]
  
  ];

if (isset($_GET["id"])) {
  $id = intval($_GET["id"]);
  foreach ($data as $item) {
    if ($item["id"] == $id) {
      echo json_encode($item);
      exit;
    }
  }
  echo json_encode(["error" => "Record Not Found"]);
} else {
  echo json_encode($data);
}




