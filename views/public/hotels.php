<?php
$pageTitle = 'Hôtels - VoyagePlan';
?>

<section class="page-header">
    <div class="container">
        <h1>Nos <em>Hôtels</em></h1>
        <p>Trouvez l'hébergement parfait pour votre séjour</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filters-bar">
            <div class="filters-bar-inner container">
                <form class="filters-bar-form" method="GET">
                    <div class="filter-search">
                        <input type="text" name="search" placeholder="Rechercher..." value="<?= $filters['search'] ?? '' ?>">
                    </div>
                    <div class="filter-group">
                        <input type="number" name="max_price" class="form-input" placeholder="Prix max/nuit" value="<?= $filters['max_price'] ?? '' ?>">
                    </div>
                    <div class="filter-group">
                        <select name="min_stars" class="filter-select">
                            <option value="">Toutes les étoiles</option>
                            <option value="3" <?= ($filters['min_stars'] ?? '') == 3 ? 'selected' : '' ?>> 3+</option>
                            <option value="4" <?= ($filters['min_stars'] ?? '') == 4 ? 'selected' : '' ?>> 4+</option>
                            <option value="5" <?= ($filters['min_stars'] ?? '') == 5 ? 'selected' : '' ?>> 5</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Filtrer</button>
                </form>
            </div>
        </div>
        
        <div class="items-grid">
            <?php foreach ($hotels as $hotel): ?>
            <div class="card hotel-card">
                <a href="<?= BASE_URL ?>/hotel/<?= $hotel->id ?>" style="text-decoration:none;color:inherit;display:block;">
                    <div class="card-image">
                        <img src="http://localhost/projetphp/assets/images/<?= $hotel->image ?? 'default.jpg' ?>" alt="<?= htmlspecialchars($hotel->name) ?>">
                        <span class="card-badge"><?= str_repeat('', $hotel->stars) ?></span>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title"><?= htmlspecialchars($hotel->name) ?></h3>
                        <p class="card-meta">Lieu <?= htmlspecialchars($hotel->destination_name) ?> - <?= htmlspecialchars($hotel->city) ?></p>
                        <p class="card-description"><?= htmlspecialchars(substr($hotel->description ?? '', 0, 100)) ?>...</p>
                        <div class="card-footer">
                            <div class="card-price"><?= formatPrice($hotel->price_per_night) ?><small>/nuit</small></div>
                            <a href="<?= BASE_URL ?>/hotel?id=<?= $hotel->id ?>" class="btn btn-secondary btn-sm">Voir détails</a>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>