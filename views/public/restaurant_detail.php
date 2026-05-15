<?php
$pageTitle = $restaurant->name . ' - VoyagePlan';
?>

<style>
.detail-hero {
    background: linear-gradient(135deg, #1A2B4A 0%, #2D4A7C 100%);
    padding: 80px 0;
    color: white;
}
.detail-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}
.detail-header {
    display: flex;
    gap: 40px;
    flex-wrap: wrap;
    align-items: center;
}
.detail-image {
    width: 450px;
    height: 350px;
    border-radius: 20px;
    overflow: hidden;
    flex-shrink: 0;
    box-shadow: 0 8px 32px rgba(0,0,0,0.3);
}
.detail-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.detail-info {
    flex: 1;
    min-width: 300px;
}
.detail-title {
    font-size: 2.5rem;
    margin-bottom: 12px;
    font-weight: 700;
}
.detail-location {
    font-size: 1.1rem;
    color: rgba(255,255,255,0.85);
    margin-bottom: 16px;
}
.detail-rating {
    font-size: 1.3rem;
    color: #FFD700;
    margin-bottom: 20px;
}
.detail-price {
    font-size: 2.2rem;
    font-weight: 700;
    color: #C67B4E;
    margin-bottom: 24px;
}
.detail-price span {
    font-size: 1rem;
    color: rgba(255,255,255,0.7);
}
.detail-section {
    padding: 60px 0;
    background: #f9f8f5;
}
.detail-section-alt {
    background: white;
}
.btn-book {
    display: inline-block;
    padding: 14px 32px;
    background: #C67B4E;
    color: white;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    font-size: 1.1rem;
    transition: all 0.3s;
}
.btn-book:hover {
    background: #A65D3A;
    transform: translateY(-2px);
}
.btn-map {
    display: inline-block;
    margin-right: 12px;
    padding: 12px 24px;
    background: #4285F4;
    color: white;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
}
.btn-map:hover {
    background: #3367D6;
    transform: translateY(-2px);
}
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 24px;
    margin-top: 24px;
}
.info-box {
    background: white;
    padding: 28px;
    border-radius: 16px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    transition: transform 0.3s;
}
.info-box:hover {
    transform: translateY(-4px);
}
.info-label {
    font-size: 0.85rem;
    color: #888;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.info-value {
    font-size: 1.15rem;
    color: #1A2B4A;
    font-weight: 600;
}
.back-link {
    display: inline-block;
    margin-bottom: 24px;
    color: white;
    text-decoration: none;
    font-weight: 500;
}
.back-link:hover {
    text-decoration: underline;
}
.map-container {
    width: 100%;
    height: 400px;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    background: #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
}
.map-placeholder {
    text-align: center;
    padding: 40px;
}
.map-icon {
    font-size: 3rem;
    margin-bottom: 16px;
}
.section-title {
    font-size: 1.8rem;
    color: #1A2B4A;
    margin-bottom: 24px;
    font-weight: 600;
}
</style>

