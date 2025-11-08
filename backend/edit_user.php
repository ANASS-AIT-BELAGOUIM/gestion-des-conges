<?php
require("connection.php");

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? null;
$nom = $data['nom'] ?? '';
$prenom = $data['prenom'] ?? '';
$poste = $data['poste'] ?? '';
$email = $data['email'] ?? '';
$departement = $data['departement'] ?? '';
$solde = isset($data['solde']) ? (float)$data['solde'] : 0;
$type = "";
if($departement=="Ressources Humaines"){
    $type=="rh";
}else{
    $type=='employe';
}
if(!$id){
    echo json_encode(['success'=>false,'message'=>'ID manquant']);
    exit;
}

$updateResult = $db->users->updateOne(
    ['_id' => new MongoDB\BSON\ObjectId($id)],
    ['$set'=>[
        'nom'=>$nom,
        'prenom'=>$prenom,
        'poste'=>$poste,
        'email'=>$email,
        'type_salaire'=>$type,
        'departement'=>$departement,
        'solde'=>$solde
    ]]
);

if($updateResult->getMatchedCount() > 0){
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false,'message'=>'Employé non trouvé ou aucune modification effectuée']);
}
?>