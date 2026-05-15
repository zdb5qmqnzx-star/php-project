<?php
$pageTitle = 'Restaurants - VoyagePlan';
?>

<section class="page-header">
    <div class="container">
        <h1>Nos <em>Restaurants</em></h1>
        <p>Savourez la gastronomie marocaine et internationale</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="items-grid">
            <?php foreach ($restaurants as $resto): ?>
            <?php $imgSrc = (strpos($resto->image ?? '', 'http') === 0) ? $resto->image : 'http://localhost/projetphp/assets/images/' . ($resto->image ?? 'default.jpg'); ?>
            <div class="card">
                <a href="<?= BASE_URL ?>/restaurant?id=<?= $resto->id ?>" style="text-decoration:none;color:inherit;display:block;">
                    <div class="card-image">
                        <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($resto->name) ?>">
                    </div>
                    <div class="card-content">
                        <h3 class="card-title"><?= htmlspecialchars($resto->name) ?></h3>
                        <p class="card-meta">Lieu <?= htmlspecialchars($resto->destination_name) ?> - <?= htmlspecialchars($resto->city) ?></p>
                        <p class="card-meta"><?= htmlspecialchars($resto->specialty) ?></p>
                        <p class="card-meta">Heure <?= htmlspecialchars($resto->hours ?? '') ?></p>
                        <p class="card-description"> <?= $resto->rating ?> - <?= formatPrice($resto->avg_price) ?>/pers</p>
                        <div class="card-footer">
                            <div class="card-price"><?= formatPrice($resto->avg_price) ?><small>/pers</small></div>
                            <a href="<?= BASE_URL ?>/restaurant?id=<?= $resto->id ?>" class="btn btn-secondary btn-sm">Voir détails</a>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>