<?php
$pageTitle = 'Confirmation de Paiement - VoyagePlan';
?>

<style>
.confirmation-page {
    min-height: 70vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 0;
}

.confirmation-container {
    max-width: 600px;
    width: 100%;
    background: white;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(26,43,74,0.15);
    overflow: hidden;
}

.confirmation-header {
    background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%);
    color: white;
    padding: 40px;
    text-align: center;
}

.confirmation-icon {
    font-size: 3.5rem;
    margin-bottom: 16px;
    animation: scaleIn 0.6s ease-out;
}

@keyframes scaleIn {
    0% {
        transform: scale(0);
        opacity: 0;
    }
    50% {
        transform: scale(1.1);
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

.confirmation-header h2 {
    font-size: 1.8rem;
    margin: 0;
    font-weight: 700;
}

.confirmation-header p {
    margin: 8px 0 0 0;
    opacity: 0.95;
    font-size: 0.95rem;
}

.confirmation-body {
    padding: 40px;
}

.confirmation-details {
    background: #FAF7F2;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 24px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #E8E3DC;
}

.detail-row:last-child {
    border-bottom: none;
}

.detail-label {
    color: #666;
    font-size: 0.9rem;
}

.detail-value {
    color: #1A2B4A;
    font-weight: 600;
}

.transaction-id {
    background: white;
    border-left: 4px solid #4CAF50;
    padding: 12px;
    border-radius: 4px;
    margin-top: 16px;
    font-family: 'Courier New', monospace;
    font-size: 0.85rem;
}

.transaction-id-label {
    color: #999;
    font-size: 0.75rem;
    text-transform: uppercase;
    margin-bottom: 4px;
}

.transaction-id-value {
    color: #1A2B4A;
    word-break: break-all;
    font-weight: 600;
}

.confirmation-actions {
    display: flex;
    gap: 12px;
}

.btn-primary-confirmation {
    flex: 1;
    padding: 12px 20px;
    background: #C67B4E;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    text-align: center;
    transition: background 0.3s;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

.btn-primary-confirmation:hover {
    background: #A85D34;
}

.btn-secondary-confirmation {
    flex: 1;
    padding: 12px 20px;
    background: transparent;
    color: #C67B4E;
    border: 2px solid #C67B4E;
    border-radius: 8px;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    text-align: center;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

.btn-secondary-confirmation:hover {
    background: #FAF7F2;
}

.success-message {
    background: #E8F5E9;
    border-left: 4px solid #4CAF50;
    color: #2E7D32;
    padding: 12px;
    border-radius: 4px;
    margin-bottom: 20px;
    font-size: 0.9rem;
}

.info-box {
    background: #E3F2FD;
    border-left: 4px solid #2196F3;
    color: #1565C0;
    padding: 12px;
    border-radius: 4px;
    font-size: 0.85rem;
    margin-top: 16px;
}

.email-sent {
    text-align: center;
    padding: 16px;
    background: #F5F5F5;
    border-radius: 8px;
    margin-bottom: 16px;
}

.email-sent-icon {
    font-size: 1.5rem;
    margin-bottom: 8px;
}

.email-sent-text {
    color: #666;
    font-size: 0.9rem;
}

.email-sent-address {
    color: #1A2B4A;
    font-weight: 600;
}

@media (max-width: 768px) {
    .confirmation-header {
        padding: 30px 20px;
    }
    
    .confirmation-body {
        padding: 20px;
    }
    
    .confirmation-actions {
        flex-direction: column;
    }
}
</style>

<section class="section">
    <div class="container">
        <div class="confirmation-page">
            <div class="confirmation-container">
                <!-- En-tête avec le message de succès -->
                <div class="confirmation-header">
                    <div class="confirmation-icon">OK</div>
                    <h2>Paiement Confirmé!</h2>
                    <p>Votre réservation de voyage est confirmée</p>
                </div>

                <!-- Corps de la confirmation -->
                <div class="confirmation-body">
                    <div class="success-message">
                         Votre paiement a été traité avec succès et votre réservation est confirmée.
                    </div>

                    <!-- Détails de la confirmation -->
                    <div class="confirmation-details">
                        <div class="detail-row">
                            <span class="detail-label">Date Date & Heure</span>
                            <span class="detail-value"><?= date('d/m/Y H:i', strtotime($confirmation['timestamp'])) ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Prix Montant Total</span>
                            <span class="detail-value"><?= formatPrice($confirmation['amount']) ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Articles Articles</span>
                            <span class="detail-value"><?= $confirmation['items_count'] ?> article(s)</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Carte Méthode de Paiement</span>
                            <span class="detail-value">
                                <?php
                                $methods = [
                                    'card' => 'Carte Carte Bancaire',
                                    'wallet' => 'Prix Portefeuille'
                                ];
                                echo $methods[$confirmation['payment_method']] ?? $confirmation['payment_method'];
                                ?>
                            </span>
                        </div>

                        <!-- ID de transaction -->
                        <div class="transaction-id">
                            <div class="transaction-id-label">Alerte ID de Transaction</div>
                            <div class="transaction-id-value"><?= htmlspecialchars($confirmation['transaction_id']) ?></div>
                        </div>
                    </div>

                    <!-- Confirmation email -->
                    <div class="email-sent">
                        <div class="email-sent-icon">Email</div>
                        <div class="email-sent-text">
                            Un email de confirmation a été envoyé à<br>
                            <span class="email-sent-address"><?= htmlspecialchars(authUser()['email'] ?? '') ?></span>
                        </div>
                    </div>

                    <!-- Boîte d'information -->
                    <div class="info-box">
                        Info Veuillez conserver votre ID de transaction pour vos dossiers. Vous pouvez consulter vos réservations dans votre profil.
                    </div>
                    
                    <!-- Billets de transport -->
                    <?php if (!empty($bookings)): ?>
                    <div class="tickets-section">
                        <h3 style="color: #1A2B4A; margin-bottom: 15px;">Billet Vos Billets</h3>
                        <div class="tickets-list">
                            <?php foreach ($bookings as $booking): ?>
                                <?php if ($booking['type'] === 'transport_booking'): ?>
                                <div class="ticket-item" style="background: #FAF7F2; border-radius: 12px; padding: 16px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <strong><?= htmlspecialchars($booking['name']) ?></strong>
                                        <div style="font-size: 0.85rem; color: #666;">Billet de transport</div>
                                    </div>
                                    <a href="<?= BASE_URL ?>/transport/ticket?id=<?= $booking['id'] ?>" class="btn-primary-confirmation" style="padding: 10px 16px; font-size: 0.85rem;">
                                        Billet Voir le billet
                                    </a>
                                </div>
                                <?php elseif ($booking['type'] === 'hotel_reservation'): ?>
                                <div class="ticket-item" style="background: #FAF7F2; border-radius: 12px; padding: 16px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <strong><?= htmlspecialchars($booking['name']) ?></strong>
                                        <div style="font-size: 0.85rem; color: #666;">Réservation d'hôtel</div>
                                    </div>
                                    <span style="color: #4CAF50;"> Confirmé</span>
                                </div>
                                <?php elseif ($booking['type'] === 'activity_booking'): ?>
                                <div class="ticket-item" style="background: #FAF7F2; border-radius: 12px; padding: 16px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <strong><?= htmlspecialchars($booking['name']) ?></strong>
                                        <div style="font-size: 0.85rem; color: #666;">Réservation d'activité</div>
                                    </div>
                                    <span style="color: #4CAF50;"> Confirmé</span>
                                </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Boutons d'action -->
                    <div class="confirmation-actions">
                        <a href="<?= BASE_URL ?>/destinations" class="btn-primary-confirmation">
                            Maps Continuer l'Exploration
                        </a>
                        <a href="<?= BASE_URL ?>/profile" class="btn-secondary-confirmation">
                            Adulte Mes Réservations
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
