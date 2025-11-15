<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

require("connection.php"); // your clean connection.php

use MongoDB\BSON\ObjectId;

try {
    // Check ID
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        echo json_encode(["error" => "No ID provided"]);
        exit;
    }

    $id = $_GET['id'];

    // MongoDB collection
    $collection = $db->holidays;

    // Try to find holiday
    $holidays = $collection->findOne(["_id" => new ObjectId($id)]);

    if (!$holidays) {
        echo json_encode(["error" => "Holiday not found"]);
        exit;
    }

    // Prepare data for JS
    $holidayArray = [
    "id" => (string)$holidays->_id,
    "titre" => isset($holidays->titre) ? $holidays->titre : "",
    "description" => isset($holidays->description) ? $holidays->description : "",
    "date" => isset($holidays->date) ? date("Y-m-d", $holidays->date->toDateTime()->getTimestamp()) : ""
];


    echo json_encode($holidayArray);

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
