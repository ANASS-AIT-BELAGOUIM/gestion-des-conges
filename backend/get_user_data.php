<?php
require("connection.php");
session_start();

if (!isset($_SESSION['_id'])) {
    echo json_encode(["error" => "Non connecté"]);
    exit;
}

use MongoDB\BSON\ObjectId;

$userId = $_SESSION['_id'];
$userObjectId = new ObjectId($userId);

$user = $db->users->findOne(['_id' => $userObjectId]);

header('Content-Type: application/json');
echo json_encode($user);
?>

