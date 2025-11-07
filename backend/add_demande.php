<?php 
session_start();
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;

require('connection.php');

if(!isset($_POST["type"], $_POST["dateDebut"], $_POST["dateFin"], $_POST["jour"])){
    exit("Champs obligatoires manquants.");
}

$collection = $db->users;
$id = new ObjectId($_SESSION['_id']);
$findOne = $collection->findOne(['_id'=> $id]);

// Upload fichier
$fileName = null;
if (isset($_FILES['justificatif']) && $_FILES['justificatif']['error'] === 0) {
    $fileTmpPath = $_FILES['justificatif']['tmp_name'];
    $fileName = uniqid() . '_' . $_FILES['justificatif']['name'];
    $uploadDir = 'uploads/'; 
    $destPath = $uploadDir . $fileName;
    move_uploaded_file($fileTmpPath, $destPath);
}

// Insert demande
$collectionDemande = $db->Demande;
$document = [
    "user_id" => $id,
    "type" => $_POST['type'],
    "startDate" => $_POST['dateDebut'],
    "endDate" => $_POST['dateFin'],
    "validDays" => $_POST['jour'] ?? 0, 
    "status" => "en attente",
    "file" => $fileName,
    "created_at" => new UTCDateTime()
];

$collectionDemande->insertOne($document);

// Redirection
if($findOne['type_salaire']=="employer"){
    header('Location: ../Frontend/Employe/dashboard-employe.php');
    exit;
}
header('Location: ../Frontend/RH/dashboard-rh.php');
exit;
?>
