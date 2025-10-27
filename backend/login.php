<?php 
require 'vendor/autoload.php';
use MongoDB\Client;
if(isset($_POST['email']) and isset($_POST['password'])){
    $client = new Client("mongodb://localhost:27017");
    $db = $client->gestionGonge;
    $findeOne = $collection->finde([
    'email' => $_POST["email"],
    'password' => $_POST["password"]
    ]);
    if($findeOne){
        if($findeOne.type_salaire== 'employe'){
            header('location:/Frontend/Employe/dashboard-employe.html?'.$findeOne._id);
        }else{
            header('location:/Frontend/RH/dashboard-rh.html'.$findeOne._id);
        }
    }
}



?>