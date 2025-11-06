<?php
    session_start();
    use MongoDB\BSON\ObjectId;
    if(!$_SESSION['_id']){
        header("location:../login.php");
        exit;
    }
    require("../../backend/connection.php");
    $collection = $db->users;
    $id = new ObjectId($_SESSION['_id']);
    $findeOne = $collection->findOne([
        '_id'=>$id
    ]);
    $finde = $db->Demande->find([
        "user_id"=>$id
    ])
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
            --shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
                 /* MODAL */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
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
                    <i class="fas fa-user"></i>
                </div>
                <span class="user-name" id="userName"><?php echo $findeOne["nom"].' '.$findeOne['prenom']?></span>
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
                <a href="dashboard-employe.php" class="active" data-section="dashboard">
                    <i class="fas fa-chart-line"></i>
                    Tableau de bord
                </a>
                <a href="Nouvelle_demande.php" data-section="request">
                    <i class="fa-solid fa-plus"></i>
                    Nouvelle demande
                </a>
                <a href="Historique.php" data-section="history">
                    <i class="fas fa-history"></i>
                    Historique
                </a>
            </nav>
            <div class="logout-section">
                <nav>
                    <a href="#" onclick="logout()">
                        <i class="fas fa-sign-out-alt"></i>
                        Déconnexion
                    </a>
                </nav>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <!-- DASHBOARD -->
            <section id="dashboard" class="section active">
                <div class="section-header">
                    <h2>Tableau de bord</h2>
                    <p>Vue d'ensemble de vos congés</p>
                </div>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-info">
                            <h3 id="totalBalance"><?php echo $findeOne['solde'] ?></h3>
                            <p>Solde total (jours)</p>
                        </div>
                    </div>
                    <!-- <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-info">
                            <h3 id="usedDays">10</h3>
                            <p>Jours utilisés</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon orange">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                        <div class="stat-info">
                            <h3 id="remainingDays">15</h3>
                            <p>Jours restants</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon purple">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-info">
                            <h3 id="pendingCount">2</h3>
                            <p>En attente</p>
                        </div>
                    </div> -->
                </div>

                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h3 style="color: var(--primary-color);">Demandes récentes</h3>
                        <button class="button-nouvelle" onclick="window.location.href='Nouvelle_demande.php'">
                            <i class="fas fa-plus"></i>
                            Nouvelle demande
                        </button>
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
                            <tbody id="recentRequestsBody">
                                <?php 
                                    foreach($finde as $doc): ?>
                                        <tr>
                                            <td><?php echo $doc['type'] ?></td>
                                            <td><?php echo $doc['startDate']?> - <?php echo $doc['endDate'] ?></td>
                                            <td><?php echo $doc['validDays'] ?></td>
                                            <td><?php echo $doc['status'] ?></td>
                                            <td>
                                                <button class="btn button-nouvelle btn-sm" onclick="viewDetails('<?php echo $doc['_id'] ?>')">
                                                    <i class="fas fa-eye"></i>
                                                    Détails
                                                </button>
                                            </td>
                                        </tr>
                                    
                                <?php endforeach?>
                            </tbody>
                        </table>
                    </div
                </div>
            </section>
        </main>
    </div>
