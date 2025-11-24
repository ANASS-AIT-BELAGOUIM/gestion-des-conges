<?php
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