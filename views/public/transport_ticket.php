<?php
$pageTitle = 'Billet de Transport - VoyagePlan';
$user = authUser();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .ticket-container { box-shadow: none !important; border: 2px solid #333 !important; }
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        
        .ticket-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .ticket-header {
            background: linear-gradient(135deg, #1A2B4A 0%, #2D4A7C 100%);
            color: white;
            padding: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .ticket-header h1 {
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .ticket-logo {
            font-size: 2rem;
            font-weight: 700;
            color: #C67B4E;
        }
        
        .ticket-body {
            padding: 30px;
        }
        
        .booking-ref {
            background: #FAF7F2;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .booking-ref-label {
            font-size: 0.9rem;
            color: #666;
        }
        
        .booking-ref-number {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1A2B4A;
            font-family: monospace;
        }
        
        .ticket-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }
        
        .ticket-section {
            background: #f9f8f5;
            padding: 20px;
            border-radius: 12px;
        }
        
        .ticket-section h3 {
            font-size: 0.9rem;
            color: #666;
            text-transform: uppercase;
            margin-bottom: 10px;
            letter-spacing: 0.5px;
        }
        
        .ticket-section .value {
            font-size: 1.2rem;
            font-weight: 600;
            color: #1A2B4A;
        }
        
        .passengers-list {
            margin-top: 15px;
        }
        
        .passenger-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #E8E3DC;
        }
        
        .passenger-item:last-child {
            border-bottom: none;
        }
        
        .price-section {
            background: #1A2B4A;
            color: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 25px;
        }
        
        .price-label {
            font-size: 0.9rem;
            opacity: 0.8;
            margin-bottom: 5px;
        }
        
        .price-amount {
            font-size: 2.5rem;
            font-weight: 700;
            color: #C67B4E;
        }
        
        .qr-section {
            text-align: center;
            padding: 20px;
            border: 2px dashed #E8E3DC;
            border-radius: 12px;
            margin-bottom: 25px;
        }
        
        .qr-placeholder {
            width: 150px;
            height: 150px;
            background: #1A2B4A;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.8rem;
        }
        
        .qr-text {
            font-size: 0.85rem;
            color: #666;
        }
        
        .ticket-footer {
            background: #FAF7F2;
            padding: 20px;
            text-align: center;
            font-size: 0.85rem;
            color: #666;
        }
        
        .ticket-footer strong {
            color: #1A2B4A;
        }
        
        .actions {
            text-align: center;
            padding: 20px;
            background: #f9f8f5;
        }
        
        .btn {
            display: inline-block;
            padding: 14px 30px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.3s;
            margin: 5px;
        }
        
        .btn-primary {
            background: #C67B4E;
            color: white;
        }
        
        .btn-primary:hover {
            background: #A85D34;
        }
        
        .btn-secondary {
            background: transparent;
            color: #1A2B4A;
            border: 2px solid #1A2B4A;
        }
        
        .btn-secondary:hover {
            background: #1A2B4A;
            color: white;
        }
        
        .ticket-type {
            display: inline-block;
            padding: 8px 16px;
            background: #C67B4E;
            color: white;
            border-radius: 20px;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .icon { margin-right: 5px; }
        
        @media (max-width: 600px) {
            .ticket-grid { grid-template-columns: 1fr; }
            .ticket-header { flex-direction: column; text-align: center; gap: 10px; }
        }
    </style>
</head>
<body>
    <div class="ticket-container">
        <div class="ticket-header">
            <div>
                <h1>Billet Billet de Transport</h1>
                <p style="opacity: 0.8; margin-top: 5px;">VoyagePlan - Confirmation de réservation</p>
            </div>
            <div class="ticket-logo">VoyagePlan</div>
        </div>
        
        <div class="ticket-body">
            <div class="booking-ref">
                <span class="booking-ref-label">Référence de réservation</span>
                <span class="booking-ref-number"><?= $bookingRef ?></span>
            </div>
            
            <div class="ticket-grid">
                <div class="ticket-section">
                    <h3>Train Type de Transport</h3>
                    <div class="value"><?= ucfirst($transportItem['name']) ?></div>
                </div>
                
                <div class="ticket-section">
                    <h3>Date Date de départ</h3>
                    <div class="value"><?= date('d/m/Y', strtotime($transportItem['departure_date'])) ?></div>
                </div>
                
                <div class="ticket-section">
                    <h3> Compagnie</h3>
                    <div class="value"><?= htmlspecialchars($transport->company ?? 'VoyagePlan') ?></div>
                </div>
                
                <div class="ticket-section">
                    <h3>Lieu Itinéraire</h3>
                    <div class="value"><?= htmlspecialchars(($transport->departure_city ?? 'Départ') . ' → ' . ($transport->arrival_city ?? 'Arrivée')) ?></div>
                </div>
            </div>
            
            <div class="ticket-section">
                <h3>Personnes Passagers (<?= $passengers ?>)</h3>
                <div class="passengers-list">
                    <?php for($i = 1; $i <= $passengers; $i++): ?>
                    <div class="passenger-item">
                        <span>Passager <?= $i ?></span>
                        <span> Confirmé</span>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
            
            <div class="price-section">
<div class="price-label">Montant total payé</div>
                <div class="price-amount"><?= formatPrice($transportItem['total_price']) ?></div>
            </div>
            
            <div class="qr-section">
                <?php $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' . urlencode($bookingRef); ?>
                <img src="<?= $qrUrl ?>" alt="QR Code">
                <div class="qr-text">Scannez ce code à l'embarquement</div>
            </div>
            
            <div class="ticket-footer">
                <p><strong>Instructions importantes:</strong></p>
                <p>• Veuillez arriver au moins 30 minutes avant le départ</p>
                <p>• Apresentz ce billet (imprimé ou numérique) lors de l'embarquement</p>
                <p>• Une pièce d'identité valide est requise pour tous les passagers</p>
                <p style="margin-top: 15px; font-style: italic;">Date de réservation: <?= $bookingDate ?></p>
            </div>
        </div>
        
        <div class="actions no-print">
            <button onclick="window.print()" class="btn btn-primary">
                ️ Imprimer / Sauvegarder PDF
            </button>
            <a href="<?= BASE_URL ?>/cart" class="btn btn-secondary">
                ← Retour au panier
            </a>
        </div>
    </div>
</body>
</html>