<div class="detail-hero">
    <div class="detail-container">
        <a href="/projetphp/restaurants" class="back-link">← Retour aux restaurants</a>
        <div class="detail-header">
            <div class="detail-image">
                <?php $restoImgSrc = (strpos($restaurant->image ?? '', 'http') === 0) ? $restaurant->image : 'http://localhost/projetphp/assets/images/' . ($restaurant->image ?? 'default.jpg'); ?>
                <img src="<?= $restoImgSrc ?>" alt="<?= htmlspecialchars($restaurant->name) ?>">
            </div>
            <div class="detail-info">
                <h1 class="detail-title"><?= htmlspecialchars($restaurant->name) ?></h1>
                <p class="detail-location">Lieu <?= htmlspecialchars($restaurant->location ?? 'Localisation non spécifiée') ?></p>
                <p class="detail-rating"><?= str_repeat('', round($restaurant->rating ?? 0)) ?> <span style="color:rgba(255,255,255,0.7);font-size:1rem;">(<?= $restaurant->rating ?? 0 ?>/5)</span></p>
                <p class="detail-price"><?= formatPrice($restaurant->avg_price) ?> <span>/personne</span></p>
                <div>
                    <?php if (!empty($restaurant->map_link)): ?>
                    <a href="<?= htmlspecialchars($restaurant->map_link) ?>" target="_blank" class="btn-map">Maps Ouvrir dans Google Maps</a>
                    <?php else: ?>
                    <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($restaurant->location ?? $restaurant->name) ?>" target="_blank" class="btn-map">Maps Voir sur Maps</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="detail-section" style="background:#FAF7F2;">
    <div class="detail-container">
        <h2 class="section-title">Restaurant Réserver une table</h2>
        <form method="POST" action="/projetphp/cart/add" id="restaurant-form" style="background:white;padding:30px;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.08);max-width:500px;margin:0 auto;">
            <input type="hidden" name="id" value="<?= $restaurant->id ?>">
            <input type="hidden" name="type" value="restaurant_booking">
            <input type="hidden" name="name" value="<?= htmlspecialchars($restaurant->name) ?>">
            <input type="hidden" name="price_per_person" value="<?= $restaurant->avg_price ?>">
            <input type="hidden" name="total_price" id="total_price" value="<?= $restaurant->avg_price ?>">
            
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                <div class="form-group" style="margin-bottom:0;">
                    <label style="display:block;margin-bottom:8px;font-weight:600;color:#1A2B4A;">Date Date</label>
                    <input type="date" name="booking_date" id="booking_date" required min="<?= date('Y-m-d') ?>" style="width:100%;padding:12px;border:2px solid #E8E3DC;border-radius:10px;font-size:1rem;">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label style="display:block;margin-bottom:8px;font-weight:600;color:#1A2B4A;">Heure Horaire</label>
                    <select name="booking_time" id="booking_time" required style="width:100%;padding:12px;border:2px solid #E8E3DC;border-radius:10px;font-size:1rem;">
                        <option value="">Sélectionner</option>
                        <option value="12:00">12:00</option>
                        <option value="12:30">12:30</option>
                        <option value="13:00">13:00</option>
                        <option value="13:30">13:30</option>
                        <option value="14:00">14:00</option>
                        <option value="19:00">19:00</option>
                        <option value="19:30">19:30</option>
                        <option value="20:00">20:00</option>
                        <option value="20:30">20:30</option>
                        <option value="21:00">21:00</option>
                        <option value="21:30">21:30</option>
                        <option value="22:00">22:00</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group" style="margin-bottom:20px;">
                <label style="display:block;margin-bottom:8px;font-weight:600;color:#1A2B4A;">Personnes Nombre de personnes</label>
                <select name="guests" id="guests" required onchange="calculateRestaurantTotal()" style="width:100%;padding:12px;border:2px solid #E8E3DC;border-radius:10px;font-size:1rem;">
                    <?php for($i = 1; $i <= 10; $i++): ?>
                    <option value="<?= $i ?>"><?= $i ?> personne(s)</option>
                    <?php endfor; ?>
                </select>
            </div>
            
            <div style="background:#FAF7F2;padding:20px;border-radius:12px;margin-bottom:20px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                    <span style="color:#666;">Prix par personne:</span>
                    <span style="font-weight:600;"><?= formatPrice($restaurant->avg_price) ?></span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                    <span style="color:#666;">Nombre de personnes:</span>
                    <span style="font-weight:600;" id="guests_display">1</span>
                </div>
                <hr style="border:none;border-top:1px solid #E8E3DC;margin:10px 0;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-weight:700;color:#1A2B4A;font-size:1.1rem;">Total:</span>
                    <span style="font-weight:700;color:#C67B4E;font-size:1.5rem;" id="total_display"><?= formatPrice($restaurant->avg_price) ?></span>
                </div>
            </div>
            
            <button type="submit" class="btn-book" style="width:100%;padding:16px;font-size:1.1rem;">OK Réserver maintenant</button>
        </form>
        
        <script>
        function calculateRestaurantTotal() {
            var pricePerPerson = <?= $restaurant->avg_price ?>;
            var guests = document.getElementById('guests').value;
            var total = pricePerPerson * guests;
            
            document.getElementById('total_price').value = total;
            document.getElementById('guests_display').textContent = guests;
            document.getElementById('total_display').textContent = total.toFixed(2) + ' DH';
        }
        </script>
    </div>
</section>

<section class="detail-section">
    <div class="detail-container">
        <h2 class="section-title">Info Informations</h2>
        <div class="info-grid">
            <div class="info-box">
                <p class="info-label">Specialité</p>
                <p class="info-value"><?= htmlspecialchars($restaurant->specialty ?? 'Non spécifiée') ?></p>
            </div>
            <div class="info-box">
                <p class="info-label">Prix moyen</p>
                <p class="info-value"><?= formatPrice($restaurant->avg_price) ?></p>
            </div>
            <div class="info-box">
                <p class="info-label">Horaires</p>
                <p class="info-value"><?= htmlspecialchars($restaurant->hours ?? 'Non spécifiés') ?></p>
            </div>
            <div class="info-box">
                <p class="info-label">Note</p>
                <p class="info-value"><?= str_repeat('', round($restaurant->rating ?? 0)) ?> (<?= $restaurant->rating ?? 0 ?>/5)</p>
            </div>
        </div>
    </div>
</section>

<section class="detail-section detail-section-alt">
    <div class="detail-container">
        <h2 class="section-title">Lieu Localisation</h2>
        <div class="map-container">
            <?php if (!empty($restaurant->map_link)): ?>
            <iframe 
                src="<?= htmlspecialchars($restaurant->map_link) ?>" 
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
            <?php else: ?>
            <div class="map-placeholder">
                <div class="map-icon">Lieu</div>
                <p style="color:#666;font-size:1.1rem;"><?= htmlspecialchars($restaurant->location ?? $restaurant->name) ?></p>
                <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($restaurant->location ?? $restaurant->name) ?>" target="_blank" class="btn-map" style="margin-top:16px;">Maps Ouvrir dans Google Maps</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="detail-section">
    <div class="detail-container">
        <h2 class="section-title">Restaurant À propos</h2>
        <p style="font-size:1.1rem;line-height:1.9;color:#555;max-width:800px;">
            <?php if (!empty($restaurant->description)): ?>
            <?= nl2br(htmlspecialchars($restaurant->description)) ?>
            <?php else: ?>
            Ce restaurant propose une cuisine <?= htmlspecialchars($restaurant->specialty ?? 'variée') ?> dans un cadre exceptionnel. 
            Venez découvrir nos plats traditionnels et notre hospitalité marocaine.
            <?php endif; ?>
        </p>
    </div>
</section>