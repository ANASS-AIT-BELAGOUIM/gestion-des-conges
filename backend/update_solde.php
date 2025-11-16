<?php
session_start();
header('Content-Type: application/json');
if (empty($_SESSION['_id'])) {
    echo json_encode(['success' => false, 'error' => 'Non authentifié']);
    exit;
}

require("connection.php");
use MongoDB\BSON\ObjectId;

// قراءة JSON body
$input = json_decode(file_get_contents('php://input'), true);
if (!$input || !isset($input['demande_id']) || !isset($input['action'])) {
    echo json_encode(['success' => false, 'error' => 'Paramètres manquants']);
    exit;
}

$demandeId = $input['demande_id'];
$action = $input['action']; // 'approve' / 'reject'
$comment = isset($input['comment']) ? trim($input['comment']) : '';

// validation basique id
try {
    $demandeOid = new ObjectId($demandeId);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'ID de demande invalide']);
    exit;
}

// récupère la demande
$demande = $db->Demande->findOne(['_id' => $demandeOid]);
if (!$demande) {
    echo json_encode(['success' => false, 'error' => 'Demande introuvable']);
    exit;
}

// compute days from validDays
function extractDaysFrom($v) {
    if (is_numeric($v)) return (int)$v;
    if (preg_match('/\d+/', (string)$v, $m)) return (int)$m[0];
    return 0;
}
$days = extractDaysFrom($demande['validDays'] ?? 0);

// prepare update
$now = new MongoDB\BSON\UTCDateTime((int)(microtime(true)*1000));
$updateFields = [];
if ($action === 'approve' || $action === 'approuver') {
    $updateFields['status'] = 'approuvée';
} elseif ($action === 'reject' || $action === 'refuser') {
    $updateFields['status'] = 'refusée';
} else {
    echo json_encode(['success' => false, 'error' => 'Action inconnue']);
    exit;
}

$updateFields['decision_comment'] = $comment;
$updateFields['decision_at'] = $now;
$updateFields['handled_by'] = $_SESSION['_id']; // id de l'admin qui prend la décision

// begin update (no transaction — simple approach)
$updateResult = $db->Demande->updateOne(
    ['_id' => $demandeOid],
    ['$set' => $updateFields]
);

if ($updateResult->getModifiedCount() < 1) {
    // ممكن أن يكون لم يتغير (مثلاً نفس القيمة) لكن نقول نجاح إذا matched
    // نتحقق matchedCount
    if ($updateResult->getMatchedCount() < 1) {
        echo json_encode(['success' => false, 'error' => 'Impossible de mettre à jour la demande']);
        exit;
    }
}

// إذا تمت الموافقة - ننقص من solde المستخدم
if ($action === 'approve' || $action === 'approuver') {
    if (isset($demande['user_id'])) {
        $userId = $demande['user_id'];
        try {
            $userOid = new ObjectId((string)$userId);
            if ($days > 0) {
                $userUpdate = $db->users->updateOne(
                    ['_id' => $userOid],
                    ['$inc' => ['solde' => -1 * (int)$days]]
                );
            }
        } catch (Exception $e) {
            // ignore error on user id conversion
            echo json_encode(['success' => false, 'message' => 'Demande refusée']);

        }
    }
}

echo json_encode(['success' => true, 'message' => ($action === 'approve' ? 'Demande approuvée' : 'Demande refusée')]);
exit;
