<?php
$pageTitle = 'Destinations - VoyagePlan';
?>

<section class="page-header">
    <div class="container">
        <h1>Nos <em>Destinations</em></h1>
        <p>Explorez les plus belles destinations du Maroc</p>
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
                        <select name="country" class="filter-select">
                            <option value="">Tous les pays</option>
                            <option value="Maroc" <?= ($filters['country'] ?? '') === 'Maroc' ? 'selected' : '' ?>>Maroc</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <input type="number" name="max_price" class="form-input" placeholder="Budget max" value="<?= $filters['max_price'] ?? '' ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">Filtrer</button>
                    <a href="<?= BASE_URL ?>/destinations" class="btn btn-outline">Réinitialiser</a>
                </form>
            </div>
        </div>
        
        <div class="destination-grid">
            <?php if (empty($destinations)): ?>
                <div class="no-results">
                    <p>Aucune destination trouvée</p>
                </div>
            <?php else: ?>
                <?php foreach ($destinations as $dest): ?>
                <div class="destination-card">
                    <a href="<?= BASE_URL ?>/destination/<?= $dest->id ?>" style="text-decoration:none;color:inherit;display:block;">
                        <div class="card-image">
                            <img src="http://localhost/projetphp/assets/images/<?= $dest->image ?? 'default.jpg' ?>" alt="<?= htmlspecialchars($dest->name) ?>">
                            <div class="card-badge"><?= htmlspecialchars($dest->country) ?></div>
                        </div>
                        <div class="card-content">
                            <h3><?= htmlspecialchars($dest->name) ?></h3>
                            <p class="card-location"><?= htmlspecialchars($dest->city) ?></p>
                            <p class="card-desc"><?= htmlspecialchars(substr($dest->description, 0, 100)) ?>...</p>
                            <div class="card-footer">
                                <div class="card-rating">
                                    <span class="stars"><?= str_repeat('', round($dest->rating)) ?></span>
                                    <span class="rating"><?= $dest->rating ?></span>
                                </div>
                                <div class="card-price">à partir de <strong><?= formatPrice($dest->avg_price) ?></strong></div>
                            </div>
                        </div>
                    </a>
                    <div style="padding:0 16px 16px;">
                        <a href="<?= BASE_URL ?>/destination?id=<?= $dest->id ?>" class="btn btn-secondary btn-sm" style="width:100%;display:block;text-align:center;">Voir détails</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>