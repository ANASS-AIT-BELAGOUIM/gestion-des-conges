<?php
session_start();

use MongoDB\BSON\ObjectId;

if (!$_SESSION['_id']) {
    header("location:../login.php");
    exit;
}
require("../../backend/connection.php");
$collection = $db->users;
$id = new ObjectId($_SESSION['_id']);
$findeOne = $collection->findOne(['_id' => $id]);
$cursor = $db->Demande->find(["user_id" => $id]);
$finde = iterator_to_array($cursor);
// Convert MongoDB documents to array with proper field handling
$demandesArray = [];
foreach ($finde as $demande) {
    $demandesArray[] = [
        '_id' => ['$oid' => (string)$demande['_id']],
        'user_id' => (string)$demande['user_id'],
        'type' => $demande['type'] ?? '',
        'startDate' => $demande['startDate'] ?? '',
        'endDate' => $demande['endDate'] ?? '',
        'validDays' => $demande['validDays'] ?? 0,
        'original_duration' => $demande['original_duration'] ?? null,
        'duration_edited_by_rh' => $demande['duration_edited_by_rh'] ?? false,
        'duration_edit_reason' => $demande['duration_edit_reason'] ?? '',
        'status' => $demande['status'] ?? '',
        'motif' => $demande['motif'] ?? '',
        'file' => $demande['file'] ?? ''
    ];
}
// verifie demande en attend
$hasPending = false;
foreach ($finde as $demande) {
    if ($demande['status'] === 'en attente') {
        $hasPending = true;
        break;
    }
}
$todayMonth = date("Y-m");  // YYYY-MM
$todayDay = date("j");       // nhar dyal chhar, 1..31

// Ghir ila nhar akhir dyal chhar
$lastDay = date("t"); // "t" kat3tik nhar akhir dyal chhar courant

