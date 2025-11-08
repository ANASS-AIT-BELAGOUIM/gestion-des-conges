<?php
require("connection.php");

$data = json_decode(file_get_contents("php://input"), true);

if(!isset($data['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID manquant']);
    exit;
}

$id = $data['id'];
$users = $db->users;

$result = $users->deleteOne(['_id' => new MongoDB\BSON\ObjectId($id)]);

if($result->getDeletedCount() > 0){
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Aucun employé supprimé']);
}
