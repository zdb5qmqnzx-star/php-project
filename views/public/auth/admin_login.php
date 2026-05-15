<?php
$pageTitle = 'Admin Login - VoyagePlan';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="http://localhost/projetphp/assets/css/style.css">
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-card admin-auth-card">
            <div class="auth-header">
                <a href="<?= BASE_URL ?>/" class="logo">
                    <span class="logo-icon">VP</span>
                    <span class="logo-text">VoyagePlan</span>
                </a>
                <h1>Administration</h1>
                <p>Connectez-vous à l'espace admin</p>
            </div>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            
            <form class="auth-form" method="POST" action="<?= BASE_URL ?>/admin/login/submit">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required placeholder="admin@voyageplan.ma">
                </div>
                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
            </form>
            
            <div class="auth-footer">
                <a href="<?= BASE_URL ?>/">← Retour au site</a>
            </div>
        </div>
    </div>
</body>
</html>
