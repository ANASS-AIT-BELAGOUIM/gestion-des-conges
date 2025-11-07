<?php
    require("../../backend/connection.php");
    $users = $db->users;
    $departements = $users->distinct("departement");
    $count_users = $users->countDocuments();
    $count = count($departements);
    $cursor = $db->Demande->find();
    $finde = iterator_to_array($users->find());

$totalDays = 0;

foreach ($cursor as $demande) {
    if (isset($demande['validDays'])) {

        preg_match('/\d+/', $demande['validDays'], $matches);
        if (isset($matches[0])) {
            $totalDays += (int)$matches[0];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Employés - RH</title>
    <link rel="icon" href="../../image/ofppt-logo.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/Gestion-des-employés.css">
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
                <a href="Gestion-des-employés.php" class="active">
                    <i class="fas fa-users"></i>
                    Gestion des employés
                </a>
                <a href="Validation-des-demandes.php">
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
                <h2>Gestion des Employés</h2>
                <p>Gérez les informations et les soldes de congés de vos employés</p>
            </div>

            <!-- STATISTIQUES -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $count_users ?></h3>
                        <p>Total employés</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $totalDays ?></h3>
                        <p>Jours de congés totaux</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $count ?></h3>
                        <p>Départements</p>
                    </div>
                </div>
            </div>

            <!-- BARRE D'OUTILS -->
            <div class="toolbar">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchEmployee" placeholder="Rechercher un employé par nom, email ou poste...">
                </div>
                <div class="filter-group">
                    <select class="btn btn-secondary">
                        <option value="">Tous les départements</option>
                        <option value="informatique">Informatique</option>
                        <option value="rh">Ressources Humaines</option>
                        <option value="finance">Finance</option>
                        <option value="marketing">Marketing</option>
                        <option value="commercial">Commercial</option>
                    </select>
                    <button class="button-nouvelle" onclick="openAddEmployeeModal()">
                        <i class="fas fa-plus"></i>
                        Ajouter un employé
                    </button>
                </div>
            </div>

            <!-- TABLEAU DES EMPLOYÉS -->
            <div class="card">
                <h3 style="margin-bottom: 1rem; color: var(--primary-color);">Liste des employés</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Nom <i class="fas fa-sort"></i></th>
                                <th>Prénom <i class="fas fa-sort"></i></th>
                                <th>Poste <i class="fas fa-sort"></i></th>
                                <th>Email <i class="fas fa-sort"></i></th>
                                <th>Département <i class="fas fa-sort"></i></th>
                                <th>Solde (jours) <i class="fas fa-sort"></i></th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="recentRequestsBody">
                            
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- EMPLOYÉS RÉCENTS -->
            <div class="card">
                <h3 style="margin-bottom: 1rem; color: var(--primary-color);">Employés récemment ajoutés</h3>
                <div class="employee-card">
                    <div class="employee-avatar">FA</div>
                    <div class="employee-info">
                        <h4>Fatima Alami</h4>
                        <p><i class="fas fa-briefcase"></i> Développeur Full Stack - Informatique</p>
                    </div>
                    <span class="badge badge-active">Nouveau</span>
                </div>
                <div class="employee-card">
                    <div class="employee-avatar">YB</div>
                    <div class="employee-info">
                        <h4>Youssef Benali</h4>
                        <p><i class="fas fa-briefcase"></i> Chef de Projet - Informatique</p>
                    </div>
                    <span class="badge badge-active">Nouveau</span>
                </div>
                <div class="employee-card">
                    <div class="employee-avatar">SH</div>
                    <div class="employee-info">
                        <h4>Salma Haddad</h4>
                        <p><i class="fas fa-briefcase"></i> Designer UX/UI - Marketing</p>
                    </div>
                    <span class="badge badge-active">Nouveau</span>
                </div>
            </div>
        </main>
    </div>

    <!-- MODAL AJOUTER EMPLOYÉ -->
    <div class="modal" id="addEmployeeModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Ajouter un nouvel employé</h3>
                <button class="close-btn" onclick="closeAddEmployeeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="addEmployeeForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="employeeLastName">Nom *</label>
                        <input type="text" id="employeeLastName" required placeholder="Ex: Alami">
                    </div>
                    <div class="form-group">
                        <label for="employeeFirstName">Prénom *</label>
                        <input type="text" id="employeeFirstName" required placeholder="Ex: Fatima">
                    </div>
                </div>
                <div class="form-group">
                    <label for="employeeEmail">Email professionnel *</label>
                    <input type="email" id="employeeEmail" required placeholder="prenom.nom@entreprise.com">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="employeePosition">Poste *</label>
                        <input type="text" id="employeePosition" required placeholder="Ex: Développeur Full Stack">
                    </div>
                    <div class="form-group">
                        <label for="employeeDepartment">Département *</label>
                        <select id="employeeDepartment" required>
                            <option value="">Sélectionner un département</option>
                            <option value="informatique">Informatique</option>
                            <option value="rh">Ressources Humaines</option>
                            <option value="finance">Finance</option>
                            <option value="marketing">Marketing</option>
                            <option value="commercial">Commercial</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="employeeBalance">Solde de congés (jours) *</label>
                        <input type="number" id="employeeBalance" required min="0" step="0.5" value="25" placeholder="25">
                    </div>
                    <div class="form-group">
                        <label for="employeeStatus">Statut *</label>
                        <select id="employeeStatus" required>
                            <option value="actif">Actif</option>
                            <option value="inactif">Inactif</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="employeeHireDate">Date d'embauche *</label>
                    <input type="date" id="employeeHireDate" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeAddEmployeeModal()">
                        <i class="fas fa-times"></i>
                        Annuler
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i>
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL MODIFIER EMPLOYÉ -->
    <div class="modal" id="editEmployeeModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Modifier l'employé</h3>
                <button class="close-btn" onclick="closeEditEmployeeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="editEmployeeForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="editEmployeeLastName">Nom *</label>
                        <input type="text" id="editEmployeeLastName" required>
                    </div>
                    <div class="form-group">
                        <label for="editEmployeeFirstName">Prénom *</label>
                        <input type="text" id="editEmployeeFirstName" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="editEmployeeEmail">Email professionnel *</label>
                    <input type="email" id="editEmployeeEmail" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="editEmployeePosition">Poste *</label>
                        <input type="text" id="editEmployeePosition" required>
                    </div>
                    <div class="form-group">
                        <label for="editEmployeeDepartment">Département *</label>
                        <select id="editEmployeeDepartment" required>
                            <option value="">Sélectionner un département</option>
                            <option value="informatique">Informatique</option>
                            <option value="rh">Ressources Humaines</option>
                            <option value="finance">Finance</option>
                            <option value="marketing">Marketing</option>
                            <option value="commercial">Commercial</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="editEmployeeBalance">Solde de congés (jours) *</label>
                        <input type="number" id="editEmployeeBalance" required min="0" step="0.5">
                    </div>
                    <div class="form-group">
                        <label for="editEmployeeStatus">Statut *</label>
                        <select id="editEmployeeStatus" required>
                            <option value="actif">Actif</option>
                            <option value="inactif">Inactif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeEditEmployeeModal()">
                        <i class="fas fa-times"></i>
                        Annuler
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL AJUSTER SOLDE -->
    <div class="modal" id="adjustBalanceModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Ajuster le solde de congés</h3>
                <button class="close-btn" onclick="closeAdjustBalanceModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="adjustBalanceForm">
                <div class="form-group">
                    <label>Employé</label>
                    <input type="text" id="balanceEmployeeName" readonly style="background: var(--bg-light);">
                </div>
                <div class="form-group">
                    <label for="currentBalance">Solde actuel (jours)</label>
                    <input type="number" id="currentBalance" readonly style="background: var(--bg-light);">
                </div>
                <div class="form-group">
                    <label for="adjustmentType">Type d'ajustement *</label>
                    <select id="adjustmentType" required>
                        <option value="">Sélectionner un type</option>
                        <option value="add">Ajouter des jours</option>
                        <option value="subtract">Retirer des jours</option>
                        <option value="set">Définir un nouveau solde</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="adjustmentValue">Nombre de jours *</label>
                    <input type="number" id="adjustmentValue" required min="0" step="0.5" placeholder="Ex: 5">
                </div>
                <div class="form-group">
                    <label for="adjustmentReason">Motif de l'ajustement *</label>
                    <textarea id="adjustmentReason" required placeholder="Expliquez la raison de cet ajustement..."></textarea>
                </div>
                <div class="form-group">
                    <label>Nouveau solde</label>
                    <input type="text" id="newBalance" readonly style="background: #e8f5e9; font-weight: bold; font-size: 1.1rem;">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeAdjustBalanceModal()">
                        <i class="fas fa-times"></i>
                        Annuler
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-check"></i>
                        Confirmer l'ajustement
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        var data = <?php echo json_encode($finde); ?>;
const tbody = document.getElementById('recentRequestsBody');
tbody.innerHTML = '';

// --- عرض الطلبات في الجدول ---
data.forEach(demande => {
    tbody.innerHTML += `
        <tr>
            <td>${demande.nom}</td>
            <td>${demande.prenom}</td>
            <td>${demande.post}</td>
            <td>${demande.email}</td>
            <td>${demande.departement}</td>
            <td>${demande.solde}</td>

            <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-primary" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-warning" title="Ajuster solde">
                                            <i class="fas fa-coins"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
        </tr>
    `;
});
        // Fonction pour afficher/masquer la sidebar sur mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        }

        // Fonction pour ouvrir le modal d'ajout d'employé
        function openAddEmployeeModal() {
            document.getElementById('addEmployeeModal').classList.add('active');
        }

        // Fonction pour fermer le modal d'ajout d'employé
        function closeAddEmployeeModal() {
            document.getElementById('addEmployeeModal').classList.remove('active');
            document.getElementById('addEmployeeForm').reset();
        }

        // Fonction pour ouvrir le modal de modification d'employé
        function openEditEmployeeModal() {
            document.getElementById('editEmployeeModal').classList.add('active');
        }

        // Fonction pour fermer le modal de modification d'employé
        function closeEditEmployeeModal() {
            document.getElementById('editEmployeeModal').classList.remove('active');
        }

        // Fonction pour ouvrir le modal d'ajustement de solde
        function openAdjustBalanceModal() {
            document.getElementById('adjustBalanceModal').classList.add('active');
        }

        // Fonction pour fermer le modal d'ajustement de solde
        function closeAdjustBalanceModal() {
            document.getElementById('adjustBalanceModal').classList.remove('active');
            document.getElementById('adjustBalanceForm').reset();
        }

        // Fonction pour afficher une notification
        function showNotification(type, title, message) {
            const notification = document.getElementById('notification');
            const notificationTitle = document.getElementById('notificationTitle');
            const notificationMessage = document.getElementById('notificationMessage');
            
            notification.className = 'notification ' + type;
            notificationTitle.textContent = title;
            notificationMessage.textContent = message;
            notification.classList.add('active');
            
            setTimeout(() => {
                notification.classList.remove('active');
            }, 4000);
        }

        // Gestion du formulaire d'ajout d'employé
        document.getElementById('addEmployeeForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const lastName = document.getElementById('employeeLastName').value;
            const firstName = document.getElementById('employeeFirstName').value;
            
            closeAddEmployeeModal();
            showNotification('success', 'Succès', `L'employé ${firstName} ${lastName} a été ajouté avec succès.`);
        });

        // Gestion du formulaire de modification d'employé
        document.getElementById('editEmployeeForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            closeEditEmployeeModal();
            showNotification('success', 'Succès', 'Les informations de l\'employé ont été mises à jour avec succès.');
        });

        // Gestion du formulaire d'ajustement de solde
        document.getElementById('adjustBalanceForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            closeAdjustBalanceModal();
            showNotification('success', 'Succès', 'Le solde de congés a été ajusté avec succès.');
        });

        // Calcul automatique du nouveau solde lors de l'ajustement
        document.getElementById('adjustmentType').addEventListener('change', calculateNewBalance);
        document.getElementById('adjustmentValue').addEventListener('input', calculateNewBalance);

        function calculateNewBalance() {
            const currentBalance = parseFloat(document.getElementById('currentBalance').value) || 0;
            const adjustmentType = document.getElementById('adjustmentType').value;
            const adjustmentValue = parseFloat(document.getElementById('adjustmentValue').value) || 0;
            let newBalance = currentBalance;

            if (adjustmentType === 'add') {
                newBalance = currentBalance + adjustmentValue;
            } else if (adjustmentType === 'subtract') {
                newBalance = currentBalance - adjustmentValue;
            } else if (adjustmentType === 'set') {
                newBalance = adjustmentValue;
            }

            document.getElementById('newBalance').value = newBalance.toFixed(1) + ' jours';
        }

        // Fonction de recherche d'employés
        document.getElementById('searchEmployee').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Fermer les modals en cliquant à l'extérieur
        window.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal')) {
                e.target.classList.remove('active');
            }
        });

        // Attacher les événements aux boutons du tableau
        document.addEventListener('DOMContentLoaded', function() {
            // Boutons "Modifier"
            document.querySelectorAll('.btn-primary').forEach(btn => {
                btn.addEventListener('click', function() {
                    openEditEmployeeModal();
                });
            });

            // Boutons "Ajuster solde"
            document.querySelectorAll('.btn-warning').forEach(btn => {
                btn.addEventListener('click', function() {
                    const row = this.closest('tr');
                    const name = row.cells[1].textContent + ' ' + row.cells[0].textContent;
                    const balance = parseFloat(row.cells[5].textContent);
                    
                    document.getElementById('balanceEmployeeName').value = name;
                    document.getElementById('currentBalance').value = balance;
                    document.getElementById('newBalance').value = balance + ' jours';
                    
                    openAdjustBalanceModal();
                });
            });

            // Boutons "Supprimer"
            document.querySelectorAll('.btn-danger').forEach(btn => {
                btn.addEventListener('click', function() {
                    if (confirm('Êtes-vous sûr de vouloir supprimer cet employé ?')) {
                        showNotification('success', 'Succès', 'L\'employé a été supprimé avec succès.');
                    }
                });
            });
        });
    </script>
</body>
</html>