<?php
require("connection.php");
use MongoDB\BSON\ObjectId;

if (
    isset($_POST['id']) &&
    isset($_POST['type']) &&
    isset($_POST['startDate']) &&
    isset($_POST['endDate']) &&
    isset($_POST['validDays']) &&
    isset($_POST['status'])
) {
    $collection = $db->Demande;
    $id = $_POST['id'];

    $updateData = [
        'type' => $_POST['type'],
        'startDate' => $_POST['startDate'],
        'endDate' => $_POST['endDate'],
        'validDays' => $_POST['validDays']." jours",
        'status' => $_POST['status']
    ];

    $result = $collection->updateOne(
        ['_id' => new ObjectId($id)],
        ['$set' => $updateData]
    );

    if ($result->getModifiedCount() > 0) {
        echo "Demande mise à jour avec succès.";
    } else {
        echo "Aucun changement détecté.";
    }
} else {
    echo "Données incomplètes.";
}
?>
