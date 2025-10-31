<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique</title>
    <link rel="icon" href="../../image/ofppt-logo.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/Historique.css">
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
                <span class="user-name">Jean Dupont</span>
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
                <a href="dashboard-employe.php">
                    <i class="fas fa-chart-line"></i>
                    Tableau de bord
                </a>
                <a href="Nouvelle_demande.php">
                    <i class="fa-solid fa-plus"></i>
                    Nouvelle demande
                </a>
                <a href="Historique.php" class="active">
                    <i class="fas fa-history"></i>
                    Historique
                </a>
            </nav>
            <div class="logout-section">
                <nav>
                    <a href="index.php">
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
                <h2>Historique des demandes</h2>
                <p>Consultez l'ensemble de vos demandes de congés</p>
            </div>

            <!-- STATISTIQUES -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3>24</h3>
                        <p>Total demandes</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3>18</h3>
                        <p>Approuvées</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div class="stat-info">
                        <h3>3</h3>
                        <p>En attente</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3>3</h3>
                        <p>Refusées</p>
                    </div>
                </div>
            </div>

            <!-- FILTRES -->
            <div class="filter-bar">
                <div class="filter-group">
                    <label for="statusFilter">
                        <i class="fas fa-filter"></i> Statut:
                    </label>
                    <select id="statusFilter" onchange="filterTable()">
                        <option value="">Tous</option>
                        <option value="approved">Approuvé</option>
                        <option value="pending">En attente</option>
                        <option value="rejected">Refusé</option>
                        <option value="cancelled">Annulé</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="typeFilter">
                        <i class="fas fa-tag"></i> Type:
                    </label>
                    <select id="typeFilter" onchange="filterTable()">
                        <option value="">Tous</option>
                        <option value="annual">Congé Annuel</option>
                        <option value="sick">Congé Maladie</option>
                        <option value="maternity">Congé Maternité</option>
                        <option value="training">Congé Formation</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="yearFilter">
                        <i class="fas fa-calendar"></i> Année:
                    </label>
                    <select id="yearFilter" onchange="filterTable()">
                        <option value="">Toutes</option>
                        <option value="2024" selected>2024</option>
                        <option value="2023">2023</option>
                        <option value="2022">2022</option>
                    </select>
                </div>
            </div>

            <!-- TABLEAU HISTORIQUE -->
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3>
                        <i class="fas fa-list"></i>
                        Liste complète
                    </h3>
                    <button class="button-nouvelle" onclick="window.location.href='nouvelle-demande.html'">
                        <i class="fas fa-plus"></i>
                        Nouvelle demande
                    </button>
                </div>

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
                        <tbody>
                            <tr data-status="approved" data-type="maternity">
                                <td><strong>#2024-018</strong></td>
                                <td>Congé Maternité</td>
                                <td>01/06/2024</td>
                                <td>01/09/2024</td>
                                <td>90 jours</td>
                                <td>
                                    <span class="badge badge-approved">
                                        <i class="fas fa-check-circle"></i> Approuvé
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-primary" onclick="viewDetails('2024-018')">
                                        <i class="fas fa-eye"></i> Détails
                                    </button>
                                </td>
                            </tr>

                            <tr data-status="pending" data-type="training">
                                <td><strong>#2024-019</strong></td>
                                <td>Congé Formation</td>
                                <td>03/11/2024</td>
                                <td>08/11/2024</td>
                                <td>5 jours</td>
                                <td>
                                    <span class="badge badge-pending">
                                        <i class="fas fa-hourglass-half"></i> En attente
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-primary" onclick="viewDetails('2024-019')">
                                        <i class="fas fa-eye"></i> Détails
                                    </button>
                                </td>
                            </tr>

                            <tr data-status="rejected" data-type="annual">
                                <td><strong>#2024-020</strong></td>
                                <td>Congé Annuel</td>
                                <td>12/12/2024</td>
                                <td>14/12/2024</td>
                                <td>2 jours</td>
                                <td>
                                    <span class="badge badge-rejected">
                                        <i class="fas fa-times-circle"></i> Refusé
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-primary" onclick="viewDetails('2024-020')">
                                        <i class="fas fa-eye"></i> Détails
                                    </button>
                                </td>
                            </tr>

                            <tr data-status="approved" data-type="annual">
                                <td><strong>#2024-015</strong></td>
                                <td>Congé Annuel</td>
                                <td>15/08/2024</td>
                                <td>30/08/2024</td>
                                <td>15 jours</td>
                                <td>
                                    <span class="badge badge-approved">
                                        <i class="fas fa-check-circle"></i> Approuvé
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-primary" onclick="viewDetails('2024-015')">
                                        <i class="fas fa-eye"></i> Détails
                                    </button>
                                </td>
                            </tr>

                            <tr data-status="approved" data-type="sick">
                                <td><strong>#2024-012</strong></td>
                                <td>Congé Maladie</td>
                                <td>05/06/2024</td>
                                <td>10/06/2024</td>
                                <td>5 jours</td>
                                <td>
                                    <span class="badge badge-approved">
                                        <i class="fas fa-check-circle"></i> Approuvé
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-primary" onclick="viewDetails('2024-012')">
                                        <i class="fas fa-eye"></i> Détails
                                    </button>
                                </td>
                            </tr>

                            <tr data-status="approved" data-type="annual">
                                <td><strong>#2024-008</strong></td>
                                <td>Congé Annuel</td>
                                <td>10/04/2024</td>
                                <td>19/04/2024</td>
                                <td>9 jours</td>
                                <td>
                                    <span class="badge badge-approved">
                                        <i class="fas fa-check-circle"></i> Approuvé
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-primary" onclick="viewDetails('2024-008')">
                                        <i class="fas fa-eye"></i> Détails
                                    </button>
                                </td>
                            </tr>

                            <tr data-status="cancelled" data-type="annual">
                                <td><strong>#2024-005</strong></td>
                                <td>Congé Annuel</td>
                                <td>15/03/2024</td>
                                <td>20/03/2024</td>
                                <td>5 jours</td>
                                <td>
                                    <span class="badge badge-cancelled">
                                        <i class="fas fa-ban"></i> Annulé
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-primary" onclick="viewDetails('2024-005')">
                                        <i class="fas fa-eye"></i> Détails
                                    </button>
                                </td>
                            </tr>

                            <tr data-status="approved" data-type="annual">
                                <td><strong>#2024-002</strong></td>
                                <td>Congé Annuel</td>
                                <td>05/01/2024</td>
                                <td>12/01/2024</td>
                                <td>7 jours</td>
                                <td>
                                    <span class="badge badge-approved">
                                        <i class="fas fa-check-circle"></i> Approuvé
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-primary" onclick="viewDetails('2024-002')">
                                        <i class="fas fa-eye"></i> Détails
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- MODAL DÉTAILS -->
    <div class="modal" id="detailsModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-info-circle"></i> Détails de la demande</h3>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <div id="modalBody">
                <div class="detail-row">
                    <span class="detail-label">Référence:</span>
                    <span class="detail-value">#2024-018</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Type de congé:</span>
                    <span class="detail-value">Congé Maternité</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date de début:</span>
                    <span class="detail-value">01/06/2024</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date de fin:</span>
                    <span class="detail-value">01/09/2024</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Durée:</span>
                    <span class="detail-value">90 jours</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Statut:</span>
                    <span class="detail-value">Approuvé</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date de soumission:</span>
                    <span class="detail-value">15/05/2024</span>
                </div>  
                <div class="detail-row">
                    <span class="detail-label">Commentaires:</span>
                    <span class="detail-value">Congé approuvé par le manager.</span>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Toggle sidebar for mobile
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        // Filter table based on selected criteria
        function filterTable() {
            const statusFilter = document.getElementById('statusFilter').value;
            const typeFilter = document.getElementById('typeFilter').value;
            const yearFilter = document.getElementById('yearFilter').value;
            const table = document.getElementById('historyTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            for (let row of rows) {
                const status = row.getAttribute('data-status');
                const type = row.getAttribute('data-type');
                const dateStart = new Date(row.cells[2].innerText.split('/').reverse().join('-'));
                const year = dateStart.getFullYear().toString();

                let showRow = true;

                if (statusFilter && status !== statusFilter) {
                    showRow = false;
                }
                if (typeFilter && type !== typeFilter) {
                    showRow = false;
                }
                if (yearFilter && year !== yearFilter) {
                    showRow = false;
                }

                row.style.display = showRow ? '' : 'none';
            }
        }

        // View details in modal
        function viewDetails(ref) {
            // For demo purposes, we will just show the modal with static content
            // In a real application, you would fetch and populate data based on the ref
            document.getElementById('detailsModal').classList.add('active');
        }

        // Close modal
        function closeModal() {
            document.getElementById('detailsModal').classList.remove('active');
        }
    </script>
</body>
</html>