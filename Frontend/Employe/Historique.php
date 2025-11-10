<?php
session_start();
use MongoDB\BSON\ObjectId;

if(!$_SESSION['_id']){
    header("location:../login.php");
    exit;
}

require("../../backend/connection.php");

// Récupérer info utilisateur
$collectionUsers = $db->users;
$id = new ObjectId($_SESSION['_id']);
$user = $collectionUsers->findOne(['_id'=>$id]);

// Récupérer toutes les demandes de l'utilisateur
$cursor = $db->Demande->find(["user_id" => $id]);
$demandes = iterator_to_array($cursor);
$hasPending = false;
foreach ($demandes as $demande) {
    if ($demande['status'] === 'en attente') {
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
<title>Historique</title>
<link rel="icon" href="../../image/ofppt-logo.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="css/Historique.css">
<style>
/* إضافة بعض الأنماط الأساسية للـ modal والفلاتر */
.modal { display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); align-items:center; justify-content:center; z-index:1000; }
.modal.active { display:flex; }
.modal-content { background:#fff; padding:2rem; border-radius:8px; max-width:600px; width:90%; max-height:90vh; overflow-y:auto; }
.modal-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem; }
.modal-header h3 { color:#2c3e50; font-size:1.5rem; }
.close-btn { background:none; border:none; font-size:1.5rem; cursor:pointer; color:#7f8c8d; }
.close-btn:hover { color:#e74c3c; }
.detail-row { display:flex; justify-content:space-between; padding:0.5rem 0; border-bottom:1px solid #ecf0f1; }
.detail-row:last-child { border-bottom:none; }
.detail-label { font-weight:600; color:#2c3e50; }
.detail-value { color:#7f8c8d; text-align:right; }
.badge-approved { color:#27ae60; font-weight:600; }
.badge-pending { color:#f39c12; font-weight:600; }
.badge-rejected { color:#e74c3c; font-weight:600; }
.badge-cancelled { color:#7f8c8d; font-weight:600; }
</style>
</head>
<body>
<header class="header">
    <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
    <h1><img class="img-header" src="../../image/ofppt-logo.png" alt="">Gestion des Congés</h1>
    <div class="header-right">
        <div class="user-info">
            <div class="user-avatar"><i class="fas fa-user"></i></div>
            <span class="user-name"><?php echo $user['nom'].' '.$user['prenom']; ?></span>
        </div>
    </div>
</header>

<div class="container">
    <aside class="sidebar" id="sidebar">
        <nav>
            <a href="dashboard-employe.php"><i class="fas fa-chart-line"></i> Tableau de bord</a>
            <?php if ($hasPending): ?>
                <a href="#" style="color: gray; pointer-events: none;">
                    <i class="fa-solid fa-ban"></i> Demande en attente
                </a>
            <?php else: ?>
                <a href="Nouvelle_demande.php">
                    <i class="fa-solid fa-plus"></i> Nouvelle demande
                </a>
            <?php endif; ?>
            <a href="Historique.php" class="active"><i class="fas fa-history"></i> Historique</a>
        </nav>
        <div class="logout-section">
            <nav><a href="../../backend/logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></nav>
        </div>
    </aside>

    <main class="main-content">
        <div class="section-header">
            <h2>Historique des demandes</h2>
            <p>Consultez l'ensemble de vos demandes de congés</p>
        </div>

        <div class="filter-bar">
            <div class="filter-group">
                <label for="statusFilter"><i class="fas fa-filter"></i> Statut:</label>
                <select id="statusFilter" onchange="filterTable()">
                    <option value="">Tous</option>
                    <option value="approved">Approuvé</option>
                    <option value="en attente">En attente</option>
                    <option value="rejected">Refusé</option>
                    <option value="cancelled">Annulé</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="typeFilter"><i class="fas fa-tag"></i> Type:</label>
                <select id="typeFilter" name="type" onchange="filterTable()" required>
                    <option value="">Sélectionnez un type de congé</option>
                    <option value="annual">Congé Annuel</option>
                    <option value="sick">Congé Maladie</option>
                    <option value="maternity">Congé Maternité</option>
                    <option value="paternity">Congé Paternité</option>
                    <option value="training">Congé Formation</option>
                    <option value="unp aid">Congé Sans Solde</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="yearFilter"><i class="fas fa-calendar"></i> Année:</label>
                <select id="yearFilter" onchange="filterTable()">
                    <option value="">Toutes</option>
                    <?php
                        $years = array_map(function($d){ return date("Y", strtotime($d['startDate'])); }, $demandes);
                        $years = array_unique($years);
                        rsort($years);
                        foreach($years as $y){
                            echo "<option value='$y'>$y</option>";
                        }
                    ?>
                </select>
            </div>
        </div>

        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
                <h3><i class="fas fa-list"></i> Liste complète</h3>
                <?php if ($hasPending): ?>
                    <button class="button-nouvelle" style="background: #ccc; cursor: not-allowed;" disabled>
                        <i class="fas fa-ban"></i> Demande en attente
                    </button>
                <?php else: ?>
                    <button class="button-nouvelle" onclick="window.location.href='Nouvelle_demande.php'">
                        <i class="fas fa-plus"></i> Nouvelle demande
                    </button>
                <?php endif; ?>            </div>
            <div class="table-container">
                <table id="historyTable">
                    <thead>
                        <tr>
                            <th>Réf.</th>
                            <th>Type de congé</th>
                            <th>Date de début</th>
                            <th>Date de fin</th>
                            <th>Durée</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="historyTableBody"></tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<div class="modal" id="detailsModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-info-circle"></i> Détails de la demande</h3>
            <button class="close-btn" onclick="closeModal()">&times;</button>
        </div>
        <div id="modalBody"></div>
    </div>
</div>

<script>
const demandes = <?php echo json_encode($demandes); ?>;
const tbody = document.getElementById('historyTableBody');

// Afficher toutes les demandes
function displayTable(data){
    tbody.innerHTML = '';
    data.forEach(d => {
        tbody.innerHTML += `
        <tr data-status="${d.status}" data-type="${d.type}">
            <td><strong>#${d._id.$oid}</strong></td>
            <td>${d.type}</td>
            <td>${d.startDate}</td>
            <td>${d.endDate}</td>
            <td>${d.validDays} jours</td>
            <td><span class="badge badge-${d.status}">${d.status.charAt(0).toUpperCase()+d.status.slice(1)}</span></td>
            <td><button class="btn btn-sm btn-primary" onclick="viewDetails('${d._id.$oid}')"><i class="fas fa-eye"></i> Détails</button></td>
        </tr>`;
    });
}
displayTable(demandes);

// Filtrer le tableau
function filterTable(){
    const status = document.getElementById('statusFilter').value;
    const type = document.getElementById('typeFilter').value;
    const year = document.getElementById('yearFilter').value;

    const filtered = demandes.filter(d => {
        let match = true;
        if(status && d.status !== status) match=false;
        if(type && d.type !== type) match=false;
        if(year && new Date(d.startDate).getFullYear().toString() !== year) match=false;
        return match;
    });
    displayTable(filtered);
}

// Modal détails
function viewDetails(id){
    const demande = demandes.find(d => d._id.$oid === id);
    const body = document.getElementById('modalBody');
    body.innerHTML = `
        <div class="detail-row"><span class="detail-label">Référence:</span><span class="detail-value">#${demande._id.$oid}</span></div>
        <div class="detail-row"><span class="detail-label">Type de congé:</span><span class="detail-value">${demande.type}</span></div>
        <div class="detail-row"><span class="detail-label">Date début:</span><span class="detail-value">${demande.startDate}</span></div>
        <div class="detail-row"><span class="detail-label">Date fin:</span><span class="detail-value">${demande.endDate}</span></div>
        <div class="detail-row"><span class="detail-label">Durée:</span><span class="detail-value">${demande.validDays} jours</span></div>
        <div class="detail-row"><span class="detail-label">Statut:</span><span class="detail-value">${demande.status}</span></div>
        <div class="detail-row"><span class="detail-label">Commentaires:</span><span class="detail-value">${demande.comment || '-'}</span></div>
    `;
    document.getElementById('detailsModal').classList.add('active');
}

function closeModal(){
    document.getElementById('detailsModal').classList.remove('active');
}

// Toggle sidebar
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('active');
}
</script>
</body>
</html>
