<?php
require("connection.php");

header("Content-Type: application/json");

$cursor = $db->holidays->find([]);
$holidays = [];

foreach ($cursor as $doc) {

    // 1) نحول UTCDateTime → DateTime → Y-m-d
    if ($doc['date'] instanceof MongoDB\BSON\UTCDateTime) {
        $dateObj = $doc['date']->toDateTime();
        $date = $dateObj->format('Y-m-d');
    } else {
        // 2) إذا كان String بصيغة T نسوّيه
        $date = $doc['date'];

        // إذا كانت فيها T نحيد الوقت
        if (strpos($date, 'T') !== false) {
            $date = substr($date, 0, 10); // يأخذ Y-m-d فقط
        }
    }

    // daysCount
    $daysCount = isset($doc['daysCount']) ? (int)$doc['daysCount'] : 1;

    // نضيف للنتيجة
    $holidays[$date] = $daysCount;
}

echo json_encode($holidays, JSON_PRETTY_PRINT);
