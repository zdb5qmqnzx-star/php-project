<?php
$pageTitle = 'Mes Billets - VoyagePlan';
$user = authUser();

$reservations = $reservations ?? [];
?>

<style>
.tickets-page {
    padding: 40px 0;
}

.tickets-header {
    margin-bottom: 30px;
}

.tickets-header h1 {
    color: #1A2B4A;
    font-size: 2rem;
}

.tickets-tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
    border-bottom: 2px solid #E8E3DC;
    padding-bottom: 10px;
}

.tickets-tab {
    padding: 12px 24px;
    background: transparent;
    border: none;
    color: #666;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    border-radius: 8px 8px 0 0;
    transition: all 0.3s;
}

.tickets-tab:hover {
    background: #FAF7F2;
    color: #1A2B4A;
}

.tickets-tab.active {
    background: #C67B4E;
    color: white;
}

.tickets-grid {
    display: grid;
    gap: 20px;
}

.ticket-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
}

.ticket-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.ticket-card-header {
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    border-bottom: 1px solid #E8E3DC;
}

.ticket-type {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
}

.ticket-type.transport {
    background: #E3F2FD;
    color: #1565C0;
}

.ticket-type.hotel {
    background: #FFF3E0;
    color: #E65100;
}

.ticket-type.activity {
    background: #E8F5E9;
    color: #2E7D32;
}

.ticket-status {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.ticket-status.confirmed {
    background: #E8F5E9;
    color: #2E7D32;
}

.ticket-status.pending {
    background: #FFF3E0;
    color: #E65100;
}

.ticket-card-body {
    padding: 20px;
}

.ticket-name {
    font-size: 1.3rem;
    font-weight: 700;
    color: #1A2B4A;
    margin-bottom: 12px;
}

.ticket-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 16px;
    margin-bottom: 16px;
}

