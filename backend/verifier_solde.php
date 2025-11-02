<?php
require('connection.php');

session_start();
header('Content-Type: application/json'); 
use MongoDB\BSON\ObjectId;

try {
    if (!isset($_SESSION['_id'])) {
        echo json_encode(["error" => "Session not found"]);
        exit;
    }

    $collection = $db->users;
    $id = new ObjectId($_SESSION['_id']);
    $find = $collection->findOne(["_id" => $id]);

    if (!$find) {
        echo json_encode(["error" => "User not found"]);
        exit;
    }

    $solde = isset($find['solde']) ? $find['solde'] : 0;

    echo json_encode($solde);

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>
