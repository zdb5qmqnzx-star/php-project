<?php
$pageTitle = $transport->type . ' - VoyagePlan';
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
    height: 280px;
    border-radius: 20px;
    overflow: hidden;
    flex-shrink: 0;
    background: linear-gradient(135deg, #EDE8E0 0%, #D4CFC5 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 32px rgba(0,0,0,0.2);
}
.detail-icon {
    font-size: 8rem;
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
.detail-route {
    font-size: 1.3rem;
    color: rgba(255,255,255,0.85);
    margin-bottom: 16px;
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
.route-card {
    background: white;
    padding: 32px;
    border-radius: 16px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 24px;
}
.route-point {
    text-align: center;
}
.route-city {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1A2B4A;
}
.route-label {
    font-size: 0.9rem;
    color: #888;
    margin-top: 4px;
}
.route-arrow {
    font-size: 2.5rem;
    color: #C67B4E;
}
</style>

<div class="detail-hero">
<div class="detail-container">
        <a href="/projetphp/transports" class="back-link">Retour aux transports</a>
        <div class="detail-header">
            <div class="detail-image">
                <?php $transportImgSrc = (strpos($transport->image ?? '', 'http') === 0) ? $transport->image : 'http://localhost/projetphp/assets/images/' . ($transport->image ?? 'default.jpg'); ?>
                <img src="<?= $transportImgSrc ?>" alt="<?= htmlspecialchars(ucfirst($transport->type)) ?>" style="width:100%;height:100%;object-fit:cover;">
            </div>
            <div class="detail-info">
                <h1 class="detail-title"><?= htmlspecialchars(ucfirst($transport->type)) ?></h1>
                <p class="detail-route"><?= htmlspecialchars($transport->departure_city ?? 'Départ') ?> → <?= htmlspecialchars($transport->arrival_city ?? 'Arrivée') ?></p>
                <p class="detail-price"><?= formatPrice($transport->price) ?></p>
                
                <!-- Enhanced Transport Booking Form -->
                <div style="background:white;padding:20px;border-radius:12px;margin-top:15px;">
                    <h4 style="color:#1A2B4A;margin-bottom:15px;font-size:1.1rem;">Billet Réserver ce transport</h4>
                    <form method="POST" action="/projetphp/cart/add">
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:15px;">
                            <div style="display:flex;flex-direction:column;">
                                <label style="font-weight:600;color:#1A2B4A;margin-bottom:5px;font-size:0.9rem;">Date Date de départ</label>
                                <input type="date" name="departure_date" required style="padding:10px;border:2px solid #E8E3DC;border-radius:8px;font-size:0.95rem;">
                            </div>
                            <div style="display:flex;flex-direction:column;">
                                <label style="font-weight:600;color:#1A2B4A;margin-bottom:5px;font-size:0.9rem;">Personnes Nombre de places</label>
                                <select name="passengers" style="padding:10px;border:2px solid #E8E3DC;border-radius:8px;font-size:0.95rem;">
                                    <?php for($i=1;$i<=min($transport->available_seats ?? 20,10);$i++): ?>
                                    <option value="<?= $i ?>"><?= $i ?> place<?= $i>1?'s':'' ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <input type="hidden" name="id" value="<?= $transport->id ?>">
                        <input type="hidden" name="type" value="transport_booking">
                        <input type="hidden" name="name" value="<?= htmlspecialchars(ucfirst($transport->type) . ' - ' . ($transport->company ?? '')) ?>">
                        <input type="hidden" name="price" value="<?= $transport->price ?>">
                        <input type="hidden" name="available_seats" value="<?= $transport->available_seats ?? 20 ?>">
                        <button type="submit" class="btn-book" style="width:100%;">Billet Réserver</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="detail-section">
    <div class="detail-container">
        <h2 class="section-title">Info Informations</h2>
        <div class="info-grid">
            <div class="info-box">
                <p class="info-label">Type de transport</p>
                <p class="info-value"><?= htmlspecialchars(ucfirst($transport->type)) ?></p>
            </div>
            <div class="info-box">
                <p class="info-label">Prix</p>
                <p class="info-value"><?= formatPrice($transport->price) ?></p>
            </div>
            <div class="info-box">
                <p class="info-label">Départ</p>
                <p class="info-value"><?= htmlspecialchars($transport->departure_city ?? 'Non spécifié') ?></p>
            </div>
<div class="info-box">
                <p class="info-label">Arrivee</p>
                <p class="info-value"><?= htmlspecialchars($transport->arrival_city ?? 'Non specifiee') ?></p>
            </div>
            <?php if (!empty($transport->itinerary)): ?>
            <div class="info-box" style="grid-column: 1 / -1; background: #E3F2FD; padding: 15px; border-radius: 8px; margin-top: 10px;">
                <p class="info-label" style="color: #1565C0; font-weight: 700;">Itineraire</p>
                <a href="<?= htmlspecialchars($transport->itinerary) ?>" target="_blank" style="color: #1565C0; font-weight: 600; text-decoration: underline;">Voir l'itineraire sur Google Maps</a>
            </div>
            <?php endif; ?>
            <?php if (!empty($transport->duration)): ?>
            <div class="info-box">
                <p class="info-label">Durée</p>
                <p class="info-value"><?= htmlspecialchars($transport->duration) ?></p>
            </div>
            <?php endif; ?>
            <?php if (!empty($transport->company)): ?>
            <div class="info-box">
                <p class="info-label">Compagnie / Opérateur</p>
                <p class="info-value"><?= htmlspecialchars($transport->company) ?></p>
            </div>
            <?php endif; ?>
            <?php if (!empty($transport->destination_name)): ?>
            <div class="info-box">
                <p class="info-label">Destination finale</p>
                <p class="info-value"><?= htmlspecialchars($transport->destination_name) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="detail-section detail-section-alt">
    <div class="detail-container">
        <h2 class="section-title">️ Trajet</h2>
        <div class="route-card">
            <div class="route-point">
                <div class="route-city"><?= htmlspecialchars($transport->departure_city ?? 'Départ') ?></div>
                <div class="route-label">Ville de départ</div>
            </div>
            <div class="route-arrow">→</div>
            <div class="route-point">
                <div class="route-city"><?= htmlspecialchars($transport->arrival_city ?? 'Arrivée') ?></div>
                <div class="route-label">Ville d'arrivée</div>
            </div>
        </div>
    </div>
</section>