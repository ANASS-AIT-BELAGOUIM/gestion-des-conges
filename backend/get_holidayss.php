<?php
require("connection.php");

$collection = $db->holidays;

$cursor = $collection->find([], [
    'sort' => ['date' => 1], // يرتبهم حسب التاريخ
]);

$holidays = [];

foreach ($cursor as $doc) {
    $holidays[] = [
        "_id" => (string)$doc->_id,
        "titre" => $doc->titre,
        "date" => $doc->date->toDateTime()->format("Y-m-d"),
    ];
}

header("Content-Type: application/json");
echo json_encode($holidays);
