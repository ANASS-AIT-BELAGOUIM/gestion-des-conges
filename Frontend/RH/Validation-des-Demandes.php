<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validation des Demandes - RH</title>
    <link rel="icon" href="../../image/ofppt-logo.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/Validation-des-Demandes.css">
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
                <a href="Nouvelle_demande.php" data-section="config">
                    <i class="fa-solid fa-plus"></i>
                    Nouvelle demande
                </a>
                <a href="Configuration.php">
                    <i class="fas fa-cog"></i>
                    Configuration
                </a>
            </nav>
            <div class="logout-section">
                <nav>
                    <a href="index.html">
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
                        <h3>8</h3>
                        <p>En attente</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <div class="stat-info">
                        <h3>24</h3>
                        <p>Approuvées ce mois</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3>3</h3>
                        <p>Refusées ce mois</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3>156</h3>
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
                        <option value="pending" selected>En attente</option>
                        <option value="approved">Approuvées</option>
                        <option value="rejected">Refusées</option>
                    </select>
                    <select class="btn btn-secondary" id="filterType">
                        <option value="">Tous les types</option>
                        <option value="annuel">Congé annuel</option>
                        <option value="maladie">Congé maladie</option>
                        <option value="exceptionnel">Congé exceptionnel</option>
                        <option value="parental">Congé parental</option>
                    </select>
                </div>
            </div>

            <!-- DEMANDES EN ATTENTE - STYLE CARTE -->
            <div class="card">
                <h3 style="margin-bottom: 1.5rem; color: var(--primary-color);">
                    <i class="fas fa-exclamation-circle" style="color: var(--warning-color);"></i>
                    Demandes en attente de validation
                </h3>
                
                <div class="request-card priority-high">
                    <div class="request-header">
                        <div class="request-employee">
                            <div class="employee-avatar-small">FA</div>
                            <div>
                                <strong style="color: var(--primary-color); font-size: 1.1rem;">Fatima Alami</strong>
                                <p style="color: #7f8c8d; font-size: 0.85rem; margin-top: 0.2rem;">Développeur Full Stack</p>
                            </div>
                        </div>
                        <span class="badge badge-pending">En attente</span>
                    </div>
                    <div class="request-info">
                        <div class="info-item">
                            <i class="fas fa-tag"></i>
                            <strong>Type:</strong> Congé annuel
                        </div>
                        <div class="info-item">
                            <i class="fas fa-calendar"></i>
                            <strong>Du:</strong> 15/11/2025
                        </div>
                        <div class="info-item">
                            <i class="fas fa-calendar"></i>
                            <strong>Au:</strong> 25/11/2025
                        </div>
                        <div class="info-item">
                            <i class="fas fa-hourglass-half"></i>
                            <strong>Durée:</strong> 10 jours
                        </div>
                    </div>
                    <p style="margin: 0.8rem 0; color: var(--text-dark);">
                        <strong>Motif:</strong> Vacances familiales annuelles
                    </p>
                    <div class="action-buttons" style="margin-top: 1rem;">
                        <button class="btn btn-primary btn-sm" onclick="openRequestDetails(1)">
                            <i class="fas fa-eye"></i> Détails
                        </button>
                        <button class="btn btn-success btn-sm" onclick="approveRequest(1)">
                            <i class="fas fa-check"></i> Approuver
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="rejectRequest(1)">
                            <i class="fas fa-times"></i> Refuser
                        </button>
                    </div>
                </div>

                <div class="request-card priority-medium">
                    <div class="request-header">
                        <div class="request-employee">
                            <div class="employee-avatar-small">YB</div>
                            <div>
                                <strong style="color: var(--primary-color); font-size: 1.1rem;">Youssef Benali</strong>
                                <p style="color: #7f8c8d; font-size: 0.85rem; margin-top: 0.2rem;">Chef de Projet</p>
                            </div>
                        </div>
                        <span class="badge badge-pending">En attente</span>
                    </div>
                    <div class="request-info">
                        <div class="info-item">
                            <i class="fas fa-tag"></i>
                            <strong>Type:</strong> Congé maladie
                        </div>
                        <div class="info-item">
                            <i class="fas fa-calendar"></i>
                            <strong>Du:</strong> 05/11/2025
                        </div>
                        <div class="info-item">
                            <i class="fas fa-calendar"></i>
                            <strong>Au:</strong> 08/11/2025
                        </div>
                        <div class="info-item">
                            <i class="fas fa-hourglass-half"></i>
                            <strong>Durée:</strong> 4 jours
                        </div>
                    </div>
                    <p style="margin: 0.8rem 0; color: var(--text-dark);">
                        <strong>Motif:</strong> Grippe saisonnière - Certificat médical fourni
                    </p>
                    <div class="action-buttons" style="margin-top: 1rem;">
                        <button class="btn btn-primary btn-sm" onclick="openRequestDetails(2)">
                            <i class="fas fa-eye"></i> Détails
                        </button>
                        <button class="btn btn-success btn-sm" onclick="approveRequest(2)">
                            <i class="fas fa-check"></i> Approuver
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="rejectRequest(2)">
                            <i class="fas fa-times"></i> Refuser
                        </button>
                    </div>
                </div>

                <div class="request-card priority-low">
                    <div class="request-header">
                        <div class="request-employee">
                            <div class="employee-avatar-small">SH</div>
                            <div>
                                <strong style="color: var(--primary-color); font-size: 1.1rem;">Salma Haddad</strong>
                                <p style="color: #7f8c8d; font-size: 0.85rem; margin-top: 0.2rem;">Designer UX/UI</p>
                            </div>
                        </div>
                        <span class="badge badge-pending">En attente</span>
                    </div>
                    <div class="request-info">
                        <div class="info-item">
                            <i class="fas fa-tag"></i>
                            <strong>Type:</strong> Congé exceptionnel
                        </div>
                        <div class="info-item">
                            <i class="fas fa-calendar"></i>
                            <strong>Du:</strong> 20/12/2025
                        </div>
                        <div class="info-item">
                            <i class="fas fa-calendar"></i>
                            <strong>Au:</strong> 21/12/2025
                        </div>
                        <div class="info-item">
                            <i class="fas fa-hourglass-half"></i>
                            <strong>Durée:</strong> 2 jours
                        </div>
                    </div>
                    <p style="margin: 0.8rem 0; color: var(--text-dark);">
                        <strong>Motif:</strong> Événement familial important
                    </p>
                    <div class="action-buttons" style="margin-top: 1rem;">
                        <button class="btn btn-primary btn-sm" onclick="openRequestDetails(3)">
                            <i class="fas fa-eye"></i> Détails
                        </button>
                        <button class="btn btn-success btn-sm" onclick="approveRequest(3)">
                            <i class="fas fa-check"></i> Approuver
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="rejectRequest(3)">
                            <i class="fas fa-times"></i> Refuser
                        </button>
                    </div>
                </div>
            </div>

            <!-- TABLEAU DE TOUTES LES DEMANDES -->
            <div class="card">
                <h3 style="margin-bottom: 1rem; color: var(--primary-color);">Historique des demandes</h3>
                <div class="table-container">
                    <table>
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
                            <tr>
                                <td><strong>Fatima Alami</strong></td>
                                <td>Congé annuel</td>
                                <td>15/11/2025</td>
                                <td>25/11/2025</td>
                                <td><strong>10 jours</strong></td>
                                <td><span class="badge badge-pending">En attente</span></td>
                                <td>28/10/2025</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-primary" onclick="openRequestDetails(1)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-success" onclick="approveRequest(1)">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="rejectRequest(1)">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Youssef Benali</strong></td>
                                <td>Congé maladie</td>
                                <td>05/11/2025</td>
                                <td>08/11/2025</td>
                                <td><strong>4 jours</strong></td>
                                <td><span class="badge badge-pending">En attente</span></td>
                                <td>27/10/2025</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-primary" onclick="openRequestDetails(2)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-success" onclick="approveRequest(2)">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="rejectRequest(2)">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Salma Haddad</strong></td>
                                <td>Congé exceptionnel</td>
                                <td>20/12/2025</td>
                                <td>21/12/2025</td>
                                <td><strong>2 jours</strong></td>
                                <td><span class="badge badge-pending">En attente</span></td>
                                <td>26/10/2025</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-primary" onclick="openRequestDetails(3)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-success" onclick="approveRequest(3)">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="rejectRequest(3)">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Karim Idrissi</strong></td>
                                <td>Congé annuel</td>
                                <td>10/10/2025</td>
                                <td>20/10/2025</td>
                                <td><strong>10 jours</strong></td>
                                <td><span class="badge badge-approved">Approuvée</span></td>
                                <td>15/09/2025</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-primary" onclick="openRequestDetails(4)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Nadia Jaber</strong></td>
                                <td>Congé annuel</td>
                                <td>05/09/2025</td>
                                <td>15/09/2025</td>
                                <td><strong>10 jours</strong></td>
                                <td><span class="badge badge-approved">Approuvée</span></td>
                                <td>10/08/2025</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-primary" onclick="openRequestDetails(5)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Omar Khalil</strong></td>
                                <td>Congé parental</td>
                                <td>01/08/2025</td>
                                <td>31/08/2025</td>
                                <td><strong>30 jours</strong></td>
                                <td><span class="badge badge-rejected">Refusée</span></td>
                                <td>15/07/2025</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-primary" onclick="openRequestDetails(6)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Zineb Lahlou</strong></td>
                                <td>Congé maladie</td>
                                <td>20/07/2025</td>
                                <td>23/07/2025</td>
                                <td><strong>4 jours</strong></td>
                                <td><span class="badge badge-approved">Approuvée</span></td>
                                <td>18/07/2025</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-primary" onclick="openRequestDetails(7)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Amina El Fassi</strong></td>
                                <td>Congé annuel</td>
                                <td>01/07/2025</td>
                                <td>15/07/2025</td>
                                <td><strong>14 jours</strong></td>
                                <td><span class="badge badge-approved">Approuvée</span></td>
                                <td>05/06/2025</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-primary" onclick="openRequestDetails(8)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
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
                    <strong id="detailEmployee">Fatima Alami</strong>
                </div>
                <div class="detail-item">
                    <label>Poste</label>
                    <strong id="detailPosition">Développeur Full Stack</strong>
                </div>
                <div class="detail-item">
                    <label>Département</label>
                    <strong id="detailDepartment">Informatique</strong>
                </div>
                <div class="detail-item">
                    <label>Email</label>
                    <strong id="detailEmail">fatima.alami@entreprise.com</strong>
                </div>
            </div>

            <div style="border-top: 2px solid var(--border-color); margin: 1.5rem 0; padding-top: 1.5rem;">
                <h4 style="color: var(--primary-color); margin-bottom: 1rem;">Informations sur la demande</h4>
                <div class="detail-grid">
                    <div class="detail-item">
                        <label>Type de congé</label>
                        <strong id="detailType">Congé annuel</strong>
                    </div>
                    <div class="detail-item">
                        <label>Statut</label>
                        <strong><span class="badge badge-pending" id="detailStatus">En attente</span></strong>
                    </div>
                    <div class="detail-item">
                        <label>Date de début</label>
                        <strong id="detailStartDate">15/11/2025</strong>
                    </div>
                    <div class="detail-item">
                        <label>Date de fin</label>
                        <strong id="detailEndDate">25/11/2025</strong>
                    </div>
                    <div class="detail-item">
                        <label>Durée totale</label>
                        <strong id="detailDuration" style="color: var(--secondary-color);">10 jours ouvrables</strong>
                    </div>
                    <div class="detail-item">
                        <label>Date de la demande</label>
                        <strong id="detailRequestDate">28/10/2025</strong>
                    </div>
                </div>
            </div>

            <div style="border-top: 2px solid var(--border-color); margin: 1.5rem 0; padding-top: 1.5rem;">
                <h4 style="color: var(--primary-color); margin-bottom: 1rem;">Solde de congés</h4>
                <div class="detail-grid">
                    <div class="detail-item">
                        <label>Solde actuel</label>
                        <strong id="detailCurrentBalance" style="color: var(--success-color);">22.5 jours</strong>
                    </div>
                    <div class="detail-item">
                        <label>Après validation</label>
                        <strong id="detailAfterBalance" style="color: var(--warning-color);">12.5 jours</strong>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Motif de la demande</label>
                <textarea id="detailReason" readonly style="background: var(--bg-light); min-height: 80px;">Vacances familiales annuelles</textarea>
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
        // Données d'exemple pour les demandes
        const requestsData = {
            1: {
                employee: 'Fatima Alami',
                position: 'Développeur Full Stack',
                department: 'Informatique',
                email: 'fatima.alami@entreprise.com',
                type: 'Congé annuel',
                status: 'En attente',
                startDate: '15/11/2025',
                endDate: '25/11/2025',
                duration: '10 jours',
                requestDate: '28/10/2025',
                currentBalance: '22.5',
                afterBalance: '12.5',
                reason: 'Vacances familiales annuelles'
            },
            2: {
                employee: 'Youssef Benali',
                position: 'Chef de Projet',
                department: 'Informatique',
                email: 'youssef.benali@entreprise.com',
                type: 'Congé maladie',
                status: 'En attente',
                startDate: '05/11/2025',
                endDate: '08/11/2025',
                duration: '4 jours',
                requestDate: '27/10/2025',
                currentBalance: '18',
                afterBalance: '14',
                reason: 'Grippe saisonnière - Certificat médical fourni'
            },
            3: {
                employee: 'Salma Haddad',
                position: 'Designer UX/UI',
                department: 'Marketing',
                email: 'salma.haddad@entreprise.com',
                type: 'Congé exceptionnel',
                status: 'En attente',
                startDate: '20/12/2025',
                endDate: '21/12/2025',
                duration: '2 jours',
                requestDate: '26/10/2025',
                currentBalance: '20',
                afterBalance: '18',
                reason: 'Événement familial important'
            }
        };

        let currentRequestId = null;
        let currentAction = null;

        // Fonction pour afficher/masquer la sidebar sur mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        }

        // Fonction pour afficher une notification
        function showNotification(type, title, message) {
            const notification = document.getElementById('notification');
            const notificationTitle = document.getElementById('notificationTitle');
            const notificationMessage = document.getElementById('notificationMessage');
            const icon = notification.querySelector('.notification-icon');
            
            notification.className = 'notification ' + type;
            notificationTitle.textContent = title;
            notificationMessage.textContent = message;
            
            // Changer l'icône selon le type
            if (type === 'success') {
                icon.className = 'notification-icon fas fa-check-circle';
            } else if (type === 'error') {
                icon.className = 'notification-icon fas fa-times-circle';
            } else if (type === 'warning') {
                icon.className = 'notification-icon fas fa-exclamation-triangle';
            }
            
            notification.classList.add('active');
            
            setTimeout(() => {
                notification.classList.remove('active');
            }, 4000);
        }

        // Fonction pour ouvrir les détails d'une demande
        function openRequestDetails(requestId) {
            currentRequestId = requestId;
            const data = requestsData[requestId];
            
            if (data) {
                document.getElementById('detailEmployee').textContent = data.employee;
                document.getElementById('detailPosition').textContent = data.position;
                document.getElementById('detailDepartment').textContent = data.department;
                document.getElementById('detailEmail').textContent = data.email;
                document.getElementById('detailType').textContent = data.type;
                
                const statusBadge = document.getElementById('detailStatus');
                statusBadge.textContent = data.status;
                statusBadge.className = 'badge badge-' + (data.status === 'En attente' ? 'pending' : data.status === 'Approuvée' ? 'approved' : 'rejected');
                
                document.getElementById('detailStartDate').textContent = data.startDate;
                document.getElementById('detailEndDate').textContent = data.endDate;
                document.getElementById('detailDuration').textContent = data.duration + ' ouvrables';
                document.getElementById('detailRequestDate').textContent = data.requestDate;
                document.getElementById('detailCurrentBalance').textContent = data.currentBalance + ' jours';
                document.getElementById('detailAfterBalance').textContent = data.afterBalance + ' jours';
                document.getElementById('detailReason').value = data.reason;
                
                // Masquer la section commentaire et réinitialiser
                document.getElementById('commentSection').style.display = 'none';
                document.getElementById('decisionComment').value = '';
                
                // Afficher ou masquer les boutons selon le statut
                const approveBtn = document.getElementById('approveBtn');
                const rejectBtn = document.getElementById('rejectBtn');
                if (data.status === 'En attente') {
                    approveBtn.style.display = 'inline-flex';
                    rejectBtn.style.display = 'inline-flex';
                } else {
                    approveBtn.style.display = 'none';
                    rejectBtn.style.display = 'none';
                }
            }
            
            document.getElementById('requestDetailsModal').classList.add('active');
        }

        // Fonction pour fermer le modal des détails
        function closeRequestDetailsModal() {
            document.getElementById('requestDetailsModal').classList.remove('active');
            document.getElementById('commentSection').style.display = 'none';
            document.getElementById('decisionComment').value = '';
            currentRequestId = null;
            currentAction = null;
        }

        // Fonction pour afficher la section commentaire
        function showCommentSection(action) {
            currentAction = action;
            const commentSection = document.getElementById('commentSection');
            const commentField = document.getElementById('decisionComment');
            
            commentSection.style.display = 'block';
            commentField.focus();
            
            // Changer les boutons
            const approveBtn = document.getElementById('approveBtn');
            const rejectBtn = document.getElementById('rejectBtn');
            
            if (action === 'approve') {
                approveBtn.textContent = 'Confirmer l\'approbation';
                approveBtn.onclick = function() { confirmDecision('approve'); };
                rejectBtn.style.display = 'none';
            } else {
                rejectBtn.textContent = 'Confirmer le refus';
                rejectBtn.onclick = function() { confirmDecision('reject'); };
                approveBtn.style.display = 'none';
            }
        }

        // Fonction pour confirmer la décision
        function confirmDecision(action) {
            const comment = document.getElementById('decisionComment').value.trim();
            
            if (comment === '') {
                showNotification('error', 'Erreur', 'Veuillez ajouter un commentaire pour justifier votre décision.');
                return;
            }
            
            const data = requestsData[currentRequestId];
            if (action === 'approve') {
                showNotification('success', 'Demande approuvée', `La demande de ${data.employee} a été approuvée avec succès.`);
            } else {
                showNotification('error', 'Demande refusée', `La demande de ${data.employee} a été refusée.`);
            }
            
            closeRequestDetailsModal();
            
            // Mettre à jour l'interface (simulation)
            setTimeout(() => {
                location.reload();
            }, 2000);
        }

        // Fonction pour approuver directement depuis la liste
        function approveRequest(requestId) {
            if (confirm('Êtes-vous sûr de vouloir approuver cette demande ?')) {
                const data = requestsData[requestId];
                if (data) {
                    showNotification('success', 'Demande approuvée', `La demande de ${data.employee} a été approuvée avec succès.`);
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                }
            }
        }

        // Fonction pour refuser directement depuis la liste
        function rejectRequest(requestId) {
            currentRequestId = requestId;
            openRequestDetails(requestId);
            setTimeout(() => {
                showCommentSection('reject');
            }, 300);
        }

        // Fonction de recherche dans le tableau
        document.getElementById('searchRequest').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Fonction de filtrage par statut
        document.getElementById('filterStatus').addEventListener('change', function(e) {
            const filterValue = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                if (filterValue === '') {
                    row.style.display = '';
                } else {
                    const statusCell = row.querySelector('.badge');
                    if (statusCell) {
                        const statusText = statusCell.textContent.toLowerCase();
                        if ((filterValue === 'pending' && statusText.includes('attente')) ||
                            (filterValue === 'approved' && statusText.includes('approuvée')) ||
                            (filterValue === 'rejected' && statusText.includes('refusée'))) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    }
                }
            });
        });

        // Fonction de filtrage par type
        document.getElementById('filterType').addEventListener('change', function(e) {
            const filterValue = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                if (filterValue === '') {
                    row.style.display = '';
                } else {
                    const typeCell = row.cells[1];
                    if (typeCell) {
                        const typeText = typeCell.textContent.toLowerCase();
                        row.style.display = typeText.includes(filterValue) ? '' : 'none';
                    }
                }
            });
        });

        // Fermer les modals en cliquant à l'extérieur
        window.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal')) {
                e.target.classList.remove('active');
                currentRequestId = null;
                currentAction = null;
            }
        });

        // Tri des tableaux
        document.querySelectorAll('th').forEach((header, index) => {
            header.addEventListener('click', function() {
                const table = this.closest('table');
                const tbody = table.querySelector('tbody');
                const rows = Array.from(tbody.querySelectorAll('tr'));
                
                const isAscending = this.classList.contains('sort-asc');
                
                // Retirer les classes de tri de tous les headers
                table.querySelectorAll('th').forEach(th => {
                    th.classList.remove('sort-asc', 'sort-desc');
                });
                
                // Ajouter la classe appropriée
                this.classList.add(isAscending ? 'sort-desc' : 'sort-asc');
                
                rows.sort((a, b) => {
                    const aValue = a.cells[index].textContent.trim();
                    const bValue = b.cells[index].textContent.trim();
                    
                    if (isAscending) {
                        return bValue.localeCompare(aValue, 'fr', { numeric: true });
                    } else {
                        return aValue.localeCompare(bValue, 'fr', { numeric: true });
                    }
                });
                
                rows.forEach(row => tbody.appendChild(row));
            });
        });
    </script>
</body>
</html>