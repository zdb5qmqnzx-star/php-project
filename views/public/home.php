<?php
$pageTitle = 'VoyagePlan - Planifiez Votre Voyage Parfait';
?>

<section class="hero" style="position:relative;min-height:85vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg, #1A2B4A 0%, #2A4066 50%, #C67B4E 100%);overflow:hidden;">
    <div style="position:absolute;inset:0;background:url('https://images.unsplash.com/photo-1539020140153-e479b8c22e70?w=1920') center/cover;opacity:0.3;"></div>
    <div style="position:absolute;inset:0;background:linear-gradient(to bottom, rgba(26,43,74,0.7), rgba(26,43,74,0.9));"></div>
    <div class="container" style="position:relative;z-index:1;text-align:center;color:white;">
        <span style="display:inline-block;padding:8px 24px;background:rgba(198,123,78,0.9);border-radius:50px;font-size:0.85rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;margin-bottom:24px;">Découvrez le Maroc autrement</span>
        <h1 style="font-family:var(--font-display);font-size:clamp(2.5rem,6vw,4.5rem);font-weight:700;margin-bottom:24px;line-height:1.1;">
            Votre prochain<br><em style="color:#C67B4E;font-style:italic;">voyage commence ici</em>
        </h1>
        <p style="font-size:1.2rem;max-width:600px;margin:0 auto 40px;opacity:0.9;line-height:1.7;">
            Des destinations emblématiques aux joyaux cachés, planifiez chaque étape de votre aventure avec notre assistant intelligent.
        </p>
        <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:16px;">
            <a href="<?= BASE_URL ?>/budget-planner" style="padding:16px 40px;background:#C67B4E;color:white;border-radius:8px;font-weight:600;text-transform:uppercase;letter-spacing:1px;transition:all 0.3s;">Planifier mon voyage</a>
            <a href="<?= BASE_URL ?>/destinations" style="padding:16px 40px;background:transparent;border:2px solid white;color:white;border-radius:8px;font-weight:600;text-transform:uppercase;letter-spacing:1px;transition:all 0.3s;">Explorer</a>
        </div>
    </div>
</section>

<section style="padding:40px 0;background:white;margin-top:-60px;position:relative;z-index:2;">
    <div class="container">
        <form action="<?= BASE_URL ?>/destinations" method="GET" style="background:white;border-radius:16px;padding:24px;box-shadow:0 8px 32px rgba(26,43,74,0.15);display:flex;flex-wrap:wrap;gap:16px;align-items:center;">
            <div style="flex:1;min-width:200px;">
                <input type="text" name="search" style="width:100%;padding:16px 20px;border:2px solid #EDE8E0;border-radius:12px;font-size:1rem;" placeholder="Où voulez-vous aller ?">
            </div>
            <div style="flex:1;min-width:150px;">
                <input type="number" name="max_price" style="width:100%;padding:16px 20px;border:2px solid #EDE8E0;border-radius:12px;font-size:1rem;" placeholder="Budget max (DH)">
            </div>
            <button type="submit" style="padding:16px 32px;background:#C67B4E;color:white;border:none;border-radius:12px;font-weight:600;cursor:pointer;">Rechercher</button>
        </form>
    </div>
</section>

<section class="section destinations-section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-tag">Destinations</span>
            <h2 class="section-title">Destinations <em>populaires</em></h2>
            <p class="section-desc">Explorez les lieux les plus fascinants du Maroc, des villes impériales aux villages de montagne.</p>
        </div>
        <div class="destination-grid">
            <?php foreach ($destinations as $i => $dest): ?>
            <a href="<?= BASE_URL ?>/destination/<?= $dest->id ?>" class="destination-card reveal" style="animation-delay: <?= $i * 0.1 ?>s">
                <div class="card-image">
                    <img src="http://localhost/projetphp/assets/images/<?= $dest->image ?? 'default.jpg' ?>" alt="<?= htmlspecialchars($dest->name) ?>">
                    <div class="card-badge"><?= htmlspecialchars($dest->country) ?></div>
                </div>
                <div class="card-content">
                    <h3><?= htmlspecialchars($dest->name) ?></h3>
                    <p class="card-location"><?= htmlspecialchars($dest->city) ?></p>
                    <div class="card-footer">
                        <div class="card-rating">
                            <span class="stars"><?= str_repeat('', round($dest->rating)) ?></span>
                            <span class="rating"><?= $dest->rating ?></span>
                        </div>
                        <div class="card-price">à partir de <strong><?= formatPrice($dest->avg_price) ?></strong></div>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <div class="section-cta reveal">
            <a href="<?= BASE_URL ?>/destinations" class="btn btn-outline">Voir toutes les destinations</a>
        </div>
    </div>
</section>

<section class="section features-section">
    <div class="container">
        <div class="features-grid">
            <div class="feature-item reveal">
                <div class="feature-icon">Monde</div>
                <h3>Destinations variées</h3>
                <p>De Marrakech à Essaouira, découvrez des destinations pour tous les goûts.</p>
            </div>
            <div class="feature-item reveal">
                <div class="feature-icon">Prix</div>
                <h3>Budget intelligent</h3>
                <p>Notre algorithme optimise vos dépenses pour maximiser votre expérience.</p>
            </div>
            <div class="feature-item reveal">
                <div class="feature-icon">Avion</div>
                <h3>Réservation simple</h3>
                <p>Réservez hôtels, restaurants, transports et activités en quelques clics.</p>
            </div>
            <div class="feature-item reveal">
                <div class="feature-icon">Activite</div>
                <h3>Activités exclusives</h3>
                <p>Accès à des expériences uniques et des activités locales authentiques.</p>
            </div>
        </div>
    </div>
</section>

<section class="section cta-section">
    <div class="container">
        <div class="cta-content reveal">
            <h2>Prêt pour l'aventure ?</h2>
            <p>Utilisez notre planificateur intelligent pour créer votre voyage parfait selon votre budget.</p>
            <a href="<?= BASE_URL ?>/budget-planner" class="btn btn-primary btn-lg">Commencer maintenant</a>
        </div>
    </div>
</section>