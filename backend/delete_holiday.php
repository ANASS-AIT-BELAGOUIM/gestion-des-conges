<?php
require("connection.php");
use MongoDB\BSON\ObjectId;

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("No ID provided");
}

$idInput = $_GET['id'];

// Vérifier si c’est un ObjectId valide
if (!preg_match('/^[a-f\d]{24}$/i', $idInput)) {
    die("Invalid ObjectId");
}

try {
    $id = new ObjectId($idInput);
} catch (Exception $e) {
    die("Invalid ObjectId");
}

$collection = $db->holidays;

$deleteResult = $collection->deleteOne([
    "_id" => $id
]);

if ($deleteResult->getDeletedCount() > 0) {
    echo "Holiday deleted successfully!";
} else {
    echo "Error deleting holiday!";
}

// redirection
header("Location: ../Frontend/RH/Configuration.php");
exit;
?>
