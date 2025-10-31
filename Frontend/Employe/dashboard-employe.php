<?php
    session_start();
    if(!$_SESSION['_id']){
        header("location:../login.php");
        exit;
    }
    require("../../backend/connection.php");
    $collection = $db->users;
    $findeOne = $collection->findOne([
        '_id'=>$_SESSION['_id']
    ]);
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
                            <h3 id="totalBalance">25</h3>
                            <p>Solde total (jours)</p>
                        </div>
                    </div>
                    <div class="stat-card">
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
                    </div>
                </div>

                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h3 style="color: var(--primary-color);">Demandes récentes</h3>
                        <button class="button-nouvelle" onclick="window.location.href='Nouvelle_demande.html'">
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
                                <tr>
                                    <td>Congé maternité</td>
                                    <td>01/06/2024 - 01/09/2024</td>
                                    <td>90 jours</td>
                                    <td class="status"><i style="color: green;" class="fas fa-check-circle"></i></td>
                                    <td>
                                        <button class="btn button-nouvelle btn-sm" onclick="viewDetails(4)">
                                            <i class="fas fa-eye"></i>
                                            Détails
                                        </button>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Congé formation</td>
                                    <td>03/11/2024 - 08/11/2024</td>
                                    <td>5 jours</td>
                                    <td class="status"><i style="color: orange;" class="fas fa-hourglass-half"></i></td>
                                    <td>
                                        <button class="btn button-nouvelle btn-sm" onclick="viewDetails(6)">
                                            <i class="fas fa-eye"></i>
                                            Détails
                                        </button>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Congé urgent</td>
                                    <td>12/12/2024 - 14/12/2024</td>
                                    <td>2 jours</td>
                                    <td class="status"><i style="color: red;" class="fas fa-ban"></i></td>
                                    <td>
                                        <button class="btn button-nouvelle btn-sm" onclick="viewDetails(7)">
                                            <i class="fas fa-eye"></i>
                                            Détails
                                        </button>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Congé urgent</td>
                                    <td>12/12/2024 - 14/12/2024</td>
                                    <td>2 jours</td>
                                    <td class="status"><i style="color: red;" class="fas fa-ban"></i></td>
                                    <td>
                                        <button class="btn button-nouvelle btn-sm" onclick="viewDetails(7)">
                                            <i class="fas fa-eye"></i>
                                            Détails
                                        </button>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Congé urgent</td>
                                    <td>12/12/2024 - 14/12/2024</td>
                                    <td>2 jours</td>
                                    <td class="status"><i style="color: red;" class="fas fa-ban"></i></td>
                                    <td>
                                        <button class="btn button-nouvelle btn-sm" onclick="viewDetails(7)">
                                            <i class="fas fa-eye"></i>
                                            Détails
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div
                </div>
            </section>
        </main>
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
    </script>
</body>
</html>