<!-- MODAL DÉTAILS -->
<div class="modal" id="detailsModal" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5); z-index:1000; align-items: center; justify-content: center;">
    <div class="modal-content" style="background: white; border-radius: 8px; padding: 2rem; max-width: 600px; width: 90%; max-height: 90vh; overflow-y: auto; animation: slideDown 0.3s;">
        
        <!-- HEADER -->
        <div class="modal-header" style="display:flex; justify-content: space-between; align-items: center; margin-bottom:1.5rem; padding-bottom:1rem; border-bottom:2px solid #ecf0f1;">
            <h3 style="color:#3498db; font-size:1.5rem; display:flex; align-items:center;">
                <i class="fas fa-info-circle" style="margin-right:0.5rem;"></i> Détails de la demande
            </h3>
            <button class="close-btn" onclick="closeModal()" style="background:none; border:none; font-size:1.5rem; cursor:pointer; color:#7f8c8d;">&times;</button>
        </div>

        <!-- BODY -->
        <div id="modalBody">
            <div style="display:flex; justify-content: space-between; padding:0.8rem 0; border-bottom:1px solid #f1f1f1;">
                <span style="font-weight:600; color:#2c3e50;">Référence:</span>
                <span style="color:#7f8c8d;">#2024-018</span>
            </div>
            <div style="display:flex; justify-content: space-between; padding:0.8rem 0; border-bottom:1px solid #f1f1f1;">
                <span style="font-weight:600; color:#2c3e50;">Type de congé:</span>
                <span style="color:#7f8c8d;">Congé Maternité</span>
            </div>
            <div style="display:flex; justify-content: space-between; padding:0.8rem 0; border-bottom:1px solid #f1f1f1;">
                <span style="font-weight:600; color:#2c3e50;">Date de début:</span>
                <span style="color:#7f8c8d;">01/06/2024</span>
            </div>
            <div style="display:flex; justify-content: space-between; padding:0.8rem 0; border-bottom:1px solid #f1f1f1;">
                <span style="font-weight:600; color:#2c3e50;">Date de fin:</span>
                <span style="color:#7f8c8d;">01/09/2024</span>
            </div>
            <div style="display:flex; justify-content: space-between; padding:0.8rem 0; border-bottom:1px solid #f1f1f1;">
                <span style="font-weight:600; color:#2c3e50;">Durée:</span>
                <span style="color:#7f8c8d;">90 jours</span>
            </div>
            <div style="display:flex; justify-content: space-between; padding:0.8rem 0; border-bottom:1px solid #f1f1f1;">
                <span style="font-weight:600; color:#2c3e50;">Statut:</span>
                <span style="color:#7f8c8d;">Approuvé</span>
            </div>
            <div style="display:flex; justify-content: space-between; padding:0.8rem 0; border-bottom:1px solid #f1f1f1;">
                <span style="font-weight:600; color:#2c3e50;">Date de soumission:</span>
                <span style="color:#7f8c8d;">15/05/2024</span>
            </div>  
            <div style="display:flex; justify-content: space-between; padding:0.8rem 0;">
                <span style="font-weight:600; color:#2c3e50;">Commentaires:</span>
                <span style="color:#7f8c8d;">Congé approuvé par le manager.</span>
            </div>
        </div>

        <!-- BUTTONS -->
        <div style="display:flex; justify-content: flex-end; gap:1rem; margin-top:2rem;">
            <button onclick="window.location.href='Modifier_demande.php'" style="background:#27ae60; color:white; border:none; padding:0.7rem 1.2rem; border-radius:6px; cursor:pointer; font-weight:600;">
                <i class="fas fa-edit" style="margin-right:5px;"></i> Modifier
            </button>
            <button onclick="deleteRequest()" style="background:#e74c3c; color:white; border:none; padding:0.7rem 1.2rem; border-radius:6px; cursor:pointer; font-weight:600;">
                <i class="fas fa-trash-alt" style="margin-right:5px;"></i> Supprimer
            </button>
        </div>
    </div>
</div>   
     <script>
        // Toggle Sidebar
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        // File Upload Display
        document.getElementById('attachment').addEventListener('change', function(e) {
            const fileName = document.getElementById('fileName');
            const fileNameSpan = fileName.querySelector('span');
            
            if (e.target.files.length > 0) {
                fileNameSpan.textContent = e.target.files[0].name;
                fileName.classList.add('active');
            } else {
                fileNameSpan.textContent = 'Aucun fichier sélectionné';
                fileName.classList.remove('active');
            }
        });

        // Calculate Duration
        document.getElementById('startDate').addEventListener('change', calculateDuration);
        document.getElementById('endDate').addEventListener('change', calculateDuration);

        function calculateDuration() {
            const startDate = new Date(document.getElementById('startDate').value);
            const endDate = new Date(document.getElementById('endDate').value);
            
            if (startDate && endDate && endDate >= startDate) {
                const timeDiff = endDate.getTime() - startDate.getTime();
                const daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1;
                document.querySelector('input[readonly]').value = daysDiff + ' jour' + (daysDiff > 1 ? 's' : '');
            }
        }

        // View details in modal
        function viewDetails(ref) {
            const modal = document.getElementById('detailsModal');
            modal.style.display = 'flex';  // force l'affichage
        }

        function closeModal() {
            const modal = document.getElementById('detailsModal');
            modal.style.display = 'none';
        }

        // Form Submission
        document.getElementById('leaveRequestForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show notification
            const notification = document.getElementById('notification');
            document.getElementById('notificationTitle').textContent = 'Succès';
            document.getElementById('notificationMessage').textContent = 'Votre demande de congé a été soumise avec succès';
            notification.className = 'notification success active';
            
            setTimeout(() => {
                notification.classList.remove('active');
                window.location.href = 'dashboard-employe.html';
            }, 3000);
        });

        // Close notification on click
        document.getElementById('notification').addEventListener('click', function() {
            this.classList.remove('active');
        });

        // Bouton Modifier
        function editRequest() {
            alert("Fonction de modification à implémenter");
        }
        
        // Bouton Supprimer
        function deleteRequest() {
            const confirmDelete = confirm("Voulez-vous vraiment supprimer cette demande ?");
            if (confirmDelete) {
                alert("Demande supprimée avec succès !");
                closeModal();
            }
        }
    </script>
</body>
</html>