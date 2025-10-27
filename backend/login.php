<?php 
require '../vendor/autoload.php';
use MongoDB\Client;

if (isset($_POST['email']) && isset($_POST['password'])) {

    $client = new Client("mongodb://localhost:27017");
    $db = $client->gestionConge; 
    $collection = $db->users;
    $user = $collection->findOne([
        'email' => $_POST["email"],
        'password' => $_POST["password"]
    ]);

    if ($user) {
        $id = (string)$user['_id'];

        if ($user['type_salaire'] == 'employe') {
            header("Location: ../Frontend/Employe/dashboard-employe.html?id=$id");
            exit;
        } else {
            header("Location: ../Frontend/RH/dashboard-rh.html?id=$id");
            exit;
        }
    } else {
        echo "email ou mot de passe incorrect.";
    }
} else {
    header("Location: /index.php");
    exit;
}
?>
