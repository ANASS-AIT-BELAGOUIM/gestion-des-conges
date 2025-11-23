<?php
header("Content-Type: application/json");
require("connection.php");

try {
    $collection = $db->holidays;

    $cursor = $collection->find([], ['sort' => ['date' => 1]]);
    $holidays = [];

    foreach ($cursor as $doc) {
        // Vérifie si c'est un objet UTCDateTime ou déjà une string
        if (isset($doc->date)) {
            if ($doc->date instanceof MongoDB\BSON\UTCDateTime) {
                $date = $doc->date->toDateTime()->format("Y-m-d");
            } else {
                $date = (string)$doc->date; // déjà string
            }
        } else {
            $date = "";
        }

        $holidays[] = [
            "_id" => (string)$doc->_id,
            "titre" => isset($doc->titre) ? $doc->titre : "",
            "description" => isset($doc->description) ? $doc->description : "",
            "date" => $date
        ];
    }

    echo json_encode($holidays);

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
