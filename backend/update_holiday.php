<?php
require("connection.php");
$collection = $db->holidays;

$id = $_POST['id'];

$update = [
    '$set' => [
        "titre" => $_POST['titre'],
        "description" => $_POST['description'],
        "date" => new MongoDB\BSON\UTCDateTime(strtotime($_POST['date']) * 1000)
    ]
];

$collection->updateOne(
    ['_id' => new MongoDB\BSON\ObjectId($id)],
    $update
);

echo "OK";
?>