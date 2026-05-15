<?php
$pageTitle = 'Mon Panier - VoyagePlan';
?>

<style>
.cart-item-meta-hotel { margin-top: 8px; font-size: 0.9rem; color: #666; }
.cart-item-meta-hotel span { display: block; margin-bottom: 4px; }
.cart-item-meta-hotel .highlight { color: #1A2B4A; font-weight: 600; }
.cart-item-meta-transport { margin-top: 8px; font-size: 0.9rem; color: #666; }
.cart-item-meta-transport span { display: block; margin-bottom: 4px; }
.cart-item-meta-activity { margin-top: 8px; font-size: 0.9rem; color: #666; }
.cart-item-meta-activity span { display: block; margin-bottom: 4px; }
</style>

<section class="page-header">
    <div class="container">
        <h1>Mon <em>Panier</em></h1>
        <p>Récapitulatif de votre voyage</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (empty($cartItems)): ?>
        <div class="empty-cart">
            <div class="empty-icon">Panier</div>
            <h2>Votre panier est vide</h2>
            <p>Commencez à planifier votre voyage en explorant nos destinations.</p>
            <a href="<?= BASE_URL ?>/destinations" class="btn btn-primary">Explorer les destinations</a>
        </div>
        <?php else: ?>
        <div class="cart-container">
            <div class="cart-items">
                <?php foreach ($cartItems as $item): ?>
                <div class="cart-item" data-type="<?= htmlspecialchars($item['type']) ?>" data-id="<?= $item['id'] ?>">
                    <div class="cart-item-image">
                        <img src="http://localhost/projetphp/assets/images/<?= $item['image'] ?? 'default.jpg' ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                    </div>
                    <div class="cart-item-info">
                        <?php if ($item['type'] === 'hotel_reservation'): ?>
                        <span class="cart-item-type">Hotel Réservation Hôtel</span>
                        <h3><?= htmlspecialchars($item['name']) ?></h3>
                        <div class="cart-item-meta-hotel">
                            <span><strong>Type:</strong> <?= ucfirst($item['room_type'] ?? 'Double') ?></span>
                            <span><strong>Arrivée:</strong> <?= date('d/m/Y', strtotime($item['check_in'] ?? '')) ?></span>
                            <span><strong>Départ:</strong> <?= date('d/m/Y', strtotime($item['check_out'] ?? '')) ?></span>
                            <span><strong>Durée:</strong> <?= $item['nights'] ?? 1 ?> nuit(s)</span>
                            <span><strong>Voyageurs:</strong> <?= ($item['adults'] ?? 1) + ($item['children'] ?? 0) ?> personnes</span>
                            <span class="highlight"><strong>Prix/nuit:</strong> <?= formatPrice($item['price_per_night'] ?? 0) ?></span>
                        </div>
                        <?php elseif ($item['type'] === 'transport_booking'): ?>
                        <span class="cart-item-type">Avion Réservation Transport</span>
                        <h3><?= htmlspecialchars($item['name']) ?></h3>
                        <div class="cart-item-meta-transport">
                            <span><strong>Date:</strong> <?= date('d/m/Y', strtotime($item['departure_date'] ?? '')) ?></span>
                            <span><strong>Passagers:</strong> <?= $item['passengers'] ?? 1 ?></span>
                            <span><strong>Prix/passager:</strong> <?= formatPrice($item['price_per_person'] ?? 0) ?></span>
                        </div>
                        <?php elseif ($item['type'] === 'activity_booking'): ?>
                        <span class="cart-item-type">Activite Réservation Activité</span>
                        <h3><?= htmlspecialchars($item['name']) ?></h3>
                        <div class="cart-item-meta-activity">
                            <span><strong>Date:</strong> <?= date('d/m/Y', strtotime($item['activity_date'] ?? '')) ?></span>
                            <span><strong>Participants:</strong> <?= $item['participants'] ?? 1 ?></span>
                            <?php if (!empty($item['duration'])): ?>
                            <span><strong>Durée:</strong> <?= htmlspecialchars($item['duration']) ?></span>
                            <?php endif; ?>
                            <span><strong>Prix/participant:</strong> <?= formatPrice($item['price_per_person'] ?? 0) ?></span>
                        </div>
                        <?php elseif ($item['type'] === 'restaurant_booking'): ?>
                        <span class="cart-item-type">Restaurant Réservation Restaurant</span>
                        <h3><?= htmlspecialchars($item['name']) ?></h3>
                        <div class="cart-item-meta-restaurant">
                            <span><strong>Date:</strong> <?= date('d/m/Y', strtotime($item['booking_date'] ?? '')) ?></span>
                            <span><strong>Horaire:</strong> <?= htmlspecialchars($item['booking_time'] ?? '') ?></span>
                            <span><strong>Personnes:</strong> <?= $item['guests'] ?? 1 ?></span>
                            <span><strong>Prix/personne:</strong> <?= formatPrice($item['price_per_person'] ?? 0) ?></span>
                        </div>
                        <?php else: ?>
                        <span class="cart-item-type"><?= ITEM_TYPES[$item['type']] ?? $item['type'] ?></span>
                        <h3><?= htmlspecialchars($item['name']) ?></h3>
                        <div class="cart-item-meta">
                            <span class="quantity">Qté: <?= $item['quantity'] ?? 1 ?></span>
                            <span class="price"><?= formatPrice($item['price'] ?? $item['total_price'] ?? 0) ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="cart-item-actions">
                        <a href="<?= BASE_URL ?>/cart/remove?id=<?= $item['id'] ?>&type=<?= htmlspecialchars($item['type']) ?>" class="btn-remove">Supprimer</a>
                    </div>
                    <div class="cart-item-total">
                        <?php if (in_array($item['type'], ['hotel_reservation', 'transport_booking', 'activity_booking', 'restaurant_booking'])): ?>
                        <strong><?= formatPrice($item['total_price'] ?? 0) ?></strong>
                        <?php else: ?>
                        <strong><?= formatPrice(($item['price'] ?? 0) * ($item['quantity'] ?? 1)) ?></strong>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="cart-summary">
                <h3>Récapitulatif</h3>
                <div class="summary-row">
                    <span>Sous-total</span>
                    <span class="subtotal"><?= formatPrice($total) ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span class="total-amount"><?= formatPrice($total) ?></span>
                </div>
                <?php if (isLoggedIn()): ?>
                <a href="<?= BASE_URL ?>/payment" class="btn btn-primary btn-block">Procéder au Paiement</a>
                <?php else: ?>
                <p class="login-prompt">Veuillez <a href="<?= BASE_URL ?>/login">vous connecter</a> pour confirmer.</p>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/cart/clear" class="btn btn-outline btn-block">Vider le panier</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>