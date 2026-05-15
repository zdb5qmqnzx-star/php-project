<?php
$pageTitle = 'Paiement - VoyagePlan';
?>

<style>
.payment-page {
    min-height: 70vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 0;
}

.payment-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    max-width: 1000px;
    width: 100%;
}

.payment-summary {
    background: #FAF7F2;
    padding: 30px;
    border-radius: 16px;
}

.payment-summary h3 {
    color: #1A2B4A;
    font-size: 1.3rem;
    margin-bottom: 20px;
    border-bottom: 2px solid #C67B4E;
    padding-bottom: 10px;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #E8E3DC;
}

.summary-item:last-child {
    border-bottom: none;
}

.summary-item strong {
    color: #1A2B4A;
}

.summary-total {
    font-size: 1.5rem;
    color: #C67B4E;
    font-weight: 700;
    text-align: center;
    padding-top: 20px;
    margin-top: 20px;
    border-top: 2px solid #C67B4E;
}

.payment-form {
    background: white;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 4px 16px rgba(26,43,74,0.1);
}

.payment-form h3 {
    color: #1A2B4A;
    font-size: 1.3rem;
    margin-bottom: 20px;
}

.form-section {
    margin-bottom: 20px;
}

.form-section h4 {
    color: #1A2B4A;
    font-size: 0.95rem;
    font-weight: 600;
    margin-bottom: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.form-row.full {
    grid-template-columns: 1fr;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    color: #666;
    font-size: 0.85rem;
    margin-bottom: 6px;
    font-weight: 500;
}

.form-group input, .form-group select {
    padding: 10px 12px;
    border: 1px solid #E8E3DC;
    border-radius: 8px;
    font-size: 0.95rem;
    font-family: inherit;
    transition: border-color 0.3s;
}

.form-group input:focus, .form-group select:focus {
    outline: none;
    border-color: #C67B4E;
    box-shadow: 0 0 0 3px rgba(198, 123, 78, 0.1);
}

.security-info {
    background: #E8F5E9;
    border-left: 4px solid #4CAF50;
    padding: 12px;
    border-radius: 4px;
    font-size: 0.85rem;
    color: #2E7D32;
    margin-top: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.security-badge {
    font-size: 1.2rem;
}

.btn-pay {
    width: 100%;
    padding: 14px;
    background: #C67B4E;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s;
    margin-top: 20px;
}

.btn-pay:hover {
    background: #A85D34;
}

.btn-pay:active {
    transform: scale(0.98);
}

.payment-methods {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 20px;
}

.payment-method {
    display: flex;
    align-items: center;
    padding: 12px;
    border: 2px solid #E8E3DC;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
}

.payment-method input[type="radio"] {
    margin-right: 8px;
    width: 16px;
    height: 16px;
    cursor: pointer;
}

.payment-method:hover {
    border-color: #C67B4E;
    background: #FAF7F2;
}

.payment-method.active {
    border-color: #C67B4E;
    background: #FAF7F2;
}

.card-preview {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    border-radius: 8px;
    margin-top: 15px;
    font-family: 'Courier New', monospace;
}

.card-preview-number {
    font-size: 1.3rem;
    letter-spacing: 2px;
    margin-bottom: 20px;
}

.card-preview-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-preview-name {
    font-size: 0.9rem;
    opacity: 0.9;
}

.card-preview-expiry {
    font-size: 0.9rem;
    opacity: 0.9;
}

@media (max-width: 768px) {
    .payment-container {
        grid-template-columns: 1fr;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .payment-methods {
        grid-template-columns: 1fr;
    }
}
</style>

<section class="page-header">
    <div class="container">
        <h1>Paiement <em>Sécurisé</em></h1>
        <p>Finalisez votre réservation de voyage</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="payment-page">
            <div class="payment-container">
                <!-- Récapitulatif -->
                <div class="payment-summary">
                    <h3>Info Récapitulatif</h3>
                    <?php foreach ($cartItems as $item): ?>
                    <div class="summary-item">
                        <div>
                            <strong><?= htmlspecialchars($item['name']) ?></strong>
                            <br>
                            <small style="color:#999;">x<?= $item['quantity'] ?? 1 ?></small>
                        </div>
                        <span><?= formatPrice(($item['price'] ?? $item['total_price'] ?? 0) * ($item['quantity'] ?? 1)) ?></span>
                    </div>
                    <?php endforeach; ?>
                    
                    <div class="summary-total">
                        <?= formatPrice($total) ?>
                    </div>
                    
                    <div style="margin-top:20px;padding:12px;background:white;border-radius:8px;text-align:center;">
                        <small style="color:#666;">
                            OK Paiement 100% sécurisé<br>
                            Verrou Vos données sont chiffrées
                        </small>
                    </div>
                </div>

                <!-- Formulaire de paiement -->
                <div class="payment-form">
                    <h3>Carte Informations de Paiement</h3>
                    
                    <form method="POST" action="<?= BASE_URL ?>/payment/process" id="paymentForm">
                        <!-- Méthode de paiement -->
                        <div class="form-section">
                            <h4>Choisir la méthode</h4>
                            <div class="payment-methods">
                                <label class="payment-method active">
                                    <input type="radio" name="payment_method" value="card" checked>
                                    Carte Carte Bancaire
                                </label>
                                <label class="payment-method">
                                    <input type="radio" name="payment_method" value="wallet">
                                    Prix Portefeuille
                                </label>
                            </div>
                        </div>

                        <!-- Détails de la carte -->
                        <div class="form-section" id="cardSection">
                            <h4>Détails de la Carte</h4>
                            
                            <div class="form-row full">
                                <div class="form-group">
                                    <label>Numéro de Carte</label>
                                    <input type="text" name="card_number" placeholder="4532 1234 5678 9010" maxlength="19" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Nom du Titulaire</label>
                                    <input type="text" name="card_name" placeholder="JOHN DOE" required>
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" placeholder="john@example.com" required value="<?= htmlspecialchars(authUser()['email'] ?? '') ?>">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Date d'Expiration (MM/YY)</label>
                                    <input type="text" name="card_expiry" placeholder="MM/YY" maxlength="5" required>
                                </div>
                                <div class="form-group">
                                    <label>CVV</label>
                                    <input type="text" name="card_cvv" placeholder="123" maxlength="3" required>
                                </div>
                            </div>

                            <div class="form-row full">
                                <div class="form-group">
                                    <label>Adresse de Facturation</label>
                                    <input type="text" name="billing_address" placeholder="123 Rue du Voyage" required>
                                </div>
                            </div>

                            <div class="security-info">
                                <span class="security-badge">Verrou</span>
                                <span>Vos données bancaires sont chiffrées et ne sont jamais stockées</span>
                            </div>
                        </div>

                        <!-- Détails du portefeuille -->
                        <div class="form-section" id="walletSection" style="display:none;">
                            <h4>Connexion au Portefeuille</h4>
                            
                            <div class="form-row full">
                                <div class="form-group">
                                    <label>Identifiant du Portefeuille</label>
                                    <input type="text" name="wallet_id" placeholder="votre_identifiant" disabled>
                                </div>
                            </div>

                            <div class="security-info">
                                <span class="security-badge">OK</span>
                                <span>Connexion rapide et sécurisée avec votre portefeuille numérique</span>
                            </div>
                        </div>

                        <!-- Conditions -->
                        <div class="form-section" style="margin-top:20px;">
                            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                                <input type="checkbox" name="agree_terms" required>
                                <span style="color:#666;font-size:0.9rem;">
                                    J'accepte les <a href="#" style="color:#C67B4E;text-decoration:underline;">conditions d'utilisation</a> et la <a href="#" style="color:#C67B4E;text-decoration:underline;">politique de confidentialité</a>
                                </span>
                            </label>
                        </div>

                        <button type="submit" class="btn-pay">Verrou Payer <?= formatPrice($total) ?></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Gestion des méthodes de paiement
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const cardSection = document.getElementById('cardSection');
        const walletSection = document.getElementById('walletSection');
        
        if (this.value === 'card') {
            cardSection.style.display = 'block';
            walletSection.style.display = 'none';
            document.querySelector('input[name="card_number"]').required = true;
        } else {
            cardSection.style.display = 'none';
            walletSection.style.display = 'block';
            document.querySelector('input[name="card_number"]').required = false;
        }
    });
});

