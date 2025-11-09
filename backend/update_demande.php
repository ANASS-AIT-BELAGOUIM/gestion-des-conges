<?php
require ("connection.php");
use MongoDB\BSON\ObjectId;

header("Content-Type: application/json");

if (!isset($_POST["_id"], $_POST["status"], $_POST["comment"])) {
    echo json_encode(["success" => false, "message" => "Données manquantes"]);
    exit;
}

try {
    $collection = $db->demande;
    $id = new ObjectId($_POST["_id"]);

    $updateResult = $collection->updateOne(
        ["_id" => $id],
        ['$set' => [
            "status" => $_POST["status"],
            "comment" => $_POST["comment"],
            "updatedAt" => new MongoDB\BSON\UTCDateTime()
        ]]
    );

    if ($updateResult->getModifiedCount() > 0) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Aucune modification effectuée"]);
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>
