<?php
$pageTitle = 'Transports - VoyagePlan';
?>

<section class="page-header">
    <div class="container">
        <h1>Nos <em>Transports</em></h1>
        <p>Trouvez le transport idéal pour votre voyage</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filters-bar">
            <div class="filters-bar-inner container">
                <form class="filters-bar-form" method="GET">
                    <div class="filter-group">
                        <select name="type" class="filter-select">
                            <option value="">Tous les types</option>
                            <option value="avion">Avion</option>
                            <option value="train">Train</option>
                            <option value="bus">Bus</option>
                            <option value="taxi">Taxi</option>
                            <option value="voiture">Location</option>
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
            <?php foreach ($transports as $transport): ?>
            <div class="card">
                <a href="<?= BASE_URL ?>/transport/<?= $transport->id ?>" style="text-decoration:none;color:inherit;display:block;">
                    <div class="card-image" style="display:flex;align-items:center;justify-content:center;background:var(--cream);min-height:120px;overflow:hidden;">
                        <?php if (!empty($transport->image)): ?>
                        <img src="http://localhost/projetphp/assets/images/<?= $transport->image ?>" alt="<?= htmlspecialchars($transport->type) ?>" style="width:100%;height:100%;object-fit:cover;">
                        <?php else: ?>
                        <span style="font-size:3rem;"><?php 
                        $icons = ['avion' => 'Avion', 'train' => 'Train', 'bus' => 'Bus', 'taxi' => 'Taxi', 'voiture' => 'Voiture'];
                        echo $icons[$transport->type] ?? 'Bus';
                        ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title"><?= htmlspecialchars(ucfirst($transport->type)) ?></h3>
                        <p class="card-meta"><?= htmlspecialchars($transport->company ?? '') ?></p>
                        <p class="card-meta">Lieu <?= htmlspecialchars($transport->departure_city ?? 'Depart') ?> → <?= htmlspecialchars($transport->arrival_city ?? $transport->destination_name) ?></p>
                        <p class="card-description">Destination: <?= htmlspecialchars($transport->destination_name) ?></p>
                        <div class="card-footer">
                            <div class="card-price"><?= formatPrice($transport->price) ?></div>
                            <a href="<?= BASE_URL ?>/transport?id=<?= $transport->id ?>" class="btn btn-secondary btn-sm">Voir détails</a>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>