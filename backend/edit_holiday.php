<?php
session_start();
if(!isset($_SESSION["_id"])) {
    exit("Access denied");
}

if(isset($_POST['id'], $_POST['titre'], $_POST['description'], $_POST['date'])) {
    try {
        $db = new PDO("mysql:host=localhost;dbname=test;charset=utf8","root","");
        $stmt = $db->prepare("UPDATE special_days SET titre=?, description=?, date=? WHERE id=?");
        $stmt->execute([$_POST['titre'], $_POST['description'], $_POST['date'], $_POST['id']]);
        echo "success";
    } catch(Exception $e) {
        echo "Erreur: ".$e->getMessage();
    }
} else {
    echo "Données manquantes";
}
?>