if ($todayDay == $lastDay) {
    // Parcourir tous les employés
    $cursor = $users->find();
    foreach ($cursor as $user) {
        if (!isset($user['lastIncrementMonth']) || $user['lastIncrementMonth'] !== $todayMonth) {
            // Ajouter 1.5 jours
            $newBalance = $user['solde'] + 1.5;

            // Mettre à jour user
            $users->updateOne(
                ['_id' => $user['_id']],
                ['$set' => ['solde' => $newBalance, 'lastIncrementMonth' => $todayMonth]]
            );
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Employé</title>
    <link rel="icon" href="../../image/ofppt-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/dashboard-employe.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
            --info-color: #9b59b6;
            --bg-light: #ecf0f1;
            --text-dark: #2c3e50;
            --border-color: #bdc3c7;
            --shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideDown 0.3s;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--border-color);
        }

        .modal-header h3 {
            color: var(--primary-color);
            font-size: 1.5rem;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #7f8c8d;
        }

        .close-btn:hover {
            color: var(--danger-color);
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 0;
            border-bottom: 1px solid var(--bg-light);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: var(--text-dark);
        }

        .detail-value {
            color: #7f8c8d;
            text-align: right;
        }
    </style>
</head>

<body>
    <header class="header">
        <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h1><img class="img-header" src="../../image/ofppt-logo.png" alt="">Gestion des Congés</h1>
        <div class="header-right">
            <div class="user-info">
                <div class="user-avatar"><i class="fas fa-user"></i></div>
                <span class="user-name"><?php echo $findeOne["nom"] . ' ' . $findeOne['prenom'] ?></span>
            </div>
        </div>
    </header>

    <div class="container">
        <aside class="sidebar" id="sidebar">
            <nav>
                <a href="dashboard-employe.php" class="active">
                    <i class="fas fa-chart-line"></i> Tableau de bord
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

                <a href="Historique.php">
                    <i class="fas fa-history"></i> Historique
                </a>
            </nav>

            <div class="logout-section">
                <nav><a href="../../backend/logout.php" onclick="logout()"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></nav>
            </div>
        </aside>

        <main class="main-content">
            <section id="dashboard" class="section active">
                <div class="section-header">
                    <h2>Tableau de bord</h2>
                    <p>Vue d'ensemble de vos congés</p>
                </div>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon blue"><i class="fas fa-calendar-check"></i></div>
                        <div class="stat-info">
                            <h3><?php echo $findeOne['solde'] ?></h3>
                            <p>Solde total (jours)</p>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h3 style="color: var(--primary-color);">Demandes récentes</h3>
                        <?php if ($hasPending): ?>
                            <button class="button-nouvelle" style="background: #ccc; cursor: not-allowed;" disabled>
                                <i class="fas fa-ban"></i> Demande en attente
                            </button>
                        <?php else: ?>
                            <button class="button-nouvelle" onclick="window.location.href='Nouvelle_demande.php'">
                                <i class="fas fa-plus"></i> Nouvelle demande
                            </button>
                        <?php endif; ?>

                    </div>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Type de congé</th>
                                    <th>Date</th>
                                    <th>Durée</th>
                                    <th>Statut</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="recentRequestsBody"></tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <div class="modal" id="detailsModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-info-circle" style="margin-right:8px;"></i>Détails de la demande</h3>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <div id="modalBody"></div>

        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        var data = <?php echo json_encode($demandesArray); ?>;
        const tbody = document.getElementById('recentRequestsBody');
        tbody.innerHTML = '';

        data.forEach(demande => {
            tbody.innerHTML += `
        <tr>
            <td>${demande.type}</td>
            <td>${demande.startDate} - ${demande.endDate}</td>
            <td>${demande.validDays}</td>
            <td>${demande.status}</td>
            <td>
                <button class="btn button-nouvelle btn-sm" onclick='viewDetails(${JSON.stringify(demande).replace(/'/g,"\\'")})'>
                    <i class="fas fa-eye"></i> Détails
                </button>
            </td>
        </tr>
    `;
        });

        function downloadRequest(demande) {
            const user = <?php echo json_encode($findeOne); ?>;
            const destinataire = {
                nom: "Monsieur le Directeur",
                adresse: "Adresse du destinataire",
                ville: "Ville"
            };
            downloadLeaveLetter(demande, user, destinataire);
        }


        function viewDetails(demande) {
            const modal = document.getElementById('detailsModal');
            const body = document.getElementById('modalBody');

            // Check if duration was edited by RH
            const durationEdited = demande.duration_edited_by_rh || false;
            const originalDuration = demande.original_duration || '';
            const durationEditReason = demande.duration_edit_reason || '';

            // Build duration display
            let durationDisplay = demande.validDays;
            if (durationEdited && originalDuration) {
                durationDisplay = `${originalDuration} → ${demande.validDays} <span style="color: var(--warning-color); font-weight: bold;">(Modifié par RH)</span>`;
            }

            body.innerHTML = `
        <div class="detail-row"><span class="detail-label">Type:</span><span class="detail-value">${demande.type}</span></div>
        <div class="detail-row"><span class="detail-label">Date début:</span><span class="detail-value">${demande.startDate}</span></div>
        <div class="detail-row"><span class="detail-label">Date fin:</span><span class="detail-value">${demande.endDate}</span></div>
        <div class="detail-row"><span class="detail-label">Durée:</span><span class="detail-value">${durationDisplay}</span></div>
        ${durationEdited && durationEditReason ? `
            <div style="margin: 15px 0; padding: 12px; background: #fff3cd; border-left: 4px solid #ffc107; border-radius: 4px;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                    <i class="fas fa-exclamation-triangle" style="color: #856404;"></i>
                    <strong style="color: #856404;">Durée modifiée par le RH</strong>
                </div>
                <p style="margin: 0; color: #856404; font-size: 0.95rem; line-height: 1.5;">
                    <strong>Raison:</strong> ${durationEditReason}
                </p>
            </div>
        ` : ''}
        <div class="detail-row"><span class="detail-label">Statut:</span><span class="detail-value">${demande.status}</span></div>
        <div style="display:flex; justify-content:flex-end; gap:1rem; margin-top:2rem;">
        ${demande.status=='en attente'?`<button onclick='editRequest(${JSON.stringify(demande).replace(/'/g,"\\'")})' style="background:#27ae60; color:white; border:none; padding:0.7rem 1.2rem; border-radius:6px; cursor:pointer; font-weight:600;">
                <i class="fas fa-edit" style="margin-right:5px;"></i> Modifier
            </button>
            <button onclick='deleteRequest("${demande._id.$oid}")' style="background:#e74c3c; color:white; border:none; padding:0.7rem 1.2rem; border-radius:6px; cursor:pointer; font-weight:600;">
                <i class="fas fa-trash-alt" style="margin-right:5px;"></i> Supprimer
            </button>`:''}
            <button onclick='downloadRequest(${JSON.stringify(demande).replace(/'/g,"\\'")})' 
                style="background:#2980b9; color:white; border:none; padding:0.7rem 1.2rem; border-radius:6px; cursor:pointer; font-weight:600;">
                <i class="fas fa-download" style="margin-right:5px;"></i> Download
            </button>
        </div>
    `;
            modal.classList.add('active');
        }

        function closeModal() {
            document.getElementById('detailsModal').classList.remove('active');
        }

        // --- حذف الطلب ---
        function deleteRequest(id) {
            if (confirm("Voulez-vous vraiment supprimer cette demande ?")) {
                fetch('../../backend/delete_request.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: 'id=' + id
                    })
                    .then(res => res.text())
                    .then(data => {
                        alert(data);
                        location.reload();
                    })
                    .catch(err => console.error(err));
            }
            closeModal();
        }

        // --- تعديل الطلب ---
        function editRequest(demande) {
            const modal = document.getElementById('detailsModal');
            const body = document.getElementById('modalBody');
            const status = demande.status;
            let validDays = 0;

            body.innerHTML = `
        <h3 style="margin-bottom:1rem;">Modifier la demande</h3>
        <form id="editForm">
            <input type="hidden" name="id" value="${demande._id.$oid}">
            
            <div class="detail-row">
                <label>Type :</label>
                <select id="leaveType" name="type" style="width:60%;" ${status=="en attente" ? "required" : "disabled"}>
                    <option value="">Sélectionnez un type de congé</option>
                    <option value="annual" ${demande.type=="annual" ? "selected" : ""}>Congé Annuel</option>
                    <option value="sick" ${demande.type=="sick" ? "selected" : ""}>Congé Maladie</option>
                    <option value="maternity" ${demande.type=="maternity" ? "selected" : ""}>Congé Maternité</option>
                    <option value="paternity" ${demande.type=="paternity" ? "selected" : ""}>Congé Paternité</option>
                    <option value="training" ${demande.type=="training" ? "selected" : ""}>Congé Formation</option>
                    <option value="unpaid" ${demande.type=="unpaid" ? "selected" : ""}>Congé Sans Solde</option>
                </select>
            </div>

            <div class="detail-row">
                <label>Date début :</label>
                <input type="date" name="startDate" id="startDate" value="${demande.startDate}" ${status=="en attente" ? "required" : "readonly"} style="width:60%;">
            </div>

            <div class="detail-row">
                <label>Date fin :</label>
                <input type="date" name="endDate" id="endDate" value="${demande.endDate}" ${status=="en attente" ? "required" : "readonly"} style="width:60%;">
            </div>

            <div class="detail-row">
                <label>Durée :</label>
                <input type="text" name="validDays" id="validDaysInput" value="${demande.validDays}" readonly style="width:60%;">
            </div>

            <div class="detail-row">
                <label>Statut :</label>
                <input type="text" name="status" value="${demande.status}" readonly style="width:60%;">
            </div>

            <div style="display:flex; justify-content: flex-end; gap:1rem; margin-top:2rem;">
                <button type="button" onclick="closeModal()" style="background:#7f8c8d; color:white; border:none; padding:0.7rem 1.2rem; border-radius:6px; cursor:pointer;">Annuler</button>
                <button type="submit" style="background:#27ae60; color:white; border:none; padding:0.7rem 1.2rem; border-radius:6px; cursor:pointer;">Enregistrer</button>
            </div>
        </form>
    `;


            modal.classList.add('active');

            // --- حساب المدة تلقائياً
            const startInput = document.getElementById('startDate');
            const endInput = document.getElementById('endDate');
            const resultInput = document.getElementById('validDaysInput');

            startInput.addEventListener('change', calculateDuration);
            endInput.addEventListener('change', calculateDuration);

            async function calculateDuration() {
                const startDate = new Date(startInput.value);
                const endDate = new Date(endInput.value);

                if (!startDate || !endDate || endDate < startDate) {
                    resultInput.value = 'Dates invalides';
                    validDays = 0;
                    return;
                }

                const res = await fetch('../../backend/get_holidays.php');
                const holidays = await res.json(); // ["2025-01-01", ...]

                let days = 0;
                for (let d = new Date(startDate); d <= endDate; d.setDate(d.getDate() + 1)) {
                    const dayOfWeek = d.getDay();
                    const iso = d.toISOString().substring(0, 10);
                    if (dayOfWeek !== 0 && dayOfWeek !== 6 && !holidays.includes(iso)) {
                        days++;
                    }
                }

                const solde = <?php echo $findeOne['solde']; ?>;

                if (days > solde) {
                    resultInput.value = 'Solde insuffisant !';
                    validDays = 0;
                } else {
                    resultInput.value = days + ' jour' + (days > 1 ? 's' : '');
                    validDays = days;
                }
            }

            // --- إرسال التعديلات
            document.getElementById('editForm').addEventListener('submit', function(e) {
                e.preventDefault();
                if (validDays === 0 && status == "en attente") {
                    alert('Impossible de modifier : solde insuffisant !');
                    return;
                }
                const formData = new FormData(this);
                formData.set('validDays', validDays);

                fetch('../../backend/update_request.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(res => res.text())
                    .then(data => {
                        alert(data);
                        location.reload();
                    })
                    .catch(err => console.error(err));
            });
        }

        function downloadRequest(demande) {
            const user = <?php echo json_encode([
                                'nom' => $findeOne['nom'] ?? '',
                                'prenom' => $findeOne['prenom'] ?? '',
                                'adresse' => $findeOne['adresse'] ?? 'N/A',
                                'email' => $findeOne['email'] ?? ''
                            ]); ?>;

            // إنشاء عنصر مؤقت يحتوي على كامل محتوى الطلب
            const content = document.createElement('div');
            content.innerHTML = `
        <div style="text-align:right; margin-bottom:20px;">
            <div class="meta">${new Date().toLocaleDateString('fr-FR')}</div>
        </div><br>

        <div class="info-grid">
            <div class="row"><span class="label"></span> ${user.nom} ${user.prenom}</div>
            <div class="row"><span class="label"></span> ${user.adresse}</div>
            <div class="row"><span class="label"></span> ${user.email}</div>
        </div><br><br>

        <div style="text-align:right;">
            <p>Directrice Générale Mme Samira El Idrissi</p>
        </div><br><br>

        <div>
            <p><strong>Objet : Demande de congé</strong></p>
        </div><br>

        <div class="content">
            <p>
                Par la présente, j'ai l'honneur de vous soumettre une demande de congé 
                de type <strong>${demande.type}</strong> pour la période allant du
                <strong>${demande.startDate}</strong> au 
                <strong>${demande.endDate}</strong>, soit une durée totale de
                <strong>${demande.validDays}</strong>${demande.duration_edited_by_rh ? ' <em>(durée ajustée par la direction)</em>' : ''}.
            </p>

            <p>
                Je vous saurais gré de bien vouloir examiner ma demande et de me communiquer
                la décision de la direction dans les meilleurs délais.
            </p>

            <p>
                Je reste à votre entière disposition pour toute information complémentaire 
                ou échange supplémentaire concernant cette requête.
            </p><br><br>
        </div>

        <div style="text-align:right;" class="signature">
            <p><strong>${user.nom} ${user.prenom}</strong></p>
        </div>
    `;

            // توليد PDF
            html2pdf().from(content).set({
                margin: 10,
                // اسم الملف بدون ID، فقط اسم المستخدم + تاريخ اليوم
                filename: `demande_conge_${user.nom}_${user.prenom}_${new Date().toISOString().slice(0,10)}.pdf`,
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'portrait'
                }
            }).save();
        }
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>


</body>

</html>