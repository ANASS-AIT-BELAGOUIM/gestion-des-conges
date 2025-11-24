<?php
session_start();
if (empty($_SESSION['_id'])) {
    header("location:../logine.php");
    exit;
}

require("../../backend/connection.php"); // <-- تأكد المسار و أن connection.php يعرّف $db
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;

$users = $db->users;
$id = new ObjectId($_SESSION['_id']);
$user = $users->findOne(['_id' => $id]);

if (!$user || $user['type_salaire'] !== "rh") {
    header("Location: ../login.php");
    exit;
}

// Helper: extract integer days from strings like "5 jours" or numeric
function extractDays($v)
{
    if ($v === null) return 0;
    if (is_numeric($v)) return (int)$v;
    if (preg_match('/\d+/', (string)$v, $m)) return (int)$m[0];
    return 0;
}

// --- جلب المستخدمين في كاش (map) باش نربط user_id بسرعة
$usersCursor = $db->users->find();
$users = [];
foreach ($usersCursor as $u) {
    $users[(string)$u['_id']] = $u;
}

// --- جلب جميع الطلبات (مرتبة تنازلياً حسب created_at إذا موجود)
$cursor = $db->Demande->find([], ['sort' => ['created_at' => -1]]);
$results = iterator_to_array($cursor);

// --- إحصائيات وتهيئة مصفوفة للـUI
$totalDays = 0;
$NomberEnAttenr = 0;
$NomberApprove = 0;
$NomberRefuser = 0;

$demandeRows = [];

foreach ($results as $demande) {
    $validDays = isset($demande['validDays']) ? $demande['validDays'] : 0;
    $days = extractDays($validDays);
    $totalDays += $days;

    $status = isset($demande['status']) ? mb_strtolower(trim($demande['status'])) : '';

    if ($status === 'en attente' || $status === 'pending') {
        $NomberEnAttenr++;
    } elseif (strpos($status, 'appr') !== false || $status === 'approve' || $status === 'approuvée') {
        $NomberApprove++;
    } elseif (strpos($status, 'refus') !== false || $status === 'refuser' || $status === 'refusée') {
        $NomberRefuser++;
    }

    // user info
    $userInfo = null;
    if (isset($demande['user_id']) && isset($users[(string)$demande['user_id']])) {
        $userInfo = $users[(string)$demande['user_id']];
    }

    $demandeRows[] = [
        '_id' => (string)$demande['_id'],
        'user_id' => isset($demande['user_id']) ? (string)$demande['user_id'] : null,
        'type' => $demande['type'] ?? '',
        'startDate' => $demande['startDate'] ?? ($demande['dateDebut'] ?? ''),
        'endDate' => $demande['endDate'] ?? ($demande['dateFin'] ?? ''),
        'validDays' => $demande['validDays'] ?? ($days . ' jours'),
        'status' => $demande['status'] ?? '',
        'dateDemande' => $demande['dateDemande'] ?? ($demande['created_at'] ?? ''),
        'file' => $demande['file'] ?? '',
        'user' => $userInfo
    ];
}

