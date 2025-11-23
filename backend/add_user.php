<?php
require("connection.php");

if(!isset($_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['poste'], $_POST['departement'], $_POST['solde'])){
    echo json_encode(['success'=>false, 'message'=>'Champs manquants']);
    exit;
}

$users = $db->users;
$type = '';
if($_POST['departement']=="Ressources Humaines"){
    $type="rh";
}else{
    $type="employer";
}

$insertResult = $users->insertOne([
    'nom' => $_POST['nom'],
    'prenom' => $_POST['prenom'],
    'adresse'=>$_POST['Adress'],
    'email' => $_POST['email'],
    'password' => $_POST['password'],
    'poste' => $_POST['poste'],
    'type_salaire' => $type,
    'departement' => $_POST['departement'],
    'solde' => floatval($_POST['solde']),
    'date_debut' => $_POST['hireDate'],
    'date_maj'=>$_POST['hireDate']
]);

if($insertResult->getInsertedId()){
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false, 'message'=>'Erreur lors de l\'ajout']);
}
