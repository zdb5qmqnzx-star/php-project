<?php
$pageTitle = $destination->name . ' - VoyagePlan';
?>

<style>
.destination-hero {
    position: relative;
    min-height: 50vh;
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: flex-end;
    padding: 60px 0;
}
.destination-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(26,43,74,0.9), rgba(26,43,74,0.3));
}
.destination-hero-content {
    position: relative;
    color: white;
}
.destination-hero-content h1 {
    font-size: clamp(2rem, 5vw, 3.5rem);
    color: white;
    margin: 12px 0;
}
.destination-country {
    display: inline-block;
    padding: 6px 16px;
    background: #C67B4E;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
}
.destination-meta {
    display: flex;
    gap: 24px;
    margin-top: 16px;
    font-size: 1rem;
    opacity: 0.9;
}
.detail-section {
    padding: 60px 0;
    background: white;
}
.detail-section:nth-child(even) {
    background: #FAF7F2;
}
.detail-title {
    font-size: 1.8rem;
    color: #1A2B4A;
    margin-bottom: 16px;
}
.detail-desc {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #555;
    max-width: 800px;
}
.stats-row {
    display: flex;
    gap: 40px;
    margin-top: 32px;
    padding-top: 32px;
    border-top: 1px solid #EDE8E0;
}
.stat-box {
    text-align: center;
}
.stat-value {
    display: block;
    font-size: 2rem;
    font-weight: 700;
    color: #C67B4E;
}
.stat-label {
    font-size: 0.9rem;
    color: #666;
}
.items-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 24px;
    margin-top: 24px;
}
.item-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(26,43,74,0.1);
    transition: transform 0.3s;
}
.item-card:hover {
    transform: translateY(-4px);
}
.item-card[style*="cursor:pointer"]:hover {
    box-shadow: 0 8px 24px rgba(26,43,74,0.2);
}
.item-image {
    height: 180px;
    background: #EDE8E0;
    overflow: hidden;
}
.item-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.item-info {
    padding: 20px;
}
.item-info h4 {
    font-size: 1.2rem;
    color: #1A2B4A;
    margin-bottom: 8px;
}
.item-price {
    font-size: 1.3rem;
    font-weight: 700;
    color: #C67B4E;
    margin-top: 12px;
}
.btn-add {
    display: inline-block;
    margin-top: 12px;
    padding: 10px 20px;
    background: #C67B4E;
    color: white;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
}
.btn-add:hover {
    background: #A65D3A;
}
.btn-map {
    display: inline-block;
    margin: 8px 4px 0 0;
    padding: 8px 16px;
    background: #4285F4;
    color: white;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    font-size: 0.9rem;
}
.btn-map:hover {
    background: #3367D6;
}
.tabs-nav {
    display: flex;
    gap: 8px;
    margin-bottom: 32px;
    flex-wrap: wrap;
}
.tab-btn {
    padding: 14px 28px;
    background: white;
    border: 2px solid #EDE8E0;
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}
.tab-btn.active, .tab-btn:hover {
    background: #C67B4E;
    color: white;
    border-color: #C67B4E;
}
.tab-content {
    display: none;
}
.tab-content.active {
    display: block;
}
</style>

<?php 
$destImgSrc = (strpos($destination->image ?? '', 'http') === 0) ? $destination->image : 'http://localhost/projetphp/assets/images/' . ($destination->image ?? 'default.jpg');
?>

<section class="destination-hero" style="background-image: url('<?= $destImgSrc ?>');">
    <div class="container">
        <div class="destination-hero-content">
            <span class="destination-country"><?= htmlspecialchars($destination->country) ?></span>
            <h1><?= htmlspecialchars($destination->name) ?></h1>
            <div class="destination-meta">
                <span>Lieu <?= htmlspecialchars($destination->city) ?></span>
                <span>Climat <?= htmlspecialchars($destination->climate ?? 'Méditerranéen') ?></span>
                <span>Prix <?= htmlspecialchars($destination->currency ?? 'MAD') ?></span>
            </div>
        </div>
    </div>
</section>

