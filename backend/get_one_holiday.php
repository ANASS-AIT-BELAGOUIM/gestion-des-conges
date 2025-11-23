<?php
header("Content-Type: application/json");
require("connection.php");
use MongoDB\BSON\ObjectId;

if (!isset($_GET["id"])) {
    echo json_encode(["error" => "Missing ID"]);
    exit;
}

try {
    $id = new ObjectId($_GET["id"]);
} catch (Exception $e) {
    echo json_encode(["error" => "Invalid ObjectId"]);
    exit;
}

$collection = $db->holidays;
$holiday = $collection->findOne(["_id" => $id]);

if (!$holiday) {
    echo json_encode(["error" => "Holiday not found"]);
    exit;
}

// Ici, date est stockée en string dans MongoDB, donc pas besoin de toDateTime
$date = isset($holiday->date) ? (string)$holiday->date : "";

echo json_encode([
    "id" => (string)$holiday->_id,
    "titre" => $holiday->titre ?? "",
    "description" => $holiday->description ?? "",
    "date" => substr($date, 0, 10) // on prend juste YYYY-MM-DD
]);
?>