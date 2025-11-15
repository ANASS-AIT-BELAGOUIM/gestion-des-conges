<?php
require("connection.php");

header("Content-Type: application/json");

$cursor = $db->holidays->find([]);
$holidays = [];

foreach ($cursor as $doc) {
    $date = $doc['date']; // "2025-01-11"
    $daysCount = isset($doc['daysCount']) ? (int)$doc['daysCount'] : 1;
    $holidays[$date] = $daysCount;
}

echo json_encode($holidays, JSON_PRETTY_PRINT);
