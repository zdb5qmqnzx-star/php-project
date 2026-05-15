<?php
$pageTitle = 'Planificateur de Budget - VoyagePlan';
?>

<style>
.budget-planner-page {
    min-height: 100vh;
    background: linear-gradient(135deg, #FAF7F2 0%, #F0F4F8 100%);
}

.planner-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

/* Header Styles */
.page-header {
    text-align: center;
    padding: 60px 0 40px;
    background: white;
    border-radius: 20px;
    margin-bottom: 30px;
    box-shadow: 0 4px 20px rgba(26,43,74,0.08);
}

.page-header h1 {
    font-size: 2.5rem;
    color: #1A2B4A;
    margin-bottom: 10px;
    background: linear-gradient(to right, #1A2B4A, #C67B4E);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.page-header p {
    font-size: 1.2rem;
    color: #666;
    max-width: 600px;
    margin: 0 auto;
}

/* Form Styles */
.planner-form-container, .plan-result {
    background: white;
    border-radius: 20px;
    box-shadow: 0 4px 20px rgba(26,43,74,0.1);
    padding: 40px;
    margin-bottom: 30px;
}

.planner-intro {
    text-align: center;
    margin-bottom: 40px;
}

.planner-intro h2 {
    color: #1A2B4A;
    font-size: 1.8rem;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

.planner-intro h2::before,
.planner-intro h2::after {
    content: '';
    flex: 1;
    height: 2px;
    background: linear-gradient(to right, transparent, #C67B4E, transparent);
}

.planner-intro p {
    color: #666;
    line-height: 1.7;
    font-size: 1.1rem;
    max-width: 700px;
    margin: 0 auto;
}

.planner-form {
    background: #FAF7F2;
    padding: 30px;
    border-radius: 16px;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
    margin-bottom: 24px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    font-weight: 600;
    margin-bottom: 8px;
    color: #1A2B4A;
    font-size: 0.95rem;
}

.form-group input,
.form-group select {
    padding: 14px 16px;
    border: 2px solid #E8E3DC;
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s ease;
    font-family: inherit;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #C67B4E;
    box-shadow: 0 0 0 4px rgba(198, 123, 78, 0.15);
    background: white;
}

.form-group input::placeholder {
    color: #999;
}

.form-group select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 24 24' fill='%23999999' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 16px center;
}

.btn-primary {
    background: linear-gradient(to right, #C67B4E, #A85D34);
    color: white;
    border: none;
    padding: 16px 32px;
    font-size: 1.1rem;
    font-weight: 600;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(198, 123, 78, 0.3);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(198, 123, 78, 0.4);
}

.btn-primary:active {
    transform: translateY(0);
}

/* Plan Result Styles */
.plan-result {
    animation: slideInUp 0.6s ease-out;
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.plan-header {
    text-align: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid #F0F4F8;
}

.plan-header h2 {
    color: #1A2B4A;
    font-size: 2rem;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

.plan-header p {
    color: #666;
    font-size: 1.1rem;
    max-width: 600px;
    margin: 0 auto;
}

/* Budget Overview */
.budget-overview {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-bottom: 40px;
}

.budget-circle {
    text-align: center;
    padding: 20px;
}

.budget-circle svg {
    width: 180px;
    height: 180px;
    margin-bottom: 20px;
}

.budget-percent {
    font-size: 3rem;
    font-weight: 700;
    color: #C67B4E;
    margin: 0;
}

.budget-percent-small {
    font-size: 1.2rem;
    color: #666;
    margin-top: -10px;
    display: block;
}

.budget-stats {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.stat {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px;
    background: #FAF7F2;
    border-radius: 12px;
}

.stat-label {
    color: #666;
    font-weight: 500;
    font-size: 0.95rem;
}

.stat-value {
    font-weight: 600;
    font-size: 1.1rem;
    color: #1A2B4A;
}

.stat-value.negative {
    color: #E53935;
}

/* Plan Sections */
.plan-sections {
    margin-bottom: 40px;
}

.plan-section {
    margin-bottom: 30px;
}

.plan-section h3 {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #1A2B4A;
    font-size: 1.5rem;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid #F0F4F8;
}

.plan-item {
    display: flex;
    background: #F8F9FA;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 16px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    transition: transform 0.3s, box-shadow 0.3s;
}

.plan-item:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.plan-item-info {
    flex: 1;
    padding: 20px;
}

.plan-item-info h4 {
    color: #1A2B4A;
    margin: 0 0 8px 0;
    font-size: 1.1rem;
}

.plan-item-info p {
    color: #666;
    margin: 0;
    font-size: 0.9rem;
    display: flex;
    gap: 12px;
    align-items: center;
}

.plan-item-price {
    background: linear-gradient(to right, #C67B4E, #A85D34);
    color: white;
    padding: 20px 24px;
    font-weight: 600;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Actions */
.plan-actions {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-outline {
    border: 2px solid #C67B4E;
    color: #C67B4E;
    background: transparent;
    padding: 12px 24px;
    border-radius: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-outline:hover {
    background: #C67B4E;
    color: white;
    transform: translateY(-2px);
}

/* Responsive */
@media (max-width: 768px) {
    .page-header h1 {
        font-size: 2rem;
    }
    
    .page-header p {
        font-size: 1rem;
    }
    
    .planner-form-container, .plan-result {
        padding: 24px;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .budget-overview {
        grid-template-columns: 1fr;
    }
    
    .plan-actions {
        flex-direction: column;
        align-items: stretch;
    }
    
    .btn-outline, .btn-primary {
        width: 100%;
        text-align: center;
    }
}

@media (max-width: 480px) {
    .planner-form-container, .plan-result {
        padding: 16px;
    }
    
    .page-header {
        padding: 40px 0 20px;
    }
    
    .page-header h1 {
        font-size: 1.8rem;
    }
    
    .plan-header h2 {
        font-size: 1.5rem;
    }
}
</style>

<section class="page-header">
    <div class="container">
        <h1>Planificateur <em>Intelligent</em></h1>
        <p>Créez votre voyage parfait selon votre budget</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (!isset($plan)): ?>
        <div class="planner-form-container">
            <div class="planner-intro">
                <h2>Comment ça marche ?</h2>
                <p>Indiquez vos préférences et notre algorithme créera automatiquement un itinerary optimal selon votre budget.</p>
            </div>
            
            <form class="planner-form" method="POST" action="<?= BASE_URL ?>/budget/generate">
                <div class="form-row">
                    <div class="form-group">
                        <label>Lieu Destination</label>
                        <select name="destination_id" required>
                            <option value="">Sélectionnez une destination</option>
                            <?php foreach ($destinations as $dest): ?>
                            <option value="<?= $dest->id ?>"><?= htmlspecialchars($dest->name) ?> - <?= htmlspecialchars($dest->city) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Prix Budget total (DH)</label>
                        <input type="number" name="budget" required min="100" placeholder="Ex: 5000">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Date Durée du voyage (jours)</label>
                        <input type="number" name="duration" required min="1" max="30" value="3">
                    </div>
                    <div class="form-group">
                        <label>Personnes Nombre de personnes</label>
                        <input type="number" name="people" required min="1" max="20" value="1">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg">Générer mon plan</button>
            </form>
        </div>
        <?php else: ?>
        <div class="plan-result">
            <div class="plan-header">
                <h2>Voyage à <?= htmlspecialchars($destination->name) ?></h2>
                <p><?= $duration ?> jours • <?= $people ?> personne(s) • Budget: <?= formatPrice($budget) ?></p>
            </div>
            
            <div class="budget-overview">
                <div class="budget-circle">
                    <svg viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="45" fill="none" stroke="#ede8e0" stroke-width="10"/>
                        <circle cx="50" cy="50" r="45" fill="none" stroke="var(--terracotta)" stroke-width="10" 
                                stroke-dasharray="<?= 283 * $plan['percentage_used'] / 100 ?> 283" stroke-linecap="round"
                                transform="rotate(-90 50 50)"/>
                    </svg>
                    <div class="budget-percent"><?= $plan['percentage_used'] ?>%</div>
                    <div class="budget-percent-small">du budget utilisé</div>
                </div>
                <div class="budget-stats">
                    <div class="stat">
                        <span class="stat-label">Budget total</span>
                        <span class="stat-value"><?= formatPrice($budget) ?></span>
                    </div>
                    <div class="stat">
                        <span class="stat-label">Dépensé</span>
                        <span class="stat-value"><?= formatPrice($plan['total']) ?></span>
                    </div>
                    <div class="stat">
                        <span class="stat-label">Restant</span>
                        <span class="stat-value <?= $plan['budget_remaining'] < 0 ? 'negative' : '' ?>"><?= formatPrice($plan['budget_remaining']) ?></span>
                    </div>
                </div>
            </div>
            
            <div class="plan-sections">
                <?php if ($plan['hotel']): ?>
                <div class="plan-section">
                    <h3>Hotel Hébergement</h3>
                    <div class="plan-item">
                        <div class="plan-item-info">
                            <h4><?= htmlspecialchars($plan['hotel']->name) ?></h4>
                            <p><?= str_repeat('', $plan['hotel']->stars) ?> • <?= $duration ?> nuits</p>
                        </div>
                        <div class="plan-item-price"><?= formatPrice($plan['hotel_total']) ?></div>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($plan['transports'])): ?>
                <div class="plan-section">
                    <h3>Avion Transports</h3>
                    <?php foreach ($plan['transports'] as $transport): ?>
                    <div class="plan-item">
                        <div class="plan-item-info">
                            <h4><?= htmlspecialchars(ucfirst($transport->type)) ?></h4>
                            <p><?= htmlspecialchars($transport->company ?? '') ?></p>
                        </div>
                        <div class="plan-item-price"><?= formatPrice($transport->price) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($plan['activities'])): ?>
                <div class="plan-section">
                    <h3>Activite Activités</h3>
                    <?php foreach ($plan['activities'] as $activity): ?>
                    <div class="plan-item">
                        <div class="plan-item-info">
                            <h4><?= htmlspecialchars($activity->name) ?></h4>
                            <p><?= htmlspecialchars($activity->duration ?? '') ?></p>
                        </div>
                        <div class="plan-item-price"><?= formatPrice($activity->price) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($plan['restaurants'])): ?>
                <div class="plan-section">
                    <h3>Restaurant Restaurants</h3>
                    <?php foreach ($plan['restaurants'] as $restaurant): ?>
                    <div class="plan-item">
                        <div class="plan-item-info">
                            <h4><?= htmlspecialchars($restaurant->name) ?></h4>
                            <p><?= htmlspecialchars($restaurant->specialty) ?></p>
                        </div>
                        <div class="plan-item-price"><?= formatPrice($restaurant->avg_price) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="plan-actions">
                <a href="<?= BASE_URL ?>/budget-planner" class="btn btn-outline">Nouveau plan</a>
                <a href="<?= BASE_URL ?>/cart" class="btn btn-primary">Voir le panier</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
