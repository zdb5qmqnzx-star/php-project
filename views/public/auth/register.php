<?php
$pageTitle = 'Inscription - VoyagePlan';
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
    <style>
        body.auth-body {
            background: linear-gradient(135deg, #1A2B4A 0%, #2A4066 50%, #C67B4E 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .auth-container {
            width: 100%;
            max-width: 500px;
        }
        .auth-card {
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .auth-header {
            text-align: center;
            margin-bottom: 32px;
        }
        .auth-header .logo {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: #1A2B4A;
            text-decoration: none;
            margin-bottom: 24px;
        }
        .auth-header .logo-icon {
            font-size: 2rem;
            color: #C67B4E;
        }
        .auth-header h1 {
            font-size: 1.8rem;
            color: #1A2B4A;
            margin-bottom: 8px;
        }
        .auth-header p {
            color: #666;
            font-size: 1rem;
        }
        .form-group {
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #1A2B4A;
        }
        .form-input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #EDE8E0;
            border-radius: 12px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        .form-input:focus {
            border-color: #C67B4E;
            outline: none;
        }
        .btn-primary {
            width: 100%;
            padding: 16px;
            background: #C67B4E;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 8px;
        }
        .btn-primary:hover {
            background: #A65D3A;
        }
        .auth-footer {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        .auth-footer a {
            color: #C67B4E;
            font-weight: 600;
            text-decoration: none;
        }
        .auth-footer a:hover {
            text-decoration: underline;
        }
        .alert {
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
        }
        .alert-error {
            background: rgba(229, 57, 53, 0.1);
            color: #E53935;
            border: 1px solid rgba(229, 57, 53, 0.2);
        }
    </style>
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <a href="<?= BASE_URL ?>/" class="logo">
                    <span class="logo-icon">VP</span>
                    <span class="logo-text">VoyagePlan</span>
                </a>
                <h1>Créer un compte</h1>
                <p>Rejoignez VoyagePlan</p>
            </div>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            
            <form class="auth-form" method="POST" action="<?= BASE_URL ?>/register/submit">
                <input type="hidden" name="csrf_token" value="<?= $token ?>">
                <div class="form-group">
                    <label>Nom complet</label>
                    <input type="text" name="name" class="form-input" required placeholder="Votre nom">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-input" required placeholder="votre@email.com">
                </div>
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="tel" name="phone" class="form-input" placeholder="+212 6XX XXX XXX">
                </div>
                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" class="form-input" required minlength="6" placeholder="Minimum 6 caractères">
                </div>
                <div class="form-group">
                    <label>Confirmer le mot de passe</label>
                    <input type="password" name="confirm_password" class="form-input" required placeholder="Confirmez">
                </div>
                <button type="submit" class="btn-primary">Créer mon compte</button>
            </form>
            
            <div class="auth-footer">
                <p>Déjà un compte ? <a href="<?= BASE_URL ?>/login">Se connecter</a></p>
            </div>
        </div>
    </div>
</body>
</html>