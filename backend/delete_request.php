<?php
require '../vendor/autoload.php';
require('connection.php');
use MongoDB\Client;
use MongoDB\BSON\ObjectId;

if (isset($_POST['id'])) {
    $collection = $db->Demande;

    $id = $_POST['id'];

    $result = $collection->deleteOne(['_id' => new ObjectId($id)]);
    if ($result->getDeletedCount() > 0) {
        echo "Demande supprimée avec succès.";
    } else {
        echo "Erreur : demande non trouvée.";
    }
} else {
    echo "ID manquant.";
}
?>
