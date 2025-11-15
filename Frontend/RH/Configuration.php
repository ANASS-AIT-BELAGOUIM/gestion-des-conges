<?php
session_start();

// منع الوصول إلا للمستخدمين مسجلين
if (!isset($_SESSION["_id"])) {
    header("Location: ../login.php"); // عدل المسار حسب مكان الصفحة
    exit();
}
$msg = '';
if (isset($_GET['msg'])) {
    $msg = htmlspecialchars($_GET['msg']);
}

// منع الكاش باش متقدرش ترجع للصفحة بعد logout
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuration</title>
    <link rel="icon" href="../../image/ofppt-logo.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/Configuration.css">
    <style>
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
            border-bottom: 2px solid #ddd;
        }

        .modal-header h3 {
            color: #2c3e50;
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
            color: #e74c3c;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-group label {
            font-weight: 600;
            color: #2c3e50;
            display: block;
            margin-bottom: 0.5rem;
        }

        .form-control {
            width: 100%;
            padding: 0.7rem;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 1rem;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .btn {
            padding: 0.7rem 1.2rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-primary {
            background-color: #3498db;
            color: white;
        }

        .btn-secondary {
            background-color: #95a5a6;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2980b9;
        }

        .btn-secondary:hover {
            background-color: #7f8c8d;
        }
        /* Center the modal vertically and horizontally */
#editHolidayModal .modal-dialog {
    position: fixed;                /* Fix it in the viewport */
    top: 50%;                       /* Center vertically */
    left: 50%;                      /* Center horizontally */
    transform: translate(-50%, -50%); /* True center */
    margin: 0;                      /* Remove default Bootstrap margin */
    max-width: 600px;               /* Optional width limit */
    width: 90%;                     /* Responsive width */
}

/* Make modal content scrollable if it’s too tall */
#editHolidayModal .modal-content {
    max-height: 80vh;               /* 80% of viewport height */
    overflow-y: auto;               /* Scroll if content exceeds viewport */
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
                <a href="Validation-des-demandes.php">
                    <i class="fas fa-clipboard-list"></i>
                    Validation de demande
                </a>
                <a href="Nouvelle_demande.php" data-section="config">
                    <i class="fa-solid fa-plus"></i>
                    Nouvelle demande
                </a>
                <a href="Configuration.php" class="active">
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
                <h2>Configuration du Système</h2>
                <p>Gérez les paramètres de l'application de gestion des congés</p>
            </div>

            <!-- INFO BOX -->
            <div class="info-box">
                <p>
                    <i class="fas fa-info-circle"></i>
                    <strong>Important:</strong> Les modifications apportées ici affecteront tous les utilisateurs du système.
                </p>
            </div>

            <!-- TABS -->
            <div class="tabs">
                <button class="tab active" onclick="switchTab('holidays')">
                    <i class="fas fa-calendar-day"></i> Jours Fériés
                </button>
                <button class="tab" onclick="switchTab('leave-types')">
                    <i class="fas fa-list"></i> Types de Congés
                </button>
                <button class="tab" onclick="switchTab('settings')">
                    <i class="fas fa-sliders-h"></i> Paramètres
                </button>
            </div>

            <!-- TAB 1: JOURS FÉRIÉS -->
            <div id="holidays-tab" class="tab-content active">
                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                        <h3 style="color: var(--primary-color);">
                            <i class="fas fa-calendar-alt"></i> Jours Fériés 2025
                        </h3>




















                        <button id="openModalBtn" class="btn btn-primary"> Ajouter un jour férié</button>
                    </div><!-- زر باش يفتح المودال -->


                    <!-- MODAL -->
                    <div id="holidayModal" class="modal">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h3>Ajouter un jour férié</h3>
                                <button class="close-btn" id="closeModalBtn">&times;</button>
                            </div>

                            <form action="../../backend/add_special_day.php" method="POST" class="holiday-form">
                                <div class="form-group">
                                    <label for="titre">Titre</label>
                                    <input
                                        type="text"
                                        name="titre"
                                        id="titre"
                                        class="form-control"
                                        placeholder="Exemple: Jour de l'Indépendance"
                                        required>
                                </div>

                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea
                                        name="description"
                                        id="description"
                                        class="form-control"
                                        placeholder="Exemple: Journée nationale pour célébrer l'indépendance"
                                        required></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="date">Date</label>
                                    <input
                                        type="date"
                                        name="date"
                                        id="date"
                                        class="form-control"
                                        required>
                                </div>

                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Ajouter</button>

                                    <button type="button" id="cancelBtn" class="btn btn-secondary">Annuler</button>

                                </div>
                            </form>
                        </div>
                    </div>






                    <div id="holidaysList">
                        <div class="list-item">
                            <div class="list-item-info">
                                <div class="list-item-icon holiday">
                                    <i class="fas fa-calendar-day"></i>
                                </div>
                                <div>
                                    <strong style="color: var(--primary-color);">Jour de l'An</strong>
                                    <p style="color: #7f8c8d; font-size: 0.85rem; margin-top: 0.2rem;">01 janvier 2025</p>
                                </div>
                            </div>
                            <div class="list-item-actions">
                                <button class="btn btn-sm btn-primary" onclick="editHoliday(1)" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteHoliday(1)" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>






            <!-- TAB 2: TYPES DE CONGÉS -->
            <div id="leave-types-tab" class="tab-content">
                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                        <h3 style="color: var(--primary-color);">
                            <i class="fas fa-list-ul"></i> Types de Congés
                        </h3>
                        <button class="button-nouvelle" onclick="openLeaveTypeModal()">
                            <i class="fas fa-plus"></i>
                            Ajouter un type
                        </button>
                    </div>

                    <div id="leaveTypesList">
                        <div class="list-item">
                            <div class="list-item-info">
                                <div class="list-item-icon leave-type">
                                    <i class="fas fa-umbrella-beach"></i>
                                </div>
                                <div>
                                    <strong style="color: var(--primary-color);">Congé Annuel</strong>
                                    <p style="color: #7f8c8d; font-size: 0.85rem; margin-top: 0.2rem;">Congé payé standard - 25 jours par an</p>
                                </div>
                            </div>
                            <div class="list-item-actions">
                                <button class="btn btn-sm btn-primary" onclick="editLeaveType(1)" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteLeaveType(1)" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="list-item">
                            <div class="list-item-info">
                                <div class="list-item-icon leave-type">
                                    <i class="fas fa-briefcase-medical"></i>
                                </div>
                                <div>
                                    <strong style="color: var(--primary-color);">Congé Maladie</strong>
                                    <p style="color: #7f8c8d; font-size: 0.85rem; margin-top: 0.2rem;">Avec certificat médical obligatoire</p>
                                </div>
                            </div>
                            <div class="list-item-actions">
                                <button class="btn btn-sm btn-primary" onclick="editLeaveType(2)" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteLeaveType(2)" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="list-item">
                            <div class="list-item-info">
                                <div class="list-item-icon leave-type">
                                    <i class="fas fa-baby"></i>
                                </div>
                                <div>
                                    <strong style="color: var(--primary-color);">Congé Maternité/Paternité</strong>
                                    <p style="color: #7f8c8d; font-size: 0.85rem; margin-top: 0.2rem;">Selon la législation en vigueur</p>
                                </div>
                            </div>
                            <div class="list-item-actions">
                                <button class="btn btn-sm btn-primary" onclick="editLeaveType(3)" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteLeaveType(3)" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- TAB 3: PARAMÈTRES -->
            <div id="settings-tab" class="tab-content">
                <div class="card">
                    <h3 style="color: var(--primary-color); margin-bottom: 1.5rem;">
                        <i class="fas fa-sliders-h"></i> Paramètres du Système
                    </h3>

                    <div class="settings-item">
                        <div class="settings-info">
                            <h4>Durée maximale des congés</h4>
                            <p>Définissez la durée maximale (en jours) pour les demandes de congés.</p>
                        </div>
                        <input type="number" id="maxLeaveDuration" value="30" min="1" style="width: 80px; padding: 0.5rem; border: 1px solid var(--border-color); border-radius: 5px;">
                    </div>
                    <div class="settings-item">
                        <div class="settings-info">
                            <h4>Notification par e-mail</h4>
                            <p>Activer ou désactiver les notifications par e-mail pour les demandes de congés.</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" id="emailNotifications" checked>
                            <span class="slider"></span>
                        </label>
                    </div>
                    <div class="settings-item">
                        <div class="settings-info">
                            <h4>Politique de validation</h4>
                            <p>Choisissez si les demandes de congés nécessitent une validation manuelle ou automatique.</p>
                        </div>
                        <select id="validationPolicy" style="padding: 0.5rem; border: 1px solid var(--border-color); border-radius: 5px;">
                            <option value="manual" selected>Validation Manuelle</option>
                            <option value="automatic">Validation Automatique</option>
                        </select>
                    </div>
                    <div class="modal-footer" style="margin-top: 2rem;">
                        <button class="btn btn-secondary" onclick="resetSettings()">Réinitialiser</button>
                        <button class="btn btn-success" onclick="saveSettings()">Enregistrer les modifications</button>
                    </div>
                </div>
            </div>
        </main>
    </div>
    

<!-- Edit Holiday Modal -->
<div class="modal fade" id="editHolidayModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered"> <!-- vertically centered -->
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header border-bottom-0">
        <h5 class="modal-title fw-bold">Modifier un jour férié</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body">
        <form id="editHolidayForm">

          <input type="hidden" id="edit_id">

          <div class="mb-3">
            <label class="form-label fw-semibold">Titre</label>
            <input type="text" class="form-control" id="edit_titre" placeholder="Entrez le titre">
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Description</label>
            <textarea class="form-control" id="edit_description" placeholder="Entrez la description"></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Date</label>
            <input type="date" class="form-control" id="edit_date">
          </div>

        </form>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer border-top-0">
        <button type="button" class="btn btn-primary" onclick="updateHoliday()">Enregistrer</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
      </div>

    </div>
  </div>
</div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var msg = "<?php echo $msg; ?>";
        if (msg) {
            showNotification('success', 'Succès', msg);
        }
        // Toggle sidebar for mobile
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        // Switch between tabs
        function switchTab(tabName) {
            const tabs = document.querySelectorAll('.tab');
            const tabContents = document.querySelectorAll('.tab-content');

            tabs.forEach(tab => {
                tab.classList.remove('active');
            });

            tabContents.forEach(content => {
                content.classList.remove('active');
            });

            document.getElementById(tabName + '-tab').classList.add('active');
            event.currentTarget.classList.add('active');
        }

        // Show notification
        function showNotification(type, title, message) {
            const notification = document.getElementById('notification');
            const notificationTitle = document.getElementById('notificationTitle');
            const notificationMessage = document.getElementById('notificationMessage');
            const notificationIcon = notification.querySelector('.notification-icon');

            notification.className = 'notification active ' + type;
            notificationTitle.textContent = title;
            notificationMessage.textContent = message;

            if (type === 'success') {
                notificationIcon.className = 'notification-icon fas fa-check-circle';
            } else if (type === 'error') {
                notificationIcon.className = 'notification-icon fas fa-exclamation-circle';
            } else if (type === 'warning') {
                notificationIcon.className = 'notification-icon fas fa-exclamation-triangle';
            }

            setTimeout(() => {
                notification.classList.remove('active');
            }, 3000);
        }
        const openBtn = document.getElementById('openModalBtn');
        const closeBtn = document.getElementById('closeModalBtn');
        const modal = document.getElementById('holidayModal');

        // فتح المودال
        openBtn.addEventListener('click', () => {
            modal.classList.add('active');
        });

        // إغلاق المودال
        closeBtn.addEventListener('click', () => {
            modal.classList.remove('active');
        });

        // إغلاق المودال إذا ضغط خارج المحتوى
        window.addEventListener('click', (e) => {
            if (e.target === modal) modal.classList.remove('active');
        });
        // put this inside your DOMContentLoaded block (or after elements exist)
        document.addEventListener("DOMContentLoaded", function() {
            const modal = document.getElementById('holidayModal');
            const cancelBtn = document.getElementById('cancelBtn');
            const holidayForm = document.querySelector('.holiday-form'); // or use form id

            cancelBtn.addEventListener('click', () => {
                // optional: reset the form fields
                if (holidayForm) holidayForm.reset();

                // close the modal
                modal.classList.remove('active');
            });
        });



function loadHolidays() {
    fetch("../../backend/get_holidayss.php")
        .then(res => res.json())
        .then(data => {
            let container = document.getElementById("holidaysList");
            container.innerHTML = "";

            data.forEach(holidays => {

                const dateObj = new Date(holidays.date);
                const options = { day: '2-digit', month: 'long', year: 'numeric' };
                const formattedDate = dateObj.toLocaleDateString('fr-FR', options);

                container.innerHTML += `
                    <div class="list-item">
                        <div class="list-item-info">
                            <div class="list-item-icon holiday">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                            <div>
                                <strong style="color: var(--primary-color);">
                                    ${holidays.titre}
                                </strong>
                                <p style="color: #7f8c8d; font-size: 0.85rem; margin-top: 0.2rem;">
                                    ${formattedDate}
                                </p>
                            </div>
                        </div>

                        <!-- 🔥 أزرار التعديل والحذف بنفس الستايل الأصلي -->
                        <div class="list-item-actions">
                            <button class="btn btn-sm btn-primary" onclick="editHoliday('${holidays._id}')" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </button>

                            <button class="btn btn-sm btn-danger" onclick="deleteHoliday('${holidays._id}')" title="Supprimer">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
            });
        })
        .catch(err => console.error("Error loading holidays:", err));
}

loadHolidays();

function editHoliday(id) {
    fetch("../../backend/get_one_holiday.php?id=" + id)
        .then(res => res.json())
        .then(data => {
            if (data.error) {
                alert("Error: " + data.error);
                return;
            }

            document.getElementById("edit_id").value = data.id;
document.getElementById("edit_titre").value = data.titre; // matches MongoDB
document.getElementById("edit_description").value = data.description;
document.getElementById("edit_date").value = data.date;


            let modal = new bootstrap.Modal(document.getElementById("editHolidayModal"));
            modal.show();
        })
        .catch(err => console.error("Fetch error:", err));
}






function deleteHoliday(id) {
    // Confirm delete
    if (confirm("Are you sure you want to delete this holiday?")) {
        window.location.href = "../../backend/delete_holiday.php?id=" + id;
    }
}
function updateHoliday() {
    let formData = new FormData();
    formData.append("id", document.getElementById("edit_id").value);
    formData.append("titre", document.getElementById("edit_titre").value); // matches HTML & MongoDB
    formData.append("description", document.getElementById("edit_description").value);
    formData.append("date", document.getElementById("edit_date").value);

    fetch("../../backend/update_holiday.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(msg => {
        if (msg === "OK") {
            alert("Holiday updated!");
            location.reload();
        } else {
            alert("Update failed: " + msg);
        }
    });
}



    </script>
</body>

</html>