<section class="detail-section">
    <div class="container">
        <h2 class="detail-title">Lieu Localisation - <?= htmlspecialchars($destination->city) ?></h2>
        <?php if (!empty($destination->latitude) && !empty($destination->longitude)): ?>
        <div class="map-container" style="height:400px;border-radius:16px;overflow:hidden;">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d55000!2d<?= $destination->longitude ?>!3d<?= $destination->latitude ?>!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzHCsDM3JzQ4LjAiTiA3wrAwMDU4MS42Ilc!5e0!3m2!1sfr!2sma!4v1234567890"
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
        <?php else: ?>
        <div class="map-container" style="background:#f5f5f5;height:300px;border-radius:16px;display:flex;align-items:center;justify-content:center;flex-direction:column;">
            <p style="font-size:1.1rem;color:#666;margin-bottom:16px;">Lieu <?= htmlspecialchars($destination->city) ?>, <?= htmlspecialchars($destination->country) ?></p>
            <?php if (!empty($destination->map_link)): ?>
            <a href="<?= htmlspecialchars($destination->map_link) ?>" target="_blank" class="btn-map" style="font-size:1rem;padding:14px 28px;">Maps Ouvrir dans Google Maps</a>
            <?php else: ?>
            <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($destination->city . ', ' . $destination->country) ?>" target="_blank" class="btn-map" style="font-size:1rem;padding:14px 28px;">Maps Ouvrir dans Google Maps</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<section class="detail-section">
    <div class="container">
        <h2 class="detail-title">À propos de <?= htmlspecialchars($destination->name) ?></h2>
        <p class="detail-desc"><?= htmlspecialchars($destination->description) ?></p>
        
        <?php if (!empty($stats)): ?>
        <div class="stats-row">
            <div class="stat-box">
                <span class="stat-value"><?= number_format($stats['overall_rating'], 1) ?></span>
                <span class="stat-label">Note moyenne</span>
            </div>
            <div class="stat-box">
                <span class="stat-value"><?= formatPrice($stats['overall_avg_price']) ?></span>
                <span class="stat-label">Prix moyen</span>
            </div>
        </div>
        
        <div class="stats-row" style="margin-top: 20px; gap: 15px; flex-wrap: wrap;">
            <div class="stat-box" style="flex: 1; min-width: 120px;">
                <span class="stat-value"><?= $stats['hotels_count'] ?></span>
                <span class="stat-label">Hôtels</span>
            </div>
            <div class="stat-box" style="flex: 1; min-width: 120px;">
                <span class="stat-value"><?= $stats['restaurants_count'] ?></span>
                <span class="stat-label">Restaurants</span>
            </div>
            <div class="stat-box" style="flex: 1; min-width: 120px;">
                <span class="stat-value"><?= $stats['transports_count'] ?></span>
                <span class="stat-label">Transports</span>
            </div>
            <div class="stat-box" style="flex: 1; min-width: 120px;">
                <span class="stat-value"><?= $stats['activities_count'] ?></span>
                <span class="stat-label">Activités</span>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<section class="detail-section">
    <div class="container">
