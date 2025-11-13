<?php
use MongoDB\Client;

try {
    require("connection.php");    
    $collection = $db->holidays; // بدّل الاسم حسب المجموعة ديالك

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $titre = $_POST['titre'];
        $description = $_POST['description'];
        $date = $_POST['date'];

        // تحويل التاريخ لـ UTCDateTime
        $utcDate = new MongoDB\BSON\UTCDateTime(strtotime($date) * 1000);

        $document = [
            "date" => $utcDate,
            "categorie" => "evenement",
            "type" => "Journée spéciale",
            "titre" => $titre,
            "description" => $description
        ];

        $insertResult = $collection->insertOne($document);
        exit;
    }
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>
