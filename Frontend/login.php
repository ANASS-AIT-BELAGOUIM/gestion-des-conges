<?php 
if(isset($_GET['Error'])){
    echo "<script>alert('password or email not correct')</script>";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="icon" type="image" href="../image/ofppt-logo.png">
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="logo"><img src="../image/ofppt-logo.png" alt="ofppt logo"></div>
            <p class="login-subtitle">Gestion des Congés</p>
        </div>

        <div id="errorMessage" class="error-message"></div>
        <div id="successMessage" class="success-message"></div>

        <form id="loginForm" method="post" action="../backend/login.php">
            <div class="form-group">
                <label class="form-label">Email / Identifiant</label>
                <span class="input-icon">📧</span>
                <input 
                    type="email" 
                    id="email" 
                    class="form-input" 
                    placeholder="votre.email@ofppt.ma"
                    required 
                    autocomplete="email"
                    name="email"
                />
            </div>

            <div class="form-group">
                <label class="form-label">Mot de passe</label>
                <span class="input-icon">🔒</span>
                <input 
                    type="password" 
                    id="password" 
                    class="form-input" 
                    placeholder="••••••••"
                    required 
                    autocomplete="current-password"
                    name="password"
                />
            </div>

            <button type='submit' class='btn-login'>
                Se connecter
            </button>
        </form>

        <div class="forgot-password">
            <a href="#" >Mot de passe oublié ?</a>
        </div>

        <!-- <div class="demo-accounts">
            <strong>🔑 Comptes de test disponibles :</strong>
            <div class="demo-account">
                <span class="demo-label">RH :</span>
                <span>rh@ofppt.ma / rh123</span>
            </div>
            <div class="demo-account">
                <span class="demo-label">Employé :</span>
                <span>employe@ofppt.ma / emp123</span>
            </div>
        </div> -->
    </div>
 
</body>
</html>