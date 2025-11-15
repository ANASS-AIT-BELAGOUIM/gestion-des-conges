<?php
require("connection.php");

if (!isset($_GET['id'])) {
    die("No ID provided");
}

$id = $_GET['id'];

use MongoDB\BSON\ObjectId;

$collection = $db->holidays;

$deleteResult = $collection->deleteOne([
    "_id" => new ObjectId($id)
]);

if ($deleteResult->getDeletedCount() > 0) {
    echo "Holiday deleted successfully!";
} else {
    echo "Error deleting holiday!";
}

header("Location: ../Frontend/RH/Configuration.php");
exit;
?>
