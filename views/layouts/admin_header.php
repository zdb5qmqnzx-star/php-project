<?php
if (!isAdmin()) {
    redirect('/');
}
$currentPage = $_SERVER['REQUEST_URI'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin - VoyagePlan' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="http://localhost/projetphp/assets/css/style.css">
    <style>
        .nav-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 6px;
            color: white;
            font-weight: 700;
            font-size: 12px;
            margin-right: 10px;
        }
        .admin-nav a {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: #555;
            text-decoration: none;
            border-radius: 8px;
            margin: 4px 8px;
            transition: all 0.2s;
            font-weight: 500;
        }
        .admin-nav a:hover {
            background: #f5f5f5;
            color: #1A2B4A;
        }
        .admin-nav a.active {
            background: #1A2B4A;
            color: white;
        }
        .admin-nav a.active .nav-icon {
            background: white !important;
            color: #1A2B4A;
        }
    </style>
</head>
<body class="admin-body">
    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <div class="admin-logo">
                <a href="<?= BASE_URL ?>/admin">
                    <span class="logo-icon">VP</span>
                    <span class="logo-text">VoyagePlan</span>
                </a>
            </div>
<nav class="admin-nav">
                <a href="<?= BASE_URL ?>/admin" class="<?= $currentPage === '/admin' ? 'active' : '' ?>">
                    <span class="nav-icon" style="background:#4CAF50;">D</span> Dashboard
                </a>
                <a href="<?= BASE_URL ?>/admin/destinations" class="<?= strpos($currentPage, 'destinations') !== false ? 'active' : '' ?>">
                    <span class="nav-icon" style="background:#2196F3;">M</span> Destinations
                </a>
                <a href="<?= BASE_URL ?>/admin/hotels" class="<?= strpos($currentPage, 'hotels') !== false ? 'active' : '' ?>">
                    <span class="nav-icon" style="background:#FF9800;">H</span> Hotels
                </a>
                <a href="<?= BASE_URL ?>/admin/restaurants" class="<?= strpos($currentPage, 'restaurants') !== false ? 'active' : '' ?>">
                    <span class="nav-icon" style="background:#E91E63;">R</span> Restaurants
                </a>
                <a href="<?= BASE_URL ?>/admin/transports" class="<?= strpos($currentPage, 'transports') !== false ? 'active' : '' ?>">
                    <span class="nav-icon" style="background:#9C27B0;">T</span> Transports
                </a>
                <a href="<?= BASE_URL ?>/admin/activities" class="<?= strpos($currentPage, 'activities') !== false ? 'active' : '' ?>">
                    <span class="nav-icon" style="background:#00BCD4;">A</span> Activites
                </a>
                <a href="<?= BASE_URL ?>/admin/users" class="<?= strpos($currentPage, 'users') !== false ? 'active' : '' ?>">
                    <span class="nav-icon" style="background:#607D8B;">U</span> Utilisateurs
                </a>
                <div class="divider"></div>
                <a href="<?= BASE_URL ?>/" target="_blank">
                    <span class="nav-icon" style="background:#795548;">S</span> Voir le site
                </a>
                <a href="<?= BASE_URL ?>/admin/logout">
                    <span class="nav-icon" style="background:#F44336;">X</span> Deconnexion
                </a>
            </nav>
        </aside>
        <main class="admin-main">
            <header class="admin-header">
                <h1><?= $pageTitle ?? 'Dashboard' ?></h1>
                <div class="admin-user">
                    <span>Administrateur</span>
                </div>
            </header>
            <div class="admin-content">
            <?= $content ?? '' ?>