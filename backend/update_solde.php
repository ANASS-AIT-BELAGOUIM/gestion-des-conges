<?php
// session_start();
// header('Content-Type: application/json');
// if (empty($_SESSION['_id'])) {
//     echo json_encode(['success' => false, 'error' => 'Non authentifié']);
//     exit;
// }

// require("connection.php");
// use MongoDB\BSON\ObjectId;

// // قراءة JSON body
// $input = json_decode(file_get_contents('php://input'), true);
// if (!$input || !isset($input['demande_id']) || !isset($input['action'])) {
//     echo json_encode(['success' => false, 'error' => 'Paramètres manquants']);
//     exit;
// }

// $demandeId = $input['demande_id'];
// $action = $input['action']; // 'approve' / 'reject'
// $comment = isset($input['comment']) ? $input['comment'] : '';

// // validation basique id
// try {
//     $demandeOid = new ObjectId($demandeId);
// } catch (Exception $e) {
//     echo json_encode(['success' => false, 'error' => 'ID de demande invalide']);
//     exit;
// }

// // récupère la demande
// $demande = $db->Demande->findOne(['_id' => $demandeOid]);
// if (!$demande) {
//     echo json_encode(['success' => false, 'error' => 'Demande introuvable']);
//     exit;
// }

// // compute days from validDays
// function extractDaysFrom($v) {
//     if (is_numeric($v)) return (int)$v;
//     if (preg_match('/\d+/', (string)$v, $m)) return (int)$m[0];
//     return 0;
// }
// $days = extractDaysFrom($demande['validDays'] ?? 0);

// // prepare update
// $now = new MongoDB\BSON\UTCDateTime((int)(microtime(true)*1000));
// $updateFields = [];
// if ($action === 'approve' || $action === 'approuver') {
//     $updateFields['status'] = 'approuvée';
// } elseif ($action === 'reject' || $action === 'refuser') {
//     $updateFields['status'] = 'refusée';
// } else {
//     echo json_encode(['success' => false, 'error' => 'Action inconnue']);
//     exit;
// }

// $updateFields['decision_comment'] = $comment;
// $updateFields['decision_at'] = $now;
// $updateFields['handled_by'] = $_SESSION['_id']; // id de l'admin qui prend la décision

// // begin update (no transaction — simple approach)
// $updateResult = $db->Demande->updateOne(
//     ['_id' => $demandeOid],
//     ['$set' => $updateFields]
// );

// if ($updateResult->getModifiedCount() < 1) {
//     // ممكن أن يكون لم يتغير (مثلاً نفس القيمة) لكن نقول نجاح إذا matched
//     // نتحقق matchedCount
//     if ($updateResult->getMatchedCount() < 1) {
//         echo json_encode(['success' => false, 'error' => 'Impossible de mettre à jour la demande']);
//         exit;
//     }
// }

// // إذا تمت الموافقة - ننقص من solde المستخدم
// if ($action === 'approve' || $action === 'approuver') {
//     if (isset($demande['user_id'])) {
//         $userId = $demande['user_id'];
//         try {
//             $userOid = new ObjectId((string)$userId);
//             if ($days > 0) {
//                 $userUpdate = $db->users->updateOne(
//                     ['_id' => $userOid],
//                     ['$inc' => ['solde' => -1 * (int)$days]]
//                 );
//             }
//         } catch (Exception $e) {
//             // ignore error on user id conversion
//             echo json_encode(['success' => false, 'message' => 'Demande refusée']);

//         }
//     }
// }

// echo json_encode(['success' => true, 'message' => ($action === 'approve' ? 'Demande approuvée' : 'Demande refusée')]);
// exit;

session_start();
require('connection.php');

use MongoDB\BSON\ObjectId;

header('Content-Type: application/json');

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['demande_id'], $input['action'])) {
    echo json_encode(['success' => false, 'error' => 'Données manquantes']);
    exit;
}

$demandeId = $input['demande_id'];
$action = $input['action']; // 'approve' or 'reject'
$comment = $input['comment'] ?? '';
$newDuration = isset($input['new_duration']) && $input['new_duration'] !== '' ? (int)$input['new_duration'] : null;
$durationReason = $input['duration_reason'] ?? '';

try {
    // Get the demande
    $demandeCollection = $db->Demande;
    $demande = $demandeCollection->findOne(['_id' => new ObjectId($demandeId)]);
    
    if (!$demande) {
        echo json_encode(['success' => false, 'error' => 'Demande introuvable']);
        exit;
    }

    // Get original duration
    $originalDuration = isset($demande['validDays']) ? (int)$demande['validDays'] : 0;
    
    // Use new duration if provided, otherwise use original
    $finalDuration = $newDuration !== null ? $newDuration : $originalDuration;

    // Update demande status
    $updateData = [
        'status' => ($action === 'approve') ? 'approuvée' : 'refusée',
        'decision_comment' => $comment,
        'processed_at' => new MongoDB\BSON\UTCDateTime(),
        'processed_by' => $_SESSION['_id']
    ];

    // If duration was changed, add the info
    if ($newDuration !== null && $newDuration !== $originalDuration) {
        $updateData['original_duration'] = $originalDuration;
        $updateData['validDays'] = $finalDuration;
        $updateData['duration_edited_by_rh'] = true;
        $updateData['duration_edit_reason'] = $durationReason;
    }

    $demandeCollection->updateOne(
        ['_id' => new ObjectId($demandeId)],
        ['$set' => $updateData]
    );

    // If approved, update user solde
    if ($action === 'approve') {
        $userId = $demande['user_id'];
        $userCollection = $db->users;
        $user = $userCollection->findOne(['_id' => $userId]);
        
        if ($user) {
            $currentSolde = isset($user['solde']) ? (int)$user['solde'] : 0;
            $newSolde = $currentSolde - $finalDuration;
            
            $userCollection->updateOne(
                ['_id' => $userId],
                ['$set' => ['solde' => $newSolde]]
            );
        }
    }

    $message = ($action === 'approve') 
        ? 'Demande approuvée avec succès' 
        : 'Demande refusée';
    
    if ($newDuration !== null && $newDuration !== $originalDuration) {
        $message .= " (durée modifiée: $originalDuration → $finalDuration jours)";
    }

    echo json_encode(['success' => true, 'message' => $message]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>