.ticket-detail {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.ticket-detail-label {
    font-size: 0.8rem;
    color: #666;
    text-transform: uppercase;
}

.ticket-detail-value {
    font-size: 1rem;
    font-weight: 600;
    color: #1A2B4A;
}

.ticket-price {
    font-size: 1.5rem;
    font-weight: 700;
    color: #C67B4E;
    padding-top: 16px;
    border-top: 1px solid #E8E3DC;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.ticket-card-footer {
    padding: 20px;
    background: #FAF7F2;
    display: flex;
    gap: 12px;
    justify-content: flex-end;
}

.btn-ticket {
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-ticket-primary {
    background: #C67B4E;
    color: white;
    border: none;
    cursor: pointer;
}

.btn-ticket-primary:hover {
    background: #A85D34;
}

.btn-ticket-secondary {
    background: transparent;
    color: #1A2B4A;
    border: 2px solid #1A2B4A;
}

.btn-ticket-secondary:hover {
    background: #1A2B4A;
    color: white;
}

.empty-tickets {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.empty-icon {
    font-size: 4rem;
    margin-bottom: 20px;
}

.empty-title {
    font-size: 1.5rem;
    color: #1A2B4A;
    margin-bottom: 10px;
}

.empty-text {
    color: #666;
    margin-bottom: 24px;
}

@media (max-width: 600px) {
    .tickets-header h1 { font-size: 1.5rem; }
    .tickets-tabs { overflow-x: auto; }
    .ticket-card-header { flex-direction: column; gap: 10px; }
    .ticket-card-footer { flex-direction: column; }
    .btn-ticket { width: 100%; text-align: center; justify-content: center; }
}
</style>

<section class="section">
    <div class="container">
        <div class="tickets-page">
            <div class="tickets-header">
                <h1>Billet Mes Billets</h1>
                <p style="color: #666;">Gérez et consultez tous vos billets de voyage</p>
            </div>
            
            <?php if (empty($reservations)): ?>
                <div class="empty-tickets">
                    <div class="empty-icon">Ticket</div>
                    <h2 class="empty-title">Aucun billet trouvé</h2>
                    <p class="empty-text">Vous n'avez pas encore de réservations. Explorez nos offres pour planifier votre prochain voyage!</p>
                    <a href="<?= BASE_URL ?>/destinations" class="btn btn-primary" style="display: inline-block; padding: 14px 28px; background: #C67B4E; color: white; text-decoration: none; border-radius: 10px; font-weight: 600;">
                        Explorer les destinations
                    </a>
                </div>
            <?php else: ?>
                <div class="tickets-grid">
                    <?php foreach ($reservations as $res): 
                        $reservation = is_array($res) ? $res : (array)$res;
                    ?>
                        <?php
                        $itemType = $reservation['item_type'] ?? '';
                        $typeClass = '';
                        $typeLabel = '';
                        $icon = '';
                        
                        // Handle various type formats
                        if (strpos($itemType, 'transport') !== false) {
                            $typeClass = 'transport';
                            $typeLabel = 'Transport';
                            $icon = 'Train';
                        } elseif (strpos($itemType, 'hotel') !== false) {
                            $typeClass = 'hotel';
                            $typeLabel = 'Hôtel';
                            $icon = 'Hotel';
                        } elseif (strpos($itemType, 'activity') !== false) {
                            $typeClass = 'activity';
                            $typeLabel = 'Activité';
                            $icon = 'Activite';
                        } else {
                            $typeClass = 'transport';
                            $typeLabel = 'Réservation';
                            $icon = 'Info';
                        }
                        
                        // Determine if we can show ticket
                        $canShowTicket = (strpos($itemType, 'transport') !== false);
                        
                        // Get item name based on type
                        $itemName = $reservation['item_name'] ?? 'Réservation #' . $reservation['id'];
                        ?>
                        <div class="ticket-card">
                            <div class="ticket-card-header">
                                <div>
                                    <span class="ticket-type <?= $typeClass ?>"><?= $icon ?> <?= $typeLabel ?></span>
                                </div>
                                <span class="ticket-status <?= $reservation['status'] ?>"> <?= ucfirst($reservation['status']) ?></span>
                            </div>
                            
                            <div class="ticket-card-body">
                                <h3 class="ticket-name"><?= htmlspecialchars($itemName) ?></h3>
                                
                                <div class="ticket-details">
                                    <?php if (!empty($reservation['check_in'])): ?>
                                        <div class="ticket-detail">
                                            <span class="ticket-detail-label">Date Arrivée</span>
                                            <span class="ticket-detail-value"><?= date('d/m/Y', strtotime($reservation['check_in'])) ?></span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($reservation['check_out'])): ?>
                                        <div class="ticket-detail">
                                            <span class="ticket-detail-label">Date Départ</span>
                                            <span class="ticket-detail-value"><?= date('d/m/Y', strtotime($reservation['check_out'])) ?></span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="ticket-detail">
                                        <span class="ticket-detail-label">Personnes Voyageurs</span>
                                        <span class="ticket-detail-value"><?= $reservation['guests'] ?? 1 ?> personne(s)</span>
                                    </div>
                                    
                                    <div class="ticket-detail">
                                        <span class="ticket-detail-label">Date Réservé le</span>
                                        <span class="ticket-detail-value"><?= date('d/m/Y', strtotime($reservation['created_at'])) ?></span>
                                    </div>
                                </div>
                                
                                <div class="ticket-price">
                                    <span>Montant total</span>
                                    <span><?= formatPrice($reservation['total_price']) ?></span>
                                </div>
</div>
                            
                            <div class="ticket-card-footer">
                                <?php 
                                $detailUrl = BASE_URL . '/profile';
                                if (strpos($itemType, 'destination') !== false) {
                                    $detailUrl = BASE_URL . '/destination?id=' . $reservation['item_id'];
                                } elseif (strpos($itemType, 'hotel') !== false) {
                                    $detailUrl = BASE_URL . '/hotel?id=' . $reservation['item_id'];
                                } elseif (strpos($itemType, 'restaurant') !== false) {
                                    $detailUrl = BASE_URL . '/restaurant?id=' . $reservation['item_id'];
                                } elseif (strpos($itemType, 'transport') !== false) {
                                    $detailUrl = BASE_URL . '/transport?id=' . $reservation['item_id'];
                                } elseif (strpos($itemType, 'activity') !== false) {
                                    $detailUrl = BASE_URL . '/activity?id=' . $reservation['item_id'];
                                }
                                ?>
                                <?php if ($canShowTicket && !empty($reservation['item_id'])): ?>
                                    <a href="<?= BASE_URL ?>/transport/ticket?id=<?= $reservation['item_id'] ?>" class="btn-ticket btn-ticket-primary">
                                        Billet Voir le billet
                                    </a>
                                <?php endif; ?>
                                <a href="<?= $detailUrl ?>" class="btn-ticket btn-ticket-secondary">
                                    Voir details
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>