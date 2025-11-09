<?php
require ("connection.php");

header("Content-Type: application/json");

$collection = $db->demande;

try {
    $cursor = $collection->find();
    $demandes = iterator_to_array($cursor);

    foreach ($demandes as &$d) {
        $d['_id'] = (string)$d['_id'];
    }

    echo json_encode(["success" => true, "demandes" => $demandes]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>
