<?php
session_start();
if(!isset($_SESSION["_id"])) {
    exit("Access denied");
}

require '../vendor/autoload.php'; // إذا استعملت composer

use MongoDB\Client;

if(isset($_GET['id'])){
    try {
        $client = new Client("mongodb+srv://CMCBENTALEB:j*2kT%5E!7%3BK%229t8G@cmcbentaleb.38awrne.mongodb.net/");
        $collection = $client->selectCollection("gestionConge", "holidays");

        $result = $collection->deleteOne(['_id' => new MongoDB\BSON\ObjectId($_GET['id'])]);

        if($result->getDeletedCount() > 0) echo "success";
        else echo "Erreur: document non trouvé";

    } catch(Exception $e){
        echo "Erreur: ".$e->getMessage();
    }
} else {
    echo "ID manquant";
}
