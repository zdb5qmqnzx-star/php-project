<?php
$pageTitle = 'Mon Profil - VoyagePlan';
$user = authUser();

$userAvatar = $user['avatar'] ?? null;
$avatarUrl = null;
if ($userAvatar) {
    // If it starts with http, it's already a full URL, otherwise prepend the base path
    if (strpos($userAvatar, 'http') === 0) {
        $avatarUrl = $userAvatar;
    } elseif (strpos($userAvatar, '/uploads/') === 0) {
        $avatarUrl = BASE_URL . $userAvatar;
    } else {
        $avatarUrl = BASE_URL . '/uploads/avatars/' . $userAvatar;
    }
}
?>

<style>
.profile-avatar-section {
    text-align: center;
    margin-bottom: 30px;
}
.profile-avatar-large {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: linear-gradient(135deg, #1A2B4A 0%, #2D4A7C 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 3rem;
    color: white;
    font-weight: 700;
    overflow: hidden;
    position: relative;
}
.profile-avatar-large img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.upload-btn {
    display: inline-block;
    padding: 10px 20px;
    background: #C67B4E;
    color: white;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
    transition: background 0.3s;
}
.upload-btn:hover {
    background: #A85D34;
}
#avatar-input {
    display: none;
}
.preview-section {
    margin-top: 15px;
    text-align: center;
}
</style>

<section class="page-header">
    <div class="container">
        <h1>Mon <em>Profil</em></h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="profile-page">
            <div class="profile-sidebar">
                <div class="profile-sidebar-card">
                    <div class="profile-avatar-section">
                        <div class="profile-avatar-large">
                            <?php if ($avatarUrl): ?>
                            <img src="<?= $avatarUrl ?>" alt="Avatar">
                            <?php else: ?>
                            <span><?= strtoupper(substr($user['name'], 0, 1)) ?></span>
                            <?php endif; ?>
                        </div>
                        <form method="POST" action="<?= BASE_URL ?>/profile/update-avatar" enctype="multipart/form-data" style="display:inline;">
                            <label for="avatar-input" class="upload-btn" style="cursor:pointer;">
                                Photo Changer la photo
                            </label>
                            <input type="file" id="avatar-input" name="avatar_file" accept="image/*" style="display:none;" onchange="this.form.submit()">
                        </form>
                    </div>
                    <h3 class="profile-name"><?= htmlspecialchars($user['name']) ?></h3>
                    <p class="profile-email"><?= htmlspecialchars($user['email']) ?></p>
                </div>
                
                <div class="profile-nav-cards" style="margin-top: 20px;">
                    <a href="<?= BASE_URL ?>/my-tickets" class="profile-nav-card" style="display: block; padding: 16px; background: #FAF7F2; border-radius: 12px; text-decoration: none; margin-bottom: 12px; transition: all 0.3s; border: 2px solid transparent;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <span style="font-size: 1.5rem;">Ticket</span>
                            <div>
                                <strong style="color: #1A2B4A;">Mes Billets</strong>
                                <p style="font-size: 0.8rem; color: #666; margin: 0;">Voir mes réservations</p>
                            </div>
                        </div>
                    </a>
                    
                    <a href="<?= BASE_URL ?>/destinations" class="profile-nav-card" style="display: block; padding: 16px; background: #FAF7F2; border-radius: 12px; text-decoration: none; margin-bottom: 12px; transition: all 0.3s; border: 2px solid transparent;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <span style="font-size: 1.5rem;">Maps</span>
                            <div>
                                <strong style="color: #1A2B4A;">Destinations</strong>
                                <p style="font-size: 0.8rem; color: #666; margin: 0;">Explorer les voyages</p>
                            </div>
                        </div>
                    </a>
                    
                    <a href="<?= BASE_URL ?>/cart" class="profile-nav-card" style="display: block; padding: 16px; background: #FAF7F2; border-radius: 12px; text-decoration: none; transition: all 0.3s; border: 2px solid transparent;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <span style="font-size: 1.5rem;">Panier</span>
                            <div>
                                <strong style="color: #1A2B4A;">Mon Panier</strong>
                                <p style="font-size: 0.8rem; color: #666; margin: 0;">Gerer mes articles</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            
            <div class="profile-content">
                <div class="profile-header">
                    <h2 class="profile-title">Modifier mes informations</h2>
                </div>
                <form class="profile-form" method="POST" action="<?= BASE_URL ?>/profile/update">
                    <div class="form-group">
                        <label class="form-label">Nom complet</label>
                        <input type="text" name="name" class="form-input" value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-input" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                        <small class="form-hint">Email non modifiable</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Telephone</label>
                        <input type="tel" name="phone" class="form-input" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="+212 6XX XXX XXX">
                    </div>
                    <hr style="margin: 24px 0;">
                    <h3 style="margin-bottom: 16px;">Changer le mot de passe</h3>
                    <div class="form-group">
                        <label class="form-label">Nouveau mot de passe</label>
                        <input type="password" name="password" class="form-input" minlength="6" placeholder="Laissez vide pour ne pas changer">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirm" class="form-input" minlength="6" placeholder="Confirmer le mot de passe">
                    </div>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </form>
            </div>
        </div>
    </div>
</section>