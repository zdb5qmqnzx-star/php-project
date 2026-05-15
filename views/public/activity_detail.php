<?php
$pageTitle = $activity->name . ' - VoyagePlan';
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
.detail-category {
    font-size: 1.1rem;
    color: rgba(255,255,255,0.85);
    margin-bottom: 16px;
    display: inline-block;
    padding: 6px 16px;
    background: rgba(255,255,255,0.2);
    border-radius: 20px;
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
.section-title {
    font-size: 1.8rem;
    color: #1A2B4A;
    margin-bottom: 24px;
    font-weight: 600;
}
.highlights-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    margin-top: 24px;
}
.highlight-card {
    background: white;
    padding: 24px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    display: flex;
    align-items: flex-start;
    gap: 16px;
}
.highlight-icon {
    font-size: 1.5rem;
    flex-shrink: 0;
}
.highlight-text {
    color: #555;
    line-height: 1.6;
}
</style>

<div class="detail-hero">
    <div class="detail-container">
        <a href="/projetphp/activities" class="back-link">← Retour aux activités</a>
        <div class="detail-header">
            <div class="detail-image">
                <img src="http://localhost/projetphp/assets/images/<?= $activity->image ?? 'default.jpg' ?>" alt="<?= htmlspecialchars($activity->name) ?>">
            </div>
            <div class="detail-info">
                <h1 class="detail-title"><?= htmlspecialchars($activity->name) ?></h1>
                <span class="detail-category">Tag <?= htmlspecialchars($activity->category ?? 'Activité') ?></span>
                <p class="detail-price">
                    <?php if ($activity->price == 0): ?>
                    <span style="color:#4CAF50;font-weight:700;font-size:1.5rem;"> Gratuit</span>
                    <?php else: ?>
                    <?= formatPrice($activity->price) ?> <span>/personne</span>
                    <?php endif; ?>
                </p>
                
                <?php if ($activity->price > 0): ?>
                <!-- Enhanced Activity Booking Form -->
                <div style="background:white;padding:20px;border-radius:12px;margin-top:15px;">
                    <h4 style="color:#1A2B4A;margin-bottom:15px;font-size:1.1rem;">Activite Réserver cette activité</h4>
                    <form method="POST" action="/projetphp/cart/add">
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:15px;">
                            <div style="display:flex;flex-direction:column;">
                                <label style="font-weight:600;color:#1A2B4A;margin-bottom:5px;font-size:0.9rem;">Date Date</label>
                                <input type="date" name="activity_date" required style="padding:10px;border:2px solid #E8E3DC;border-radius:8px;font-size:0.95rem;">
                            </div>
                            <div style="display:flex;flex-direction:column;">
                                <label style="font-weight:600;color:#1A2B4A;margin-bottom:5px;font-size:0.9rem;">Personnes Participants</label>
                                <select name="participants" style="padding:10px;border:2px solid #E8E3DC;border-radius:8px;font-size:0.95rem;">
                                    <?php for($i=1;$i<=min($activity->available_spots ?? 20,10);$i++): ?>
                                    <option value="<?= $i ?>"><?= $i ?> personne<?= $i>1?'s':'' ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <input type="hidden" name="id" value="<?= $activity->id ?>">
                        <input type="hidden" name="type" value="activity_booking">
                        <input type="hidden" name="name" value="<?= htmlspecialchars($activity->name) ?>">
                        <input type="hidden" name="price" value="<?= $activity->price ?>">
                        <input type="hidden" name="duration" value="<?= htmlspecialchars($activity->duration ?? '') ?>">
                        <input type="hidden" name="available_spots" value="<?= $activity->available_spots ?? 20 ?>">
                        <button type="submit" class="btn-book" style="width:100%;">Activite Réserver</button>
                    </form>
                </div>
                <?php else: ?>
                <div style="background:#E8F5E9;padding:20px;border-radius:12px;margin-top:15px;text-align:center;">
                    <p style="color:#2E7D32;font-size:1rem;margin:0;">
                         Cette activité est accessible librement sans réservation préalable.<br>
                        <small style="color:#666;">Venez et profiter!</small>
                    </p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<section class="detail-section">
    <div class="detail-container">
        <h2 class="section-title">Info Informations</h2>
        <div class="info-grid">
            <div class="info-box">
                <p class="info-label">Catégorie</p>
                <p class="info-value"><?= htmlspecialchars($activity->category ?? 'Non spécifiée') ?></p>
            </div>
            <div class="info-box">
                <p class="info-label">Prix</p>
                <p class="info-value"><?= $activity->price == 0 ? '<span style="color:#4CAF50;font-weight:700;"> Gratuit</span>' : formatPrice($activity->price) . ' / personne' ?></p>
            </div>
            <?php if (!empty($activity->duration)): ?>
            <div class="info-box">
                <p class="info-label">Durée</p>
                <p class="info-value"><?= htmlspecialchars($activity->duration) ?></p>
            </div>
            <?php endif; ?>
            <?php if (!empty($activity->location)): ?>
            <div class="info-box">
                <p class="info-label">Lieu</p>
                <p class="info-value"><?= htmlspecialchars($activity->location) ?></p>
            </div>
            <?php endif; ?>
            <?php if (!empty($activity->destination_name)): ?>
            <div class="info-box">
                <p class="info-label">Destination</p>
                <p class="info-value"><?= htmlspecialchars($activity->destination_name) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="detail-section detail-section-alt">
    <div class="detail-container">
        <h2 class="section-title">Activite À propos</h2>
        <p style="font-size:1.1rem;line-height:1.9;color:#555;max-width:800px;">
            <?php if (!empty($activity->description)): ?>
            <?= nl2br(htmlspecialchars($activity->description)) ?>
            <?php else: ?>
            Cette activité vous offre une expérience unique lors de votre séjour. 
            Réservez dès maintenant pour ne pas manquer cette opportunité de vivre un moment inoubliable.
            <?php endif; ?>
        </p>
    </div>
</section>

<?php if (!empty($activity->location)): ?>
<section class="detail-section">
    <div class="detail-container">
        <h2 class="section-title">Lieu Localisation</h2>
        <div style="background:white;padding:32px;border-radius:16px;box-shadow:0 4px 16px rgba(0,0,0,0.08);">
            <p style="font-size:1.2rem;color:#1A2B4A;font-weight:600;">
                Lieu <?= htmlspecialchars($activity->location) ?>
            </p>
            <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($activity->location) ?>" target="_blank" style="display:inline-block;margin-top:16px;padding:12px 24px;background:#4285F4;color:white;border-radius:8px;text-decoration:none;font-weight:600;">
                Maps Ouvrir dans Google Maps
            </a>
        </div>
    </div>
</section>
<?php endif; ?>