<?php 
require '../vendor/autoload.php';
use MongoDB\Client;
if(isset($_POST['email']) and isset($_POST['password'])){
    echo $_POST['email'] . " ". $_POST['password'];
    $client = new Client("mongodb://localhost:27017");
    $db = $client->gestionConge;
    $collection = $db->users;
    $findeOne = $collection->findOne([
    'email' => $_POST["email"],
    'password' => $_POST["password"]
    ]);
    if($findeOne){
        if($findeOne['type_salaire']== 'employer'){
            header('location:../Frontend/Employe/dashboard-employe.html?id='.$findeOne["_id"]);
        }else{
            header('location:../Frontend/RH/dashboard-rh.html?id='.$findeOne["_id"]);
        }
    }else{
        echo "erore";
    }
}else{
    header("location:/index.php");

}


?>