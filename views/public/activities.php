<?php
$pageTitle = 'Activités - VoyagePlan';
?>

<section class="page-header">
    <div class="container">
        <h1>Nos <em>Activités</em></h1>
        <p>Vivez des expériences uniques et mémorables</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filters-bar">
            <div class="filters-bar-inner container">
                <form class="filters-bar-form" method="GET">
                    <div class="filter-group">
                        <select name="category" class="filter-select">
                            <option value="">Toutes catégories</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>" <?= ($filters['category'] ?? '') === $cat ? 'selected' : '' ?>><?= htmlspecialchars($cat) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="filter-group">
                        <input type="number" name="max_price" class="form-input" placeholder="Budget max" value="<?= $filters['max_price'] ?? '' ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">Filtrer</button>
                </form>
            </div>
        </div>
        
        <div class="items-grid">
            <?php foreach ($activities as $activity): ?>
            <div class="card activity-card">
                <a href="<?= BASE_URL ?>/activity/<?= $activity->id ?>" style="text-decoration:none;color:inherit;display:block;">
                    <div class="card-image">
                        <img src="http://localhost/projetphp/assets/images/<?= $activity->image ?? 'default.jpg' ?>" alt="<?= htmlspecialchars($activity->name) ?>">
                        <span class="card-badge"><?= htmlspecialchars($activity->category) ?></span>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title"><?= htmlspecialchars($activity->name) ?></h3>
                        <p class="card-meta">Lieu <?= htmlspecialchars($activity->location ?? $activity->destination_name) ?></p>
                        <p class="card-meta">⏱️ <?= htmlspecialchars($activity->duration ?? '') ?></p>
                        <p class="card-description"><?= htmlspecialchars(substr($activity->description ?? '', 0, 100)) ?>...</p>
                        <div class="card-footer">
                            <div class="card-price"><?= formatPrice($activity->price) ?></div>
                            <a href="<?= BASE_URL ?>/activity?id=<?= $activity->id ?>" class="btn btn-secondary btn-sm">Voir détails</a>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>