// Mise à jour visuelle du numéro de carte
document.querySelector('input[name="card_number"]').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\s/g, '');
    let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
    e.target.value = formattedValue;
});

// Validation de la date d'expiration
document.querySelector('input[name="card_expiry"]').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2, 4);
    }
    e.target.value = value;
});

// Validation du CVV
document.querySelector('input[name="card_cvv"]').addEventListener('input', function(e) {
    e.target.value = e.target.value.replace(/\D/g, '');
});

// Mise à jour des méthodes de paiement actives
document.querySelectorAll('.payment-method').forEach(method => {
    method.addEventListener('click', function() {
        document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('active'));
        this.classList.add('active');
        this.querySelector('input[type="radio"]').checked = true;
    });
});

// Validation du formulaire
document.getElementById('paymentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const method = document.querySelector('input[name="payment_method"]:checked').value;
    
    if (method === 'card') {
        const cardNumber = document.querySelector('input[name="card_number"]').value.replace(/\s/g, '');
        const expiry = document.querySelector('input[name="card_expiry"]').value;
        const cvv = document.querySelector('input[name="card_cvv"]').value;
        
        // Validation basique
        if (cardNumber.length !== 16) {
            alert('Veuillez entrer un numéro de carte valide (16 chiffres)');
            return;
        }
        if (expiry.length !== 5) {
            alert('Veuillez entrer une date d\'expiration valide (MM/YY)');
            return;
        }
        if (cvv.length !== 3) {
            alert('Veuillez entrer un CVV valide (3 chiffres)');
            return;
        }
    }
    
    if (!document.querySelector('input[name="agree_terms"]').checked) {
        alert('Veuillez accepter les conditions d\'utilisation');
        return;
    }
    
    // Soumettre le formulaire
    this.submit();
});
</script>
