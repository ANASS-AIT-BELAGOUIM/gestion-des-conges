<?php 
    require(__DIR__ . '/../vendor/autoload.php');
    use MongoDB\Client;
    try{
        $client = new Client("mongodb+srv://CMCBENTALEB:j*2kT%5E!7%3BK%229t8G@cmcbentaleb.38awrne.mongodb.net/");
        $db = $client->gestionConge;
    } catch(Exception $e){
        echo 'error'. $e->getMessage();
    }
    
?>