<div class="tabs-nav">
            <button class="tab-btn active" onclick="showTab('hotels', this)">Hotel Hôtels</button>
            <button class="tab-btn" onclick="showTab('restaurants', this)">Restaurant Restaurants</button>
            <button class="tab-btn" onclick="showTab('transports', this)">Avion Transports</button>
            <button class="tab-btn" onclick="showTab('activities', this)">Activite Activités</button>
        </div>
        
        <div class="tab-content active" id="hotels">
            <h3>Hôtels (<?= count($hotels) ?>)</h3>
            <?php if (empty($hotels)): ?>
            <p>Aucun hôtel pour cette destination.</p>
            <?php else: ?>
            <div class="items-grid">
                <?php foreach ($hotels as $hotel): $hotelImgSrc = (strpos($hotel->image ?? '', 'http') === 0) ? $hotel->image : 'http://localhost/projetphp/assets/images/' . ($hotel->image ?? 'default.jpg'); ?>
                <div class="item-card" style="position:relative;">
                    <div class="item-image">
                        <img src="<?= $hotelImgSrc ?>" alt="<?= htmlspecialchars($hotel->name) ?>">
                    </div>
                    <div class="item-info">
                        <h4><?= htmlspecialchars($hotel->name) ?></h4>
                        <p><?= str_repeat('', $hotel->stars) ?></p>
                        <p class="item-price"><?= formatPrice($hotel->price_per_night) ?> <small>/nuit</small></p>
                        <?php if (!empty($hotel->map_link)): ?>
                        <a href="<?= htmlspecialchars($hotel->map_link) ?>" target="_blank" class="btn-map">Lieu Voir sur Maps</a>
                        <?php endif; ?>
                        <button onclick="window.location.href='<?= BASE_URL ?>/hotel/<?= $hotel->id ?>'" style="background:#1A2B4A;color:white;border:none;padding:10px 16px;border-radius:8px;cursor:pointer;margin-top:8px;width:100%;">Voir détails</button>
                        <form method="POST" action="/projetphp/cart/add" style="margin-top:8px;display:block;">
                            <input type="hidden" name="id" value="<?= $hotel->id ?>">
                            <input type="hidden" name="type" value="hotel">
                            <input type="hidden" name="name" value="<?= htmlspecialchars($hotel->name) ?>">
                            <input type="hidden" name="price" value="<?= $hotel->price_per_night ?>">
                            <button type="submit" class="btn-add" style="background:none;border:none;cursor:pointer;color:#C67B4E;text-decoration:underline;font-size:0.9rem;">Ajouter au panier</button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="tab-content" id="restaurants">
            <h3>Restaurants (<?= count($restaurants) ?>)</h3>
            <?php if (empty($restaurants)): ?>
            <p>Aucun restaurant pour cette destination.</p>
            <?php else: ?>
            <div class="items-grid">
                <?php foreach ($restaurants as $resto): ?>
                <?php $restoImgSrc = (strpos($resto->image ?? '', 'http') === 0) ? $resto->image : 'http://localhost/projetphp/assets/images/' . ($resto->image ?? 'default.jpg'); ?>
                <div class="item-card" style="position:relative;">
                    <div class="item-image">
                        <img src="<?= $restoImgSrc ?>" alt="<?= htmlspecialchars($resto->name) ?>">
                    </div>
                    <div class="item-info">
                        <h4><?= htmlspecialchars($resto->name) ?></h4>
                        <p><?= htmlspecialchars($resto->specialty) ?></p>
                        <p class="item-price"><?= formatPrice($resto->avg_price) ?> <small>/pers</small></p>
                        <?php if (!empty($resto->map_link)): ?>
                        <a href="<?= htmlspecialchars($resto->map_link) ?>" target="_blank" class="btn-map">Lieu Voir sur Maps</a>
                        <?php endif; ?>
                         <button onclick="window.location.href='<?= BASE_URL ?>/restaurant/<?= $resto->id ?>'" style="background:#1A2B4A;color:white;border:none;padding:10px 16px;border-radius:8px;cursor:pointer;margin-top:8px;width:100%;">Voir détails</button>
                        <form method="POST" action="/projetphp/cart/add" style="margin-top:8px;display:block;">
                            <input type="hidden" name="id" value="<?= $resto->id ?>">
                            <input type="hidden" name="type" value="restaurant">
                            <input type="hidden" name="name" value="<?= htmlspecialchars($resto->name) ?>">
                            <input type="hidden" name="price" value="<?= $resto->avg_price ?>">
                            <button type="submit" class="btn-add" style="background:none;border:none;cursor:pointer;color:#C67B4E;text-decoration:underline;font-size:0.9rem;">Ajouter au panier</button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="tab-content" id="transports">
            <h3>Transports (<?= count($transports) ?>)</h3>
            <?php if (empty($transports)): ?>
            <p>Aucun transport pour cette destination.</p>
            <?php else: ?>
            <div class="items-grid">
                <?php foreach ($transports as $transport): $transportImgSrc = (strpos($transport->image ?? '', 'http') === 0) ? $transport->image : 'http://localhost/projetphp/assets/images/' . ($transport->image ?? 'default.jpg'); ?>
                <div class="item-card" style="position:relative;">
                    <div class="item-image" style="display:flex;align-items:center;justify-content:center;background:#EDE8E0;min-height:180px;overflow:hidden;">
                        <?php if (!empty($transport->image)): ?>
                        <img src="<?= $transportImgSrc ?>" alt="<?= htmlspecialchars($transport->type) ?>" style="width:100%;height:100%;object-fit:cover;">
                        <?php else: ?>
                        <?php 
                        $icons = ['avion' => 'Avion', 'train' => 'Train', 'bus' => 'Bus', 'taxi' => 'Taxi', 'voiture' => 'Voiture'];
                        echo $icons[$transport->type] ?? 'Bus';
                        ?>
                        <?php endif; ?>
                    </div>
                    <div class="item-info">
                        <h4><?= htmlspecialchars(ucfirst($transport->type)) ?></h4>
                        <p><?= htmlspecialchars($transport->company ?? '') ?></p>
                        <p><?= htmlspecialchars($transport->departure_city ?? 'Départ') ?> → <?= htmlspecialchars($transport->arrival_city ?? $destination->city) ?></p>
                        <p class="item-price"><?= formatPrice($transport->price) ?></p>
                         <button onclick="window.location.href='<?= BASE_URL ?>/transport/<?= $transport->id ?>'" style="background:#1A2B4A;color:white;border:none;padding:10px 16px;border-radius:8px;cursor:pointer;margin-top:8px;width:100%;">Voir détails</button>
                        <form method="POST" action="/projetphp/cart/add" style="margin-top:8px;display:block;">
                            <input type="hidden" name="id" value="<?= $transport->id ?>">
                            <input type="hidden" name="type" value="transport">
                            <input type="hidden" name="name" value="<?= htmlspecialchars(ucfirst($transport->type) . ' - ' . ($transport->company ?? '')) ?>">
                            <input type="hidden" name="price" value="<?= $transport->price ?>">
                            <button type="submit" class="btn-add" style="background:none;border:none;cursor:pointer;color:#C67B4E;text-decoration:underline;font-size:0.9rem;">Réserver</button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="tab-content" id="activities">
            <h3>Activités (<?= count($activities) ?>)</h3>
            <?php if (empty($activities)): ?>
            <p>Aucune activité pour cette destination.</p>
            <?php else: ?>
            <div class="items-grid">
                <?php foreach ($activities as $activity): $activityImgSrc = (strpos($activity->image ?? '', 'http') === 0) ? $activity->image : 'http://localhost/projetphp/assets/images/' . ($activity->image ?? 'default.jpg'); ?>
                <div class="item-card" style="position:relative;">
                    <div class="item-image">
                        <img src="<?= $activityImgSrc ?>" alt="<?= htmlspecialchars($activity->name) ?>">
                    </div>
                    <div class="item-info">
                        <h4><?= htmlspecialchars($activity->name) ?></h4>
                        <p><?= htmlspecialchars($activity->category) ?></p>
                        <p><?= htmlspecialchars($activity->duration ?? '') ?></p>
                        <p class="item-price"><?= formatPrice($activity->price) ?></p>
                         <button onclick="window.location.href='<?= BASE_URL ?>/activity/<?= $activity->id ?>'" style="background:#1A2B4A;color:white;border:none;padding:10px 16px;border-radius:8px;cursor:pointer;margin-top:8px;width:100%;">Voir détails</button>
                        <form method="POST" action="/projetphp/cart/add" style="margin-top:8px;display:block;">
                            <input type="hidden" name="id" value="<?= $activity->id ?>">
                            <input type="hidden" name="type" value="activity">
                            <input type="hidden" name="name" value="<?= htmlspecialchars($activity->name) ?>">
                            <input type="hidden" name="price" value="<?= $activity->price ?>">
                            <button type="submit" class="btn-add" style="background:none;border:none;cursor:pointer;color:#C67B4E;text-decoration:underline;font-size:0.9rem;">Ajouter au panier</button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
function showTab(tabId, btn) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
    document.getElementById(tabId).classList.add('active');
    btn.classList.add('active');
}
</script>