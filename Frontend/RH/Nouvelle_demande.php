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
    $findeOne = $collection->findOne(['_id'=>$_SESSION['_id']]);
    if($findeOne['type_salaire']!='rh'){
        header("location:../login.php");
        exit;
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Demande</title>
    <link rel="icon" href="../../image/ofppt-logo.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/Nouvelle_demande.css">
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
                <span class="user-name"><?php echo  $findeOne["nom"].' '.$findeOne['prenom']?></span>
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
                <a href="Nouvelle_demande.php" class="active">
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
                <h2>Nouvelle demande de congé</h2>
                <p>Remplissez le formulaire ci-dessous pour soumettre votre demande</p>
            </div>

            <!-- INFO BOX -->
            <div class="info-box">
                <p>
                    <i class="fas fa-info-circle"></i>
                    <strong>Important:</strong> Assurez-vous de vérifier votre solde de congés avant de soumettre une demande. Les demandes sont généralement traitées sous 48 heures.
                </p>
            </div>

            <!-- SOLDE DE CONGÉS -->
            <!-- <div class="solde-card">
                <h3 style="color: white; margin-bottom: 1rem;">
                    <i class="fas fa-wallet"></i> Votre solde de congés
                </h3>
                <div class="solde-grid">
                    <div class="solde-item">
                        <h4><?php echo $findeOne['solde']?></h4>
                        <p>Solde total</p>
                    </div>
                    <div class="solde-item">
                        <h4>10</h4>
                        <p>Jours utilisés</p>
                    </div>
                    <div class="solde-item">
                        <h4>15</h4>
                        <p>Jours restants</p>
                    </div>
                </div>
            </div> -->

            <!-- FORMULAIRE DE DEMANDE -->
            <div class="card">
                <h3>
                    <i class="fas fa-file-alt"></i>
                    Informations de la demande
                </h3>

                <form id="leaveRequestForm" action="../../backend/add_demande.php" method="post">
                    <!-- TYPE DE CONGÉ -->
                    <div class="form-group">
                        <label for="leaveType">
                            Type de congé <span class="required">*</span>
                        </label>
                        <select id="leaveType" name="type" required>
                            <option value="">Sélectionnez un type de congé</option>
                            <option value="annual">Congé Annuel</option>
                            <option value="sick">Congé Maladie</option>
                            <option value="maternity">Congé Maternité</option>
                            <option value="paternity">Congé Paternité</option>
                            <option value="training">Congé Formation</option>
                            <option value="unp aid">Congé Sans Solde</option>
                        </select>
                        <small>Choisissez le type de congé approprié</small>
                    </div>

                    <!-- DATES -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="startDate" >
                                Date de début <span class="required">*</span>
                            </label>
                            <input type="date" id="startDate" name="dateDebut" required>
                            <small>Première journée d'absence</small>
                        </div>

                        <div class="form-group">
                            <label for="endDate" >
                                Date de fin <span class="required">*</span>
                            </label>
                            <input type="date" id="endDate" name = "dateFin" required>
                            <small>Dernière journée d'absence</small>
                        </div>
                    </div>

                    <!-- DURÉE CALCULÉE -->
                    <div class="form-group">
                        <label>Durée totale</label>
                        <input type="text" value="0 jours" name="jour" id="result" readonly style="background: var(--bg-light); cursor: not-allowed;">
                        <small>Calculée automatiquement (jours ouvrables)</small>
                    </div>

                    <!-- MOTIF -->
                    <div class="form-group">
                        <label for="reason">
                            Motif de la demande <span class="required">*</span>
                        </label>
                        <textarea id="reason" rows="4" required placeholder="Décrivez brièvement le motif de votre demande de congé..."></textarea>
                        <small>Minimum 20 caractères</small>
                    </div>

                    <!-- CONTACT PENDANT L'ABSENCE -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="emergencyContact">
                                Contact d'urgence
                            </label>
                            <input type="tel" id="emergencyContact" name="telephone" placeholder="+212 6XX XXX XXX">
                            <small>Numéro joignable pendant l'absence</small>
                        </div>

                        <div class="form-group">
                            <label for="replacement">
                                Remplaçant proposé
                            </label>
                            <input type="text" id="replacement" name="replacement" placeholder="Nom du collègue">
                            <small>Optionnel</small>
                        </div>
                    </div>

                    <!-- PIÈCE JOINTE -->
                    <div class="form-group">
                        <label for="attachment">
                            Pièce justificative
                        </label>
                        <div class="file-upload">
                            <input type="file" id="attachment" name="justificatif" accept=".pdf,.jpg,.jpeg,.png">
                            <label for="attachment" class="file-upload-label">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <div class="file-upload-text">
                                    <p>Cliquez pour ajouter un fichier</p>
                                    <small>PDF, JPG, PNG (Max 5 MB)</small>
                                </div>
                            </label>
                            <div class="file-name" id="fileName">
                                <i class="fas fa-file"></i>
                                <span>Aucun fichier sélectionné</span>
                            </div>
                        </div>
                        <small>Certificat médical obligatoire pour congé maladie de plus de 3 jours</small>
                    </div>

                    <!-- ACTIONS -->
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary btn-lg" onclick="window.location.href='dashboard-employe.php'">
                            <i class="fas fa-times"></i>
                            Annuler
                        </button>
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-paper-plane"></i>
                            Soumettre la demande
                        </button>
                    </div>
                </form>
            </div>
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
        //verifier solde
        var validDays = 0;
        async function calculateDuration() {
        const startInput = document.getElementById('startDate');
        const endInput = document.getElementById('endDate');
        const resultInput = document.getElementById('result');

        if (!startInput.value || !endInput.value) {
            resultInput.value = 'Dates invalides';
            return;
        }

        const startDate = new Date(startInput.value + "T00:00:00");
        const endDate = new Date(endInput.value + "T00:00:00");

        if (isNaN(startDate) || isNaN(endDate) || endDate < startDate) {
            resultInput.value = 'Dates invalides';
            return;
        }

        try {
            // fetch holidays depuis PHP
            const res = await fetch('../../backend/get_holidays.php');
            const holidaysRaw = await res.json(); // ex: {"2025-01-11T00:00:00.000+00:00":1, ...}

            // Normalize keys -> YYYY-MM-DD
            const holidays = {};
            for (let key in holidaysRaw) {
                const d = new Date(key);
                if (!isNaN(d)) {
                    const iso = d.getFullYear() + '-' +
                                String(d.getMonth()+1).padStart(2,'0') + '-' +
                                String(d.getDate()).padStart(2,'0');
                    holidays[iso] = holidaysRaw[key];
                }
            }

            // Calcul des jours ouvrés
            validDays = 0;
            for (let d = new Date(startDate); d <= endDate; d.setDate(d.getDate()+1)) {
                const iso = d.getFullYear() + '-' +
                            String(d.getMonth()+1).padStart(2,'0') + '-' +
                            String(d.getDate()).padStart(2,'0');

                const dayOfWeek = d.getDay();
                const isWeekend = (dayOfWeek === 0 || dayOfWeek === 6);

                if (!isWeekend && !(iso in holidays)) {
                    validDays++;
                }
            }

            resultInput.value = validDays + ' jour' + (validDays > 1 ? 's' : '');
            } catch (err) {
                console.error(err);
                resultInput.value = 'Erreur récupération holidays';
            }
        }


        // Form Submission
        document.getElementById('leaveRequestForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const res = await fetch("../../backend/verifier_solde.php");
            const solde_text = await res.json() ;
            const solde = parseInt(solde_text);
            
            // Show notification
            if(validDays>solde || validDays == 0){
                alert('Solde insuffisant !');
                return;
            }
            const notification = document.getElementById('notification');
            document.getElementById('notificationTitle').textContent = 'Succès';
            document.getElementById('notificationMessage').textContent = 'Votre demande de congé a été soumise avec succès';
            notification.className = 'notification success active';
            setTimeout(() => {
                notification.classList.remove('active');
                this.submit();
            }, 3000);
        });

        // Close notification on click
        document.getElementById('notification').addEventListener('click', function() {
            this.classList.remove('active');
        });
    </script>
</body>
</html>