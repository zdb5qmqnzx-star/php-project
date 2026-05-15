<?php
if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    $scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    define('BASE_URL', $protocol . $host . ($scriptDir === '' ? '' : $scriptDir));
    define('ASSETS_URL', BASE_URL . '/assets/');
}

$currentPage = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
$user = authUser();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'VoyagePlan - Planifiez Votre Voyage Parfait' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="http://localhost/projetphp/assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-inner container">
            <a href="<?= BASE_URL ?>/" class="navbar-brand">
                <span class="logo-icon">VP</span>
                <span class="logo-text">VoyagePlan</span>
            </a>
            <button class="navbar-mobile-toggle" onclick="toggleMenu()">
                <span></span><span></span><span></span>
            </button>
            <ul class="navbar-nav">
                <li class="navbar-nav-item"><a href="<?= BASE_URL ?>/" class="navbar-nav-link <?= $currentPage === '/' ? 'active' : '' ?>">Accueil</a></li>
                <li class="navbar-nav-item"><a href="<?= BASE_URL ?>/destinations" class="navbar-nav-link <?= strpos($currentPage, 'destination') !== false ? 'active' : '' ?>">Destinations</a></li>
                <li class="navbar-nav-item"><a href="<?= BASE_URL ?>/hotels" class="navbar-nav-link <?= $currentPage === '/hotels' ? 'active' : '' ?>">Hôtels</a></li>
                <li class="navbar-nav-item"><a href="<?= BASE_URL ?>/restaurants" class="navbar-nav-link <?= $currentPage === '/restaurants' ? 'active' : '' ?>">Restaurants</a></li>
                <li class="navbar-nav-item"><a href="<?= BASE_URL ?>/transports" class="navbar-nav-link <?= $currentPage === '/transports' ? 'active' : '' ?>">Transports</a></li>
                <li class="navbar-nav-item"><a href="<?= BASE_URL ?>/activities" class="navbar-nav-link <?= $currentPage === '/activities' ? 'active' : '' ?>">Activités</a></li>
                <li class="navbar-nav-item"><a href="<?= BASE_URL ?>/budget-planner" class="navbar-nav-link <?= $currentPage === '/budget-planner' ? 'active' : '' ?>">Planifier</a></li>
            </ul>
<div class="navbar-actions">
                <?php if (isLoggedIn()): ?>
                    <div class="user-menu">
                        <button class="user-btn">
                            <?php 
                            $userAvatar = $user['avatar'] ?? null;
                            $avatarImg = null;
                            if ($userAvatar) {
                                if (strpos($userAvatar, 'http') === 0) {
                                    $avatarImg = $userAvatar;
                                } elseif (strpos($userAvatar, '/uploads/') === 0) {
                                    $avatarImg = BASE_URL . $userAvatar;
                                } else {
                                    $avatarImg = BASE_URL . '/uploads/avatars/' . $userAvatar;
                                }
                            }
                            ?>
                            <?php if ($avatarImg): ?>
                            <img src="<?= $avatarImg ?>" class="user-avatar" style="width:32px;height:32px;border-radius:50%;object-fit:cover;">
                            <?php else: ?>
                            <span class="user-avatar"><?= strtoupper(substr($user['name'] ?? 'U', 0, 1)) ?></span>
                            <?php endif; ?>
                            <span class="user-name"><?= htmlspecialchars($user['name'] ?? '') ?></span>
                        </button>
                        <div class="dropdown">
                            <a href="<?= BASE_URL ?>/profile">Mon Profil</a>
                            <a href="<?= BASE_URL ?>/cart">Mon Panier</a>
                            <a href="<?= BASE_URL ?>/my-tickets">Mes Billets</a>
                            <a href="<?= BASE_URL ?>/logout" class="logout">Deconnexion</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/login" class="btn-login">Connexion</a>
                    <a href="<?= BASE_URL ?>/register" class="btn-register">S'inscrire</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="toast toast-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="toast toast-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    
    <main class="main-content">
    <?= $content ?? '' ?>
