<?php
    require("../../backend/connection.php");
    session_start();
    if(empty($_SESSION['_id'])) {
    header("Location: ../login.php");
    exit;
}
    $users = $db->users;
    $departements = $users->distinct("departement");
    $departements = array_filter(array_map(function($d) {
        return trim(strtolower($d)); // نحيد المسافات ونوحد الكتابة
    }, $departements));

    $departements = array_unique($departements); // نضمن التفرّد
    $count = count($departements);
    $count_users = $users->countDocuments();
    $cursor = $db->Demande->find();
   $finde = iterator_to_array($users->find());
$finde = array_map(function($employe) {
    $employe['_id'] = (string)$employe['_id'];
    return $employe;
}, $finde);

$cursor_rh = $db->Demande->find(["user_id" => $_SESSION['_id']]);
$finde_rh = iterator_to_array($cursor_rh);
// verifie demande en attend
$hasPending = false;
foreach ($finde_rh as $demande) {
    if ($demande['status'] === 'en attente') {
        $hasPending = true;
        break;
    }
}
$totalDays = 0;

foreach ($cursor as $demande) {
    if (isset($demande['validDays'])) {

        preg_match('/\d+/', $demande['validDays'], $matches);
        if (isset($matches[0])) {
            $totalDays += (int)$matches[0];
        }
    }
}
// نجبد المستخدمين الجدد (آخر 3)
$usersCollection = $db->users;
$recentUsers = $usersCollection->find([], [
    'sort' => ['_id' => -1],  // ترتيب تنازلي (الأحدث أولاً)
    'limit' => 3
]);

// نحول الكيرسور لآري باش نسهل العرض
$recentUsers = iterator_to_array($recentUsers);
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
    <h3 style="margin-bottom: 1rem; color: var(--primary-color);">
        Employés récemment ajoutés
    </h3>

    <?php foreach ($recentUsers as $user): ?>
        <div class="employee-card">
            <div class="employee-avatar">
                <?php 
                    // أول حرفين من الاسم واللقب
                    echo strtoupper(substr($user['prenom'], 0, 1) . substr($user['nom'], 0, 1)); 
                ?>
            </div>
            <div class="employee-info">
                <h4><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></h4>
                <p><i class="fas fa-briefcase"></i> 
                    <?= htmlspecialchars($user['poste'] ?? 'Non spécifié') ?> - 
                    <?= htmlspecialchars($user['departement'] ?? 'N/A') ?>
                </p>
            </div>
            <span class="badge badge-active">Nouveau</span>
        </div>
    <?php endforeach; ?>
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
                        <input type="text" id="employeeLastName" name="nom" required placeholder="Ex: Alami">
                    </div>
                    <div class="form-group">
                        <label for="employeeFirstName">Prénom *</label>
                        <input type="text" id="employeeFirstName" name="prenom" required placeholder="Ex: Fatima">
                    </div>
                </div>
                <div class="form-group">
                    <label for="employeeEmail">Email professionnel *</label>
                    <input type="email" id="employeeEmail" name="email" required placeholder="prenom.nom@entreprise.com">
                </div>
                <div class="form-group">
                    <label for="employeeEmail">Password *</label>
                    <input type="password" id="employepassword" name="password" required placeholder="Ex: pass123">
                </div>
                <div class="form-group">
                    <label for="employeeAdress">Adress *</label>
                    <input type="text" id="employeAdress" name="Adress" required placeholder="Ex: Laayoune">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="employeePosition">Poste *</label>
                        <input type="text" id="employeePosition" name="poste" required placeholder="Ex: Développeur Full Stack">
                    </div>
                    <div class="form-group">
                        <label for="employeeDepartment">Département *</label>
                        <select id="employeeDepartment" name="departement" required>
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
                        <input type="number" id="employeeBalance" name="solde" required min="0" step="0.5" value="0" placeholder="25">
                    </div>
                </div>
                <div class="form-group">
                    <label for="employeeHireDate">Date d'embauche *</label>
                    <input type="date" id="employeeHireDate" name="hireDate" required>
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
                <input type="hidden" name="_id">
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
                            <option value="Ressources Humaines">Ressources Humaines</option>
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
        function openAddEmployeeModal() {
    document.getElementById("addEmployeeModal").style.display = "flex";
}
function closeAddEmployeeModal() {
    document.getElementById("addEmployeeModal").style.display = "none";
}

// فتح وإغلاق مودال التعديل
function openEditEmployeeModal() {
    document.getElementById("editEmployeeModal").style.display = "flex";
}
function closeEditEmployeeModal() {
    document.getElementById("editEmployeeModal").style.display = "none";
}

// فتح وإغلاق مودال تعديل الرصيد
function openAdjustBalanceModal() {
    document.getElementById("adjustBalanceModal").style.display = "flex";
}
function closeAdjustBalanceModal() {
    document.getElementById("adjustBalanceModal").style.display = "none";
}

