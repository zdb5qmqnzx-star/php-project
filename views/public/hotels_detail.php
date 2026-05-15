<?php
$pageTitle = $hotel->name . ' - VoyagePlan';
?>

<style>
.detail-hero {
    background: linear-gradient(135deg, #1A2B4A 0%, #2D4A7C 100%);
    padding: 80px 0;
    color: white;
}
.detail-container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
.detail-header { display: flex; gap: 40px; flex-wrap: wrap; align-items: center; }
.detail-image { width: 450px; height: 350px; border-radius: 20px; overflow: hidden; flex-shrink: 0; box-shadow: 0 8px 32px rgba(0,0,0,0.3); }
.detail-image img { width: 100%; height: 100%; object-fit: cover; }
.detail-info { flex: 1; min-width: 300px; }
.detail-title { font-size: 2.5rem; margin-bottom: 12px; font-weight: 700; }
.detail-location { font-size: 1.1rem; color: rgba(255,255,255,0.85); margin-bottom: 16px; }
.detail-stars { font-size: 1.5rem; color: #FFD700; margin-bottom: 20px; }
.detail-price { font-size: 2.2rem; font-weight: 700; color: #C67B4E; margin-bottom: 24px; }
.detail-price span { font-size: 1rem; color: rgba(255,255,255,0.7); }
.detail-section { padding: 60px 0; background: #f9f8f5; }
.detail-section-alt { background: white; }
.btn-book { display: inline-block; padding: 14px 32px; background: #C67B4E; color: white; border-radius: 8px; font-weight: 600; text-decoration: none; font-size: 1.1rem; transition: all 0.3s; }
.btn-book:hover { background: #A65D3A; transform: translateY(-2px); }
.btn-map { display: inline-block; margin-right: 12px; padding: 12px 24px; background: #4285F4; color: white; border-radius: 8px; font-weight: 600; text-decoration: none; transition: all 0.3s; }
.btn-map:hover { background: #3367D6; transform: translateY(-2px); }
.info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 24px; margin-top: 24px; }
.info-box { background: white; padding: 28px; border-radius: 16px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
.info-label { font-size: 0.85rem; color: #888; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
.info-value { font-size: 1.15rem; color: #1A2B4A; font-weight: 600; }
.back-link { display: inline-block; margin-bottom: 24px; color: white; text-decoration: none; font-weight: 500; }
.back-link:hover { text-decoration: underline; }
.map-container { width: 100%; height: 400px; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 32px rgba(0,0,0,0.1); background: #f0f0f0; display: flex; align-items: center; justify-content: center; flex-direction: column; }
.map-placeholder { text-align: center; padding: 40px; }
.map-icon { font-size: 3rem; margin-bottom: 16px; }
.section-title { font-size: 1.8rem; color: #1A2B4A; margin-bottom: 24px; font-weight: 600; }
.services-grid { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 16px; }
.service-tag { background: #EDE8E0; padding: 10px 20px; border-radius: 25px; font-size: 0.95rem; color: #1A2B4A; }
.availability-badge { display: inline-block; padding: 8px 16px; background: #4CAF50; color: white; border-radius: 20px; font-size: 0.9rem; font-weight: 600; }
.availability-badge.low { background: #ff9800; }

/* Reservation Form Styles */
.reservation-form { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); margin-top: 30px; }
.reservation-form h3 { color: #1A2B4A; font-size: 1.4rem; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
.form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 20px; }
.form-group { display: flex; flex-direction: column; }
.form-group label { font-weight: 600; margin-bottom: 8px; color: #1A2B4A; font-size: 0.95rem; }
.form-group input, .form-group select { padding: 14px 16px; border: 2px solid #E8E3DC; border-radius: 12px; font-size: 1rem; transition: all 0.3s; font-family: inherit; }
.form-group input:focus, .form-group select:focus { outline: none; border-color: #C67B4E; box-shadow: 0 0 0 4px rgba(198,123,78,0.15); }

.room-type-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-top: 15px; }
.room-option { border: 2px solid #E8E3DC; border-radius: 16px; padding: 20px; cursor: pointer; transition: all 0.3s; position: relative; }
.room-option:hover { border-color: #C67B4E; transform: translateY(-3px); }
.room-option.selected { border-color: #C67B4E; background: #FFF8F0; }
.room-option input { position: absolute; opacity: 0; }
.room-option-name { font-weight: 700; font-size: 1.1rem; color: #1A2B4A; margin-bottom: 8px; }
.room-option-price { font-size: 1.4rem; color: #C67B4E; font-weight: 700; }
.room-option-price span { font-size: 0.9rem; color: #666; font-weight: 400; }
.room-option-avail { font-size: 0.85rem; color: #4CAF50; margin-top: 8px; }

.btn-reserver { background: linear-gradient(to right, #C67B4E, #A85D34); color: white; border: none; padding: 18px 32px; font-size: 1.1rem; font-weight: 700; border-radius: 12px; cursor: pointer; transition: all 0.3s; width: 100%; margin-top: 25px; text-transform: uppercase; letter-spacing: 1px; }
.btn-reserver:hover { background: #A85D34; transform: translateY(-2px); }

.price-summary { background: #FAF7F2; border-radius: 16px; padding: 20px; margin-top: 25px; }
.price-summary h4 { color: #1A2B4A; margin-bottom: 15px; font-size: 1.1rem; }
.price-line { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #E8E3DC; }
.price-line:last-child { border-bottom: none; }
.price-label { color: #666; }
.price-value { font-weight: 600; color: #1A2B4A; }
.price-total { font-size: 1.8rem; color: #C67B4E; font-weight: 700; text-align: center; padding-top: 15px; margin-top: 15px; border-top: 2px solid #C67B4E; }

.error-msg { background: #FFEBEE; border-left: 4px solid #F44336; color: #C62828; padding: 12px; border-radius: 4px; margin-top: 15px; display: none; }
.success-msg { background: #E8F5E9; border-left: 4px solid #4CAF50; color: #2E7D32; padding: 12px; border-radius: 4px; margin-top: 15px; display: none; }

@media (max-width: 768px) {
    .detail-header { flex-direction: column; }
    .detail-image { width: 100%; }
    .room-type-grid { grid-template-columns: 1fr; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkIn = document.getElementById('check_in');
    const checkOut = document.getElementById('check_out');
    const adultsSelect = document.getElementById('adults');
    const childrenSelect = document.getElementById('children');
    const nightsEl = document.getElementById('nights-display');
    const adultsDisplay = document.getElementById('adults-display');
    const childrenDisplay = document.getElementById('children-display');
    const roomTypeDisplay = document.getElementById('room-type-display');
    const totalNights = document.getElementById('total_nights');
    const totalPriceEl = document.getElementById('total-price');
    const totalPriceInput = document.getElementById('total_price');
    const roomOptions = document.querySelectorAll('.room-option');
    const form = document.getElementById('hotel-form');
    const errorMsg = document.getElementById('error-msg');
    const availInfo = document.getElementById('avail-info');
    
    let selectedRoomType = 'double';
    let selectedRoomPrice = <?= $hotel->price_per_night ?>;
    let selectedRoomAvail = <?= $hotel->availability ?? 10 ?>;
    
    // Set min dates
    const today = new Date().toISOString().split('T')[0];
    const tomorrow = new Date(Date.now() + 86400000).toISOString().split('T')[0];
    const dayAfter = new Date(Date.now() + 2*86400000).toISOString().split('T')[0];
    checkIn.min = today;
    checkIn.value = tomorrow;
    checkOut.min = dayAfter;
    checkOut.value = dayAfter;
    
    function calculatePrice() {
        const checkInDate = new Date(checkIn.value);
        const checkOutDate = new Date(checkOut.value);
        const nights = Math.ceil((checkOutDate - checkInDate) / (1000*3600*24));
        
        if (nights > 0 && selectedRoomPrice > 0) {
            nightsEl.textContent = nights;
            totalNights.value = nights;
            const total = nights * selectedRoomPrice;
            totalPriceEl.textContent = total.toFixed(2) + ' DH';
            totalPriceInput.value = total.toFixed(2);
        } else {
            nightsEl.textContent = '0';
            totalNights.value = 0;
            totalPriceEl.textContent = '0 DH';
            totalPriceInput.value = '0';
        }
    }
    
    function selectRoom(option) {
        roomOptions.forEach(r => r.classList.remove('selected'));
        option.classList.add('selected');
        selectedRoomType = option.dataset.roomType;
        selectedRoomPrice = parseFloat(option.dataset.price);
        selectedRoomAvail = parseInt(option.dataset.avail);
        
        // Update hidden field and display
        document.getElementById('selected_room_type').value = selectedRoomType;
        roomTypeDisplay.textContent = selectedRoomType.charAt(0).toUpperCase() + selectedRoomType.slice(1);
        
        // Update availability display
        availInfo.textContent = 'Disponibilité: ' + selectedRoomAvail + ' chambre(s)';
        availInfo.style.color = selectedRoomAvail > 3 ? '#4CAF50' : '#ff9800';
        
        // Update price per night hidden field
        document.querySelector('input[name="price_per_night"]').value = selectedRoomPrice;
        
        // Recalculate total
        calculatePrice();
    }
    
    function updateGuestDisplays() {
        adultsDisplay.textContent = adultsSelect.value;
        childrenDisplay.textContent = childrenSelect.value;
    }
    
    // Event listeners for dates
    checkIn.addEventListener('change', function() {
        if (new Date(checkOut.value) <= new Date(this.value)) {
            const nextDay = new Date(this.value);
            nextDay.setDate(nextDay.getDate() + 1);
            checkOut.value = nextDay.toISOString().split('T')[0];
        }
        calculatePrice();
    });
    
    checkOut.addEventListener('change', calculatePrice);
    
    // Event listeners for guests
    adultsSelect.addEventListener('change', updateGuestDisplays);
    childrenSelect.addEventListener('change', updateGuestDisplays);
    
    // Event listeners for room selection
    roomOptions.forEach(opt => {
        opt.addEventListener('click', () => selectRoom(opt));
    });
    
    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        errorMsg.style.display = 'none';
        
        if (!selectedRoomType) {
            errorMsg.textContent = 'Veuillez sélectionner un type de chambre';
            errorMsg.style.display = 'block';
            return;
        }
        
        if (parseInt(totalNights.value) < 1) {
            errorMsg.textContent = 'La durée du séjour doit être au moins 1 nuit';
            errorMsg.style.display = 'block';
            return;
        }
        
        this.submit();
    });
    
    // Initialize on page load
    if (roomOptions.length > 0) {
        // Find the selected room option
        const selectedOption = document.querySelector('.room-option.selected') || roomOptions[0];
        selectRoom(selectedOption);
    } else {
        // If no room options, use default hotel price
        calculatePrice();
    }
    
    // Initialize guest displays
    updateGuestDisplays();
});
</script>

<div class="detail-hero">
    <div class="detail-container">
        <a href="/projetphp/hotels" class="back-link">← Retour aux hôtels</a>
        <div class="detail-header">
            <div class="detail-image">
                <img src="http://localhost/projetphp/assets/images/<?= $hotel->image ?? 'default.jpg' ?>" alt="<?= htmlspecialchars($hotel->name) ?>">
            </div>
            <div class="detail-info">
                <h1 class="detail-title"><?= htmlspecialchars($hotel->name) ?></h1>
                <p class="detail-location">Lieu <?= htmlspecialchars($hotel->address ?? '') ?></p>
                <p class="detail-stars"><?= str_repeat('', $hotel->stars) ?></p>
                <p class="detail-price">À partir de <?= formatPrice($hotel->price_per_night) ?> <span>/nuit</span></p>
                <?php if (!empty($hotel->map_link)): ?>
                <a href="<?= htmlspecialchars($hotel->map_link) ?>" target="_blank" class="btn-map">Maps Google Maps</a>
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
                <p class="info-value"><?= str_repeat('', $hotel->stars) ?> (<?= $hotel->stars ?> étoiles)</p>
            </div>
            <div class="info-box">
                <p class="info-label">Destination</p>
                <p class="info-value"><?= htmlspecialchars($hotel->destination_name ?? '') ?></p>
            </div>
            <div class="info-box">
                <p class="info-label">Services</p>
                <p class="info-value">
                    <?php $svcs = json_decode($hotel->services ?? '[]', true); ?>
                    <?= implode(', ', $svcs) ?>
                </p>
            </div>
        </div>
    </div>
</section>

<section class="detail-section detail-section-alt">
    <div class="detail-container">
        <div class="reservation-form">
            <h3>Hotel Réserver cette chambre</h3>
            
            <form method="POST" action="/projetphp/cart/add" id="hotel-form">
                <!-- Dates -->
                <div class="form-row">
                    <div class="form-group">
                        <label>Date Date d'arrivée</label>
                        <input type="date" name="check_in" id="check_in" required>
                    </div>
                    <div class="form-group">
                        <label>Date Date de départ</label>
                        <input type="date" name="check_out" id="check_out" required>
                    </div>
                </div>
                
                <!-- Guests -->
                <div class="form-row">
                    <div class="form-group">
                        <label>Adulte Adultes</label>
                        <select name="adults" id="adults">
                            <option value="1">1 adulte</option>
                            <option value="2" selected>2 adultes</option>
                            <option value="3">3 adultes</option>
                            <option value="4">4 adultes</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Enfant Enfants</label>
                        <select name="children" id="children">
                            <option value="0" selected>0 enfant</option>
                            <option value="1">1 enfant</option>
                            <option value="2">2 enfants</option>
                            <option value="3">3 enfants</option>
                        </select>
                    </div>
                </div>
                
                <!-- Room Types -->
                <div class="form-group">
                    <label>Lit Type de chambre</label>
                    <div class="room-type-grid">
                        <?php 
                        // Get room types from database - we need to pass them from controller
                        $roomTypes = $room_types ?? [];
                        $roomLabels = ['simple' => 'Chambre Simple', 'double' => 'Chambre Double', 'suite' => 'Suite'];
                        $roomIcons = ['simple' => 'Lit', 'double' => 'LitLit', 'suite' => 'Suite'];
                        
                        if (empty($roomTypes)) {
                            // Fallback if no room types in database - use hotel's base price
                            echo '<div class="room-option selected" data-room-type="double" data-price="'.htmlspecialchars($hotel->price_per_night).'" data-avail="'.htmlspecialchars($hotel->availability ?? 10).'">
                                <div class="room-option-name">Lit Chambre Double</div>
                                <div class="room-option-price">'.formatPrice($hotel->price_per_night).' <span>/nuit</span></div>
                                <div class="room-option-avail"> Disponible ('.($hotel->availability ?? 10).')</div>
                            </div>';
                        } else {
                            foreach ($roomTypes as $rt) {
                                $selected = ($rt->room_type == 'double') ? 'selected' : '';
                                echo '<div class="room-option '.$selected.'" data-room-type="'.$rt->room_type.'" data-price="'.$rt->price_per_night.'" data-avail="'.$rt->availability.'">
                                    <div class="room-option-name">'.$roomIcons[$rt->room_type].' '.$roomLabels[$rt->room_type].'</div>
                                    <div class="room-option-price">'.formatPrice($rt->price_per_night).' <span>/nuit</span></div>
                                    <div class="room-option-avail"> Disponible ('.$rt->availability.')</div>
                                </div>';
                            }
                        }
                        ?>
                    </div>
                </div>
                
                <input type="hidden" name="id" value="<?= $hotel->id ?>">
                <input type="hidden" name="type" value="hotel_reservation">
                <input type="hidden" name="name" value="<?= htmlspecialchars($hotel->name) ?>">
                <input type="hidden" name="room_type" id="selected_room_type" value="double">
                <input type="hidden" name="nights" id="total_nights" value="1">
                <input type="hidden" name="price_per_night" value="<?= $hotel->price_per_night ?>">
                <input type="hidden" name="total_price" id="total_price" value="">
                
                <div class="error-msg" id="error-msg"></div>
                
                <!-- Price Summary -->
                <div class="price-summary">
                    <h4>Stats Récapitulatif du prix</h4>
                    <div class="price-line">
                        <span class="price-label">Type de chambre</span>
                        <span class="price-value" id="room-type-display">Double</span>
                    </div>
                    <div class="price-line">
                        <span class="price-label">Nombre de nuits</span>
                        <span class="price-value"><span id="nights-display">--</span> nuits</span>
                    </div>
                    <div class="price-line">
                        <span class="price-label">Adultes</span>
                        <span class="price-value" id="adults-display">2</span>
                    </div>
                    <div class="price-line">
                        <span class="price-label">Enfants</span>
                        <span class="price-value" id="children-display">0</span>
                    </div>
                    <div class="price-total">
                        Total: <span id="total-price">0 DH</span>
                    </div>
                </div>
                
                <p id="avail-info" style="text-align:center;margin-top:15px;font-weight:600;"></p>
                
                <button type="submit" class="btn-reserver">OK Réserver maintenant</button>
            </form>
        </div>
    </div>
</section>

<section class="detail-section">
    <div class="detail-container">
        <h2 class="section-title">Lieu Localisation</h2>
        <div class="map-container">
            <?php if (!empty($hotel->map_link)): ?>
            <iframe src="<?= htmlspecialchars($hotel->map_link) ?>" width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy"></iframe>
            <?php else: ?>
            <div class="map-placeholder">
                <div class="map-icon">Lieu</div>
                <p><?= htmlspecialchars($hotel->address ?? $hotel->name) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="detail-section detail-section-alt">
    <div class="detail-container">
        <h2 class="section-title">Hotel Description</h2>
        <p style="font-size:1.1rem;line-height:1.9;color:#555;max-width:800px;">
            <?= nl2br(htmlspecialchars($hotel->description ?? 'Cet hôtel offre un hébergement de qualité avec tous les comforts nécessaires pour un séjour agréable.')) ?>
        </p>
    </div>
</section>