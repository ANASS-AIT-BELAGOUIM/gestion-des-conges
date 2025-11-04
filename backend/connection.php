<?php 
    require(__DIR__ . '/../vendor/autoload.php');
    use MongoDB\Client;
    try{
        $client = new Client("mongodb://localhost:27017");
        $db = $client->gestionConge;
    } catch(Exception $e){
        echo 'error'. $e->getMessage();
    }
    
?>