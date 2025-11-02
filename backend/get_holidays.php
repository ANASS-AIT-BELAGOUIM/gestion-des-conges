<?php 
    require("connection.php");
    $collection = $db->holidays;
    $cursor = $collection->find([], ['projection' => ['date' => 1, '_id' => 0]]);
    $dates = [];
foreach ($cursor as $doc) {
    $dates[] = $doc->date->toDateTime()->format('Y-m-d');
}

// api 
header('Content-Type: application/json');
echo json_encode($dates);

?>