// إغلاق المودال عند الضغط على زر الإغلاق أو خارج المودال
window.addEventListener("click", function(e) {
    ["addEmployeeModal","editEmployeeModal","adjustBalanceModal"].forEach(id => {
        const modal = document.getElementById(id);
        if(e.target === modal) modal.style.display = "none";
    });
});
async function chargerEmployes() {
    const tbody = document.getElementById("recentRequestsBody");
    tbody.innerHTML = "";

    try {
        var data = <?php echo json_encode(array_values($finde)); ?>;
        data.forEach(employe => {
            tbody.innerHTML += `
            <tr data-id="${employe._id}">
                <td>${employe.nom}</td>
                <td>${employe.prenom}</td>
                <td>${employe.poste}</td>
                <td>${employe.email}</td>
                <td>${employe.departement}</td>
                <td>${employe.solde}</td>
                <td>
                    <div class="action-buttons">
                        <button class="btn btn-sm btn-primary" title="Modifier"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger" title="Supprimer"><i class="fas fa-trash"></i></button>
                    </div>
                </td>
            </tr>
            `;
        });

    } catch (error) {
        console.error("Erreur de chargement:", error);
    }
}
document.getElementById('addEmployeeForm').addEventListener('submit', async function(e){
    e.preventDefault();

    const form = this;
    const formData = new FormData(form);

    try {
        const response = await fetch("../../backend/add_user.php", {
            method: "POST",
            body: formData
        });

        const result = await response.json();  // PHP ghadi yreturn JSON

        if(result.success){
            alert(" Employé ajouté avec succès !");
            form.reset();
            closeAddEmployeeModal();
            chargerEmployes();  // reload tableau
            window.location.href = "Gestion-des-employés.php";

        } else {
            alert(" Erreur: " + result.message);
        }
    } catch(err){
        console.error("Erreur lors de l'ajout:", err);
    }
});

//  Event Delegation للزرار تعديل وحذف
document.getElementById("recentRequestsBody").addEventListener("click", function(e) {
    const btn = e.target.closest(".btn");
    if (!btn) return;

    const row = btn.closest("tr");
    const id = row.dataset.id;
    const cells = row.querySelectorAll("td");

    if(btn.classList.contains("btn-primary")) { // تعديل
        document.getElementById('editEmployeeLastName').value = cells[0].textContent.trim();
        document.getElementById('editEmployeeFirstName').value = cells[1].textContent.trim();
        document.getElementById('editEmployeePosition').value = cells[2].textContent.trim();
        document.getElementById('editEmployeeEmail').value = cells[3].textContent.trim();
        document.getElementById('editEmployeeDepartment').value = cells[4].textContent.trim();
        document.getElementById('editEmployeeBalance').value = parseFloat(cells[5].textContent.trim());
        document.getElementById('editEmployeeForm').dataset.id = id;
        openEditEmployeeModal();
    }

    if(btn.classList.contains("btn-danger")) { // حذف
         if(confirm("Voulez-vous vraiment supprimer cet employé ?")) {
            fetch("../../backend/delete_user.php", {
                method: "POST",
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify({id})
            })
            .then(res => res.json())
            .then(result => {
                if(result.success) {
                    alert("✔️ Employé supprimé !");
                    chargerEmployes(); // إعادة تحميل الجدول
                    window.location.href = "Gestion-des-employés.php";

                } else {
                    alert("❌ Erreur: " + result.message);
                }
            })
            .catch(err => console.error(err));
        }
    }
});

// ✅ عند إرسال الفورم ديال التعديل
document.getElementById('editEmployeeForm').addEventListener('submit', async function(e){
    e.preventDefault();
    const id = this.dataset.id;
        console.log("ID sélectionné:", id); // هاد الخط مهم باش تشوف واش كيتعمر
    const dataToSend = {
    id: id,
    nom: document.getElementById('editEmployeeLastName').value.trim(),
    prenom: document.getElementById('editEmployeeFirstName').value.trim(),
    poste: document.getElementById('editEmployeePosition').value.trim(),
    email: document.getElementById('editEmployeeEmail').value.trim(),
    departement: document.getElementById('editEmployeeDepartment').value,
    solde: parseFloat(document.getElementById('editEmployeeBalance').value)
};


    const formData = new FormData(this);
    formData.append('id', id);

    try {
        const response = await fetch("../../backend/edit_user.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(dataToSend)
});
const result = await response.json();     // غادي يفشل إلا ما كانش JSON صحيح
        
        if(result.success){
            alert("✔️ Employé modifié avec succès !");
            closeEditEmployeeModal();
            chargerEmployes();
            window.location.href = "Gestion-des-employés.php";
        } else {
            alert("❌ Erreur: " + result.message);
        }
    } catch(err){
        console.error("Erreur lors de la mise à jour:", err);
    }
});


// 🔥 تحميل المستخدمين عند فتح الصفحة
document.addEventListener('DOMContentLoaded', chargerEmployes);
</script>


</body>
</html>