// --- تحقق واش المستخدم الحالي عندو طلب en attente (لـsidebar)
$cursor_rh = $db->Demande->find(['user_id' => $_SESSION['_id']]);
$finde_rh = iterator_to_array($cursor_rh);
$hasPending = false;
foreach ($finde_rh as $d) {
    if (isset($d['status']) && mb_strtolower($d['status']) === 'en attente') {
        $hasPending = true;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validation des Demandes - RH</title>
    <link rel="icon" href="../../image/ofppt-logo.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/Validation-des-Demandes.css">
    <style>
        .badge {
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.85rem;
            display: inline-block;
        }

        .badge-pending {
            background: #f0ad4e;
            color: #fff;
        }

        .badge-approved {
            background: #28a745;
            color: #fff;
        }

        .badge-rejected {
            background: #dc3545;
            color: #fff;
        }
    </style>
</head>

<body>
    <!-- HEADER -->
    <header class="header">
        <button class="menu-toggle" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        <h1>
            <img class="img-header" src="../../image/ofppt-logo.png" alt="">
            Gestion des Congés
        </h1>
        <div class="header-right">
            <div class="user-info">
                <div class="user-avatar">
                    <i class="fa-solid fa-user"></i>
                </div>
                <span class="user-name">Responsable RH</span>
            </div>
        </div>
    </header>

    <!-- NOTIFICATION -->
    <div class="notification" id="notification">
        <i class="notification-icon fas fa-check-circle"></i>
        <div>
            <strong id="notificationTitle">Succès</strong>
            <p id="notificationMessage">Opération effectuée avec succès</p>
        </div>
    </div>

    <div class="container">
        <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar">
            <nav>
                <a href="dashboard-rh.php">
                    <i class="fas fa-chart-line"></i>
                    Tableau de bord
                </a>
                <a href="Gestion-des-employés.php">
                    <i class="fas fa-users"></i>
                    Gestion des employés
                </a>
                <a href="Validation-des-demandes.php" class="active">
                    <i class="fas fa-clipboard-list"></i>
                    Validation de demande
                </a>
                <?php if ($hasPending): ?>
                    <a href="#" style="color: gray; pointer-events: none;">
                        <i class="fa-solid fa-ban"></i> Demande en attente
                    </a>
                <?php else: ?>
                    <a href="Nouvelle_demande.php">
                        <i class="fa-solid fa-plus"></i> Nouvelle demande
                    </a>
                <?php endif; ?>
                <a href="Configuration.php">
                    <i class="fas fa-cog"></i>
                    Configuration
                </a>
            </nav>
            <div class="logout-section">
                <nav>
                    <a href="../../backend/logout.php">
                        <i class="fas fa-sign-out-alt"></i>
                        Déconnexion
                    </a>
                </nav>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <!-- SECTION HEADER -->
            <div class="section-header">
                <h2>Validation des Demandes de Congés</h2>
                <p>Examinez et traitez les demandes de congés en attente</p>
            </div>

            <!-- STATISTIQUES -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $NomberEnAttenr ?></h3>
                        <p>En attente</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $NomberApprove ?> </h3>
                        <p>Approuvées</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $NomberRefuser ?></h3>
                        <p>Refusées</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $totalDays ?></h3>
                        <p>Total jours demandés</p>
                    </div>
                </div>
            </div>

            <!-- BARRE D'OUTILS -->
            <div class="toolbar">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchRequest" placeholder="Rechercher par nom d'employé...">
                </div>
                <div class="filter-group">
                    <select class="btn btn-secondary" id="filterStatus">
                        <option value="">Tous les statuts</option>
                        <option value="en attente" selected>En attente</option>
                        <option value="approuvée">Approuvées</option>
                        <option value="refusée">Refusées</option>
                    </select>
                    <select class="btn btn-secondary" id="filterType">
                        <option value="">Tous les types</option>
                        <option value="Congé annuel">Congé annuel</option>
                        <option value="Congé maladie">Congé maladie</option>
                        <option value="Congé exceptionnel">Congé exceptionnel</option>
                        <option value="Congé parental">Congé parental</option>
                    </select>
                </div>
            </div>

            <!-- DEMANDES EN ATTENTE - STYLE CARTE -->
            <div class="card">
                <h3 style="margin-bottom: 1.5rem; color: var(--primary-color);">
                    <i class="fas fa-exclamation-circle" style="color: var(--warning-color);"></i>
                    Demandes en attente de validation
                </h3>

                <?php foreach ($demandeRows as $index => $row):
                    $statusLower = mb_strtolower($row['status']);
                    if ($statusLower !== 'en attente' && $statusLower !== 'pending') continue;

                    $user = $row['user'];
                    $avatar = $user ? strtoupper((($user['prenom'] ?? '')[0] ?? '') . (($user['nom'] ?? '')[0] ?? '')) : 'US';
                    $fullName = $user ? (($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')) : 'Utilisateur inconnu';
                ?>
                    <div class="request-card priority-medium">
                        <div class="request-header">
                            <div class="request-employee">
                                <div class="employee-avatar-small"><?php echo htmlspecialchars($avatar); ?></div>
                                <div>
                                    <strong style="color: var(--primary-color); font-size: 1.1rem;"><?php echo htmlspecialchars($fullName); ?></strong>
                                    <p style="color: #7f8c8d; font-size: 0.85rem; margin-top: 0.2rem;"><?php echo htmlspecialchars($user['poste'] ?? '') ?></p>
                                </div>
                            </div>
                            <span class="badge badge-pending">En attente</span>
                        </div>
                        <div class="request-info">
                            <div class="info-item">
                                <i class="fas fa-tag"></i>
                                <strong>Type:</strong> <?php echo htmlspecialchars($row['type']); ?>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-calendar"></i>
                                <strong>Du:</strong> <?php echo htmlspecialchars($row['startDate']); ?>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-calendar"></i>
                                <strong>Au:</strong> <?php echo htmlspecialchars($row['endDate']); ?>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-hourglass-half"></i>
                                <strong>Durée:</strong> <?php echo htmlspecialchars($row['validDays']); ?>
                            </div>
                        </div>
                        <p style="margin: 0.8rem 0; color: var(--text-dark);">
                            <strong>Motif:</strong> <?php echo htmlspecialchars($row['file'] ?? '—'); ?>
                        </p>
                        <div class="action-buttons" style="margin-top: 1rem;">
                            <button class="btn btn-primary btn-sm" onclick="openRequestDetails('<?php echo $row['_id']; ?>')">
                                <i class="fas fa-eye"></i> Détails
                            </button>
                            <?php if (mb_strtolower($row['status']) === 'en attente' || mb_strtolower($row['status']) === 'pending'): ?>
                                <button class="btn btn-success btn-sm btn-approve" data-id="<?php echo $row['_id']; ?>">
                                    <i class="fas fa-check"></i> Approuver
                                </button>
                                <button class="btn btn-danger btn-sm btn-reject" data-id="<?php echo $row['_id']; ?>">
                                    <i class="fas fa-times"></i> Refuser
                                </button>
                            <?php endif; ?>
                            <!-- زر الاختبار الجديد -->
                            <?php if (!empty($row['type'])): ?>
                                <button class="btn btn-info btn-sm btn-test" onclick="alert('Type: <?php echo htmlspecialchars($row['type']); ?>')">
                                    <i class="fas fa-flask"></i> Test
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

         


            <!-- TABLEAU DE TOUTES LES DEMANDES -->
            <div class="card">
                <h3 style="margin-bottom: 1rem; color: var(--primary-color);">Historique des demandes</h3>
                <div class="table-container">
                    <table id="demandeTable">
                        <thead>
                            <tr>
                                <th>Employé <i class="fas fa-sort"></i></th>
                                <th>Type <i class="fas fa-sort"></i></th>
                                <th>Date début <i class="fas fa-sort"></i></th>
                                <th>Date fin <i class="fas fa-sort"></i></th>
                                <th>Durée <i class="fas fa-sort"></i></th>
                                <th>Statut <i class="fas fa-sort"></i></th>
                                <th>Date demande <i class="fas fa-sort"></i></th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($demandeRows as $row):
                                $user = $row['user'];
                                $empName = $user ? (($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')) : 'Utilisateur inconnu';
                                $status = $row['status'] ?? '';
                                $statusLower = mb_strtolower($status);
                                $badgeClass = 'badge-pending';
                                if (strpos($statusLower, 'appr') !== false) $badgeClass = 'badge-approved';
                                if (strpos($statusLower, 'refus') !== false) $badgeClass = 'badge-rejected';
                            ?>
                                <tr data-id="<?php echo $row['_id']; ?>" data-status="<?php echo htmlspecialchars($statusLower); ?>">
                                    <td><strong><?php echo htmlspecialchars($empName); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['type']); ?></td>
                                    <td><?php echo htmlspecialchars($row['startDate']); ?></td>
                                    <td><?php echo htmlspecialchars($row['endDate']); ?></td>
                                    <td><strong><?php echo htmlspecialchars($row['validDays']); ?></strong></td>
                                    <td><span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($status); ?></span></td>
                                    <?php
                                    $dateDemande = '';
                                    if (isset($row['dateDemande'])) {
                                        // إذا كانت MongoDB\BSON\UTCDateTime
                                        if ($row['dateDemande'] instanceof MongoDB\BSON\UTCDateTime) {
                                            $dateDemande = $row['dateDemande']->toDateTime()->format('Y-m-d H:i:s');
                                        }
                                        // إذا كانت timestamp بالميلي ثانية
                                        elseif (is_numeric($row['dateDemande'])) {
                                            $dateDemande = date('Y-m-d H:i:s', $row['dateDemande'] / 1000);
                                        }
                                        // إذا كانت string
                                        else {
                                            $dateDemande = $row['dateDemande'];
                                        }
                                    } elseif (isset($row['created_at']) && $row['created_at'] instanceof MongoDB\BSON\UTCDateTime) {
                                        $dateDemande = $row['created_at']->toDateTime()->format('Y-m-d H:i:s');
                                    }
                                    ?>
                                    <td><?php echo htmlspecialchars($dateDemande); ?></td>

                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-sm btn-primary" onclick="openRequestDetails('<?php echo $row['_id']; ?>')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <?php if (mb_strtolower($row['status']) === 'en attente' || mb_strtolower($row['status']) === 'pending'): ?>
                                                <button class="btn btn-sm btn-success btn-approve" data-id="<?php echo $row['_id']; ?>"><i class="fas fa-check"></i></button>
                                                <button class="btn btn-sm btn-danger btn-reject" data-id="<?php echo $row['_id']; ?>"><i class="fas fa-times"></i></button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (count($demandeRows) === 0): ?>
                                <tr>
                                    <td colspan="8">Aucune demande trouvée.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- MODAL DÉTAILS DE LA DEMANDE -->
    <div class="modal" id="requestDetailsModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Détails de la demande de congé</h3>
                <button class="close-btn" onclick="closeRequestDetailsModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="detail-grid">
                <div class="detail-item">
                    <label>Employé</label>
                    <strong id="detailEmployee">—</strong>
                </div>
                <div class="detail-item">
                    <label>Poste</label>
                    <strong id="detailPosition">—</strong>
                </div>
                <div class="detail-item">
                    <label>Département</label>
                    <strong id="detailDepartment">—</strong>
                </div>
                <div class="detail-item">
                    <label>Email</label>
                    <strong id="detailEmail">—</strong>
                </div>
            </div>

            <div style="border-top: 2px solid var(--border-color); margin: 1.5rem 0; padding-top: 1.5rem;">
                <h4 style="color: var(--primary-color); margin-bottom: 1rem;">Informations sur la demande</h4>
                <div class="detail-grid">
                    <div class="detail-item">
                        <label>Type de congé</label>
                        <strong id="detailType">—</strong>
                    </div>
                    <div class="detail-item">
                        <label>Statut</label>
                        <strong><span class="badge badge-pending" id="detailStatus">—</span></strong>
                    </div>
                    <div class="detail-item">
                        <label>Date de début</label>
                        <strong id="detailStartDate">—</strong>
                    </div>
                    <div class="detail-item">
                        <label>Date de fin</label>
                        <strong id="detailEndDate">—</strong>
                    </div>
                    <div class="detail-item">
                        <label>Durée totale</label>
                        <strong id="detailDuration" style="color: var(--secondary-color);">—</strong>
                    </div>

                    <div class="detail-item">
                        <label>Date de la demande</label>
                        <strong id="detailRequestDate">—</strong>
                    </div>
                </div>
            </div>

            <div style="border-top: 2px solid var(--border-color); margin: 1.5rem 0; padding-top: 1.5rem;">
                <h4 style="color: var(--primary-color); margin-bottom: 1rem;">Solde de congés</h4>
                <div class="detail-grid">
                    <div class="detail-item">
                        <label>Solde actuel</label>
                        <strong id="detailCurrentBalance" style="color: var(--success-color);">—</strong>
                    </div>
                    <div class="detail-item">
                        <label>Après validation</label>
                        <strong id="detailAfterBalance" style="color: var(--warning-color);">—</strong>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Motif / fichier</label>
                <textarea id="detailReason" readonly style="background: var(--bg-light); min-height: 80px;">—</textarea>
            </div>

            <!-- NEW: Edit Duration Section -->
            <div class="form-group" id="editDurationSection" style="display: none;">
                <label>Modifier la durée <span style="color: var(--warning-color);">(optionnel)</span></label>
                <input type="number" id="editDuration" min="1" placeholder="Laisser vide pour garder la durée originale">
                <small>Entrez une nouvelle durée si vous souhaitez la modifier</small>
            </div>

            <div class="form-group" id="durationReasonSection" style="display: none;">
                <label>Raison de modification de durée *</label>
                <textarea id="durationEditReason" placeholder="Expliquez pourquoi vous modifiez la durée..." required></textarea>
                <small>Obligatoire si vous modifiez la durée</small>
            </div>

            <div class="form-group" id="commentSection" style="display: none;">
                <label>Commentaire de décision *</label>
                <textarea id="decisionComment" placeholder="Ajoutez un commentaire expliquant votre décision..." required></textarea>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeRequestDetailsModal()">
                    <i class="fas fa-times"></i>
                    Fermer
                </button>
                <button type="button" class="btn btn-danger" onclick="showCommentSection('reject')" id="rejectBtn">
                    <i class="fas fa-times"></i>
                    Refuser
                </button>
                <button type="button" class="btn btn-success" onclick="showCommentSection('approve')" id="approveBtn">
                    <i class="fas fa-check"></i>
                    Approuver
                </button>
            </div>
        </div>
    </div>
    <script>
        // تحويل PHP data لشي structure JS صغيرة للاستعمال فالـmodal و الـactions
        const demandes = {};
        <?php foreach ($demandeRows as $r):
            $user = $r['user'];
            $empName = $user ? (($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')) : 'Utilisateur inconnu';
            $email = $user['email'] ?? ($user['mail'] ?? '');
            $poste = $user['poste'] ?? '';
            $solde = isset($user['solde']) ? $user['solde'] : '';
            $id = $r['_id'];
        ?>
            demandes["<?php echo $id; ?>"] = {
                id: "<?php echo $id; ?>",
                employee: "<?php echo htmlspecialchars($empName, ENT_QUOTES); ?>",
                position: "<?php echo htmlspecialchars($poste, ENT_QUOTES); ?>",
                department: "<?php echo htmlspecialchars($user['departement'] ?? '', ENT_QUOTES); ?>",
                email: "<?php echo htmlspecialchars($email, ENT_QUOTES); ?>",
                type: "<?php echo htmlspecialchars($r['type'], ENT_QUOTES); ?>",
                status: "<?php echo htmlspecialchars($r['status'], ENT_QUOTES); ?>",
                startDate: "<?php echo htmlspecialchars($r['startDate'], ENT_QUOTES); ?>",
                endDate: "<?php echo htmlspecialchars($r['endDate'], ENT_QUOTES); ?>",
                duration: "<?php echo htmlspecialchars($r['validDays'], ENT_QUOTES); ?>",
                original_duration: "<?php echo htmlspecialchars($r['original_duration'] ?? '', ENT_QUOTES); ?>",
                duration_edited: <?php echo isset($r['duration_edited_by_rh']) && $r['duration_edited_by_rh'] ? 'true' : 'false'; ?>,
                duration_edit_reason: "<?php echo htmlspecialchars($r['duration_edit_reason'] ?? '', ENT_QUOTES); ?>",
                requestDate: "<?php echo htmlspecialchars($r['dateDemande'], ENT_QUOTES); ?>",
                motif: "<?php echo htmlspecialchars($r['motif'] ?? '', ENT_QUOTES); ?>",
                file: "<?php echo htmlspecialchars($r['file'] ?? '', ENT_QUOTES); ?>",
                reason: "<?php echo htmlspecialchars($r['file'] ?? '', ENT_QUOTES); ?>",
                user_solde: "<?php echo htmlspecialchars($solde, ENT_QUOTES); ?>"
            };
        <?php endforeach; ?>

        let currentRequestId = null;
        let currentAction = null;

        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        function showNotification(type, title, message) {
            const notification = document.getElementById('notification');
            const notificationTitle = document.getElementById('notificationTitle');
            const notificationMessage = document.getElementById('notificationMessage');
            const icon = notification.querySelector('.notification-icon');

            notification.className = 'notification ' + type;
            notificationTitle.textContent = title;
            notificationMessage.textContent = message;

            if (type === 'success') {
                icon.className = 'notification-icon fas fa-check-circle';
            } else if (type === 'error') {
                icon.className = 'notification-icon fas fa-times-circle';
            } else if (type === 'warning') {
                icon.className = 'notification-icon fas fa-exclamation-triangle';
            }

            notification.classList.add('active');
            setTimeout(() => notification.classList.remove('active'), 3500);
        }

        function openRequestDetails(requestId) {
            currentRequestId = requestId;
            const data = demandes[requestId];
            if (!data) return;

            document.getElementById('detailEmployee').textContent = data.employee;
            document.getElementById('detailPosition').textContent = data.position;
            document.getElementById('detailDepartment').textContent = data.department;
            document.getElementById('detailEmail').textContent = data.email;
            document.getElementById('detailType').textContent = data.type;
            const statusBadge = document.getElementById('detailStatus');
            statusBadge.textContent = data.status;
            statusBadge.className = 'badge ' + (data.status.toLowerCase().includes('attente') ? 'badge-pending' : data.status.toLowerCase().includes('appr') ? 'badge-approved' : 'badge-rejected');

            document.getElementById('detailStartDate').textContent = data.startDate;
            document.getElementById('detailEndDate').textContent = data.endDate;

            // Show duration with edit info if RH modified it
            let durationText = data.duration;
            if (data.duration_edited && data.original_duration) {
                durationText = data.original_duration + ' → ' + data.duration + ' jours (MODIFIÉ PAR RH)';
            }
            document.getElementById('detailDuration').textContent = durationText;

            document.getElementById('detailRequestDate').textContent = data.requestDate;
            document.getElementById('detailReason').value = data.reason || '—';

            // Show edit reason if RH modified duration
            // Show edit reason if RH modified duration
            const editReasonContainer = document.getElementById('editReasonContainer');
            const editReasonElement = document.getElementById('detailEditReason');
            if (editReasonContainer && editReasonElement) {
                if (data.duration_edited && data.duration_edit_reason) {
                    editReasonContainer.style.display = 'block';
                    editReasonElement.textContent = data.duration_edit_reason;
                } else {
                    editReasonContainer.style.display = 'none';
                }
            }

            document.getElementById('detailCurrentBalance').textContent = (data.user_solde !== '') ? data.user_solde + ' jours' : '—';
            // estimate after balance if possible
            const daysMatch = data.duration.match(/\d+/);
            const days = daysMatch ? parseInt(daysMatch[0], 10) : 0;
            if (data.user_solde !== '') {
                const after = parseFloat(data.user_solde) - days;
                document.getElementById('detailAfterBalance').textContent = (after >= 0 ? after : after) + ' jours';
            } else {
                document.getElementById('detailAfterBalance').textContent = '—';
            }

            // Reset all decision sections
            document.getElementById('commentSection').style.display = 'none';
            document.getElementById('decisionComment').value = '';

            const editDurationSection = document.getElementById('editDurationSection');
            const durationReasonSection = document.getElementById('durationReasonSection');
            const editDuration = document.getElementById('editDuration');
            const durationEditReason = document.getElementById('durationEditReason');

            if (editDurationSection) editDurationSection.style.display = 'none';
            if (durationReasonSection) durationReasonSection.style.display = 'none';
            if (editDuration) editDuration.value = '';
            if (durationEditReason) durationEditReason.value = '';

            // buttons
            const approveBtn = document.getElementById('approveBtn');
            const rejectBtn = document.getElementById('rejectBtn');
            if (data.status.toLowerCase().includes('attente') || data.status.toLowerCase().includes('pending')) {
                approveBtn.style.display = 'inline-flex';
                rejectBtn.style.display = 'inline-flex';
            } else {
                approveBtn.style.display = 'none';
                rejectBtn.style.display = 'none';
            }

            document.getElementById('requestDetailsModal').classList.add('active');
        }

        function closeRequestDetailsModal() {
            document.getElementById('requestDetailsModal').classList.remove('active');
            document.getElementById('commentSection').style.display = 'none';
            document.getElementById('editDurationSection').style.display = 'none';
            document.getElementById('durationReasonSection').style.display = 'none';
            document.getElementById('decisionComment').value = '';
            document.getElementById('editDuration').value = '';
            document.getElementById('durationEditReason').value = '';
            currentRequestId = null;
            currentAction = null;
        }

        function showCommentSection(action) {
            currentAction = action;
            const commentSection = document.getElementById('commentSection');
            const commentField = document.getElementById('decisionComment');
            const editDurationSection = document.getElementById('editDurationSection');
            const durationReasonSection = document.getElementById('durationReasonSection');
            const editDurationField = document.getElementById('editDuration');
            const durationReasonField = document.getElementById('durationEditReason');

            // Show sections
            commentSection.style.display = 'block';
            editDurationSection.style.display = 'block';
            commentField.focus();

            const approveBtn = document.getElementById('approveBtn');
            const rejectBtn = document.getElementById('rejectBtn');

            if (action === 'approve') {
                approveBtn.textContent = "Confirmer l'approbation";
                approveBtn.onclick = function() {
                    confirmDecision('approve');
                };
                rejectBtn.style.display = 'none';
            } else {
                rejectBtn.textContent = 'Confirmer le refus';
                rejectBtn.onclick = function() {
                    confirmDecision('reject');
                };
                approveBtn.style.display = 'none';
            }

            // Listen for duration changes
            editDurationField.addEventListener('input', function() {
                if (this.value && this.value.trim() !== '') {
                    durationReasonSection.style.display = 'block';
                    durationReasonField.required = true;
                } else {
                    durationReasonSection.style.display = 'none';
                    durationReasonField.required = false;
                    durationReasonField.value = '';
                }
            });
        }

        // AJAX update to backend (update_status.php)
        async function sendUpdate(demandeId, action, comment = '', newDuration = '', durationReason = '') {
            try {
                const res = await fetch('../../backend/update_solde.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        demande_id: demandeId,
                        action,
                        comment,
                        new_duration: newDuration,
                        duration_reason: durationReason
                    })
                });
                const json = await res.json();
                return json;
            } catch (err) {
                console.error(err);
                return {
                    success: false,
                    error: err.message
                };
            }
        }

        async function confirmDecision(action) {
            const comment = document.getElementById('decisionComment').value.trim();
            const newDuration = document.getElementById('editDuration').value.trim();
            const durationReason = document.getElementById('durationEditReason').value.trim();

            // Validate comment
            if (action === 'reject' && comment.length === 0) {
                showNotification('error', 'Erreur', 'Veuillez ajouter un commentaire pour justifier le refus.');
                return;
            }

            // Validate duration edit reason if duration was changed
            if (newDuration && newDuration !== '' && durationReason.length < 10) {
                showNotification('error', 'Erreur', 'La raison de modification de durée doit contenir au moins 10 caractères.');
                return;
            }

            if (!currentRequestId) return;
            showNotification('warning', 'Traitement...', 'Veuillez patienter...');
            const result = await sendUpdate(currentRequestId, action, comment, newDuration, durationReason);

            if (result.success) {
                showNotification('success', action === 'approve' ? 'Demand approuvée' : 'Demande refusée', result.message || '');
                // تحديث الواجهة محلياً: تغيير الـbadge و إخفاء الأزرار
                const row = document.querySelector('tr[data-id="' + currentRequestId + '"]');
                if (row) {
                    const badge = row.querySelector('.badge');
                    if (badge) {
                        badge.textContent = (action === 'approve') ? 'Approuvée' : 'Refusée';
                        badge.className = 'badge ' + (action === 'approve' ? 'badge-approved' : 'badge-rejected');
                    }
                    // hide action buttons
                    row.querySelectorAll('.btn-approve, .btn-reject').forEach(b => b.remove());
                }
                // remove card in "en attente" section if present
                document.querySelectorAll('.btn-approve[data-id="' + currentRequestId + '"], .btn-reject[data-id="' + currentRequestId + '"]').forEach(b => b.remove());
                // closeRequestDetailsModal();
                window.location.reload();
            } else {
                showNotification('error', 'Erreur', result.error || 'Erreur serveur');
            }
        }

        // direct approve from card or table (without modal comment)
        document.addEventListener('click', async function(e) {
            if (e.target.matches('.btn-approve') || e.target.closest('.btn-approve')) {
                const btn = e.target.closest('.btn-approve');
                const id = btn.getAttribute('data-id');
                if (!confirm('Êtes-vous sûr de vouloir approuver cette demande ?')) return;
                showNotification('warning', 'Traitement', 'Envoi de la décision...');
                const result = await sendUpdate(id, 'approve', '');
                if (result.success) {
                    showNotification('success', 'Approuvée', 'Demande approuvée');
                    windows.locale.href = "Validation-des-Demandes.php";
                    // update UI
                    const row = document.querySelector('tr[data-id="' + id + '"]');
                    if (row) {
                        const badge = row.querySelector('.badge');
                        if (badge) {
                            badge.textContent = 'Approuvée';
                            badge.className = 'badge badge-approved';
                        }
                        row.querySelectorAll('.btn-approve, .btn-reject').forEach(b => b.remove());
                    }
                    // remove card buttons
                    document.querySelectorAll('.btn-approve[data-id="' + id + '"], .btn-reject[data-id="' + id + '"]').forEach(b => b.remove());
                } else {
                    showNotification('error', 'Erreur', result.error || 'Impossible de mettre à jour');
                }
            }

            if (e.target.matches('.btn-reject') || e.target.closest('.btn-reject')) {
                const btn = e.target.closest('.btn-reject');
                const id = btn.getAttribute('data-id');
                // open modal then show comment section
                openRequestDetails(id);
                setTimeout(() => {
                    showCommentSection('reject');
                }, 250);
            }
        });

        // search filter
        document.getElementById('searchRequest').addEventListener('input', function(e) {
            const term = e.target.value.toLowerCase();
            document.querySelectorAll('#demandeTable tbody tr').forEach(r => {
                r.style.display = r.innerText.toLowerCase().includes(term) ? '' : 'none';
            });
        });

        document.getElementById('filterStatus').addEventListener('change', function(e) {
            const val = e.target.value.toLowerCase();
            document.querySelectorAll('#demandeTable tbody tr').forEach(r => {
                if (!val) {
                    r.style.display = '';
                    return;
                }
                const st = (r.getAttribute('data-status') || '').toLowerCase();
                r.style.display = st.includes(val) ? '' : 'none';
            });
        });

        // close modal when click outside
        window.addEventListener('click', function(e) {
            if (e.target.classList && e.target.classList.contains('modal')) {
                e.target.classList.remove('active');
            }
        });

        // table sorting (kept simple from original)
        document.querySelectorAll('th').forEach((header, index) => {
            header.addEventListener('click', function() {
                const table = this.closest('table');
                const tbody = table.querySelector('tbody');
                const rows = Array.from(tbody.querySelectorAll('tr'));
                const isAscending = this.classList.contains('sort-asc');
                table.querySelectorAll('th').forEach(th => th.classList.remove('sort-asc', 'sort-desc'));
                this.classList.add(isAscending ? 'sort-desc' : 'sort-asc');

                rows.sort((a, b) => {
                    const aValue = (a.cells[index] && a.cells[index].textContent.trim()) || '';
                    const bValue = (b.cells[index] && b.cells[index].textContent.trim()) || '';
                    return isAscending ? bValue.localeCompare(aValue, 'fr', {
                        numeric: true
                    }) : aValue.localeCompare(bValue, 'fr', {
                        numeric: true
                    });
                });
                rows.forEach(r => tbody.appendChild(r));
            });
        });
    </script>
</body>

</html>