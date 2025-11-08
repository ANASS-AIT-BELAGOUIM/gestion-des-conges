<?php
require("connection.php");

if(!isset($_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['poste'], $_POST['departement'], $_POST['solde'])){
    echo json_encode(['success'=>false, 'message'=>'Champs manquants']);
    exit;
}

$users = $db->users;

$insertResult = $users->insertOne([
    'nom' => $_POST['nom'],
    'prenom' => $_POST['prenom'],
    'email' => $_POST['email'],
    'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
    'poste' => $_POST['poste'],
    'departement' => $_POST['departement'],
    'solde' => floatval($_POST['solde']),
    'hireDate' => $_POST['hireDate'],
    'status' => 'actif'
]);

if($insertResult->getInsertedId()){
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false, 'message'=>'Erreur lors de l\'ajout']);
}
