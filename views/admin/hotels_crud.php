<?php
$pageTitle = $pageTitle ?? 'Gestion';
?>

<style>
.room-types-section { margin-top: 30px; padding: 20px; background: #FAF7F2; border-radius: 12px; }
.room-types-section h3 { color: #1A2B4A; margin-bottom: 15px; }
.room-type-grid { display: flex; gap: 15px; flex-wrap: wrap; margin-top: 15px; }
.room-type-card { flex: 1; min-width: 200px; padding: 15px; background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
.room-type-card strong { color: #C67B4E; display: block; margin-bottom: 5px; }
.room-type-card small { color: #666; display: block; }
</style>

<div class="admin-toolbar">
    <button type="button" class="btn btn-primary" onclick="document.getElementById('hotel-modal').style.display='flex'">+ Ajouter un hôtel</button>
</div>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Nom</th>
            <th>Destination</th>
            <th>Prix/nuit</th>
            <th>Étoiles</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($hotels as $hotel): ?>
        <tr>
            <td>#<?= $hotel->id ?></td>
            <td>
                <?php if (!empty($hotel->image)): ?>
                    <img src="http://localhost/projetphp/assets/images/<?= $hotel->image ?>" class="table-img" onerror="this.style.display='none'">
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($hotel->name) ?></td>
            <td><?= htmlspecialchars($hotel->destination_name ?? '') ?></td>
            <td><?= formatPrice($hotel->price_per_night) ?></td>
            <td><?= str_repeat('', $hotel->stars) ?></td>
            <td>
                <button class="btn-action" onclick="openHotelEdit(<?= $hotel->id ?>, '<?= str_replace(["'", "\\"], ["\\'", "\\\\"], $hotel->name) ?>', <?= $hotel->destination_id ?>, '<?= str_replace(["'", "\\"], ["\\'", "\\\\"], $hotel->address ?? '') ?>', <?= $hotel->price_per_night ?>, <?= $hotel->stars ?>, '<?= str_replace(["'", "\\"], ["\\'", "\\\\"], $hotel->description ?? '') ?>', '<?= str_replace(["'", "\\"], ["\\'", "\\\\"], $hotel->map_link ?? '') ?>', <?= $hotel->availability ?? 10 ?>)">️ Modifier</button>
                <button class="btn-action" style="background:#4CAF50;color:white;" onclick="document.getElementById('roomtypes-modal-<?= $hotel->id ?>').style.display='flex'">Lit Types</button>
                <a href="/projetphp/admin/delete?type=hotel&id=<?= $hotel->id ?>" class="btn-action btn-danger" onclick="return confirm('Supprimer ?')">️ Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Modals for Room Types (placed outside the table) -->
<?php foreach ($hotels as $hotel): ?>
<div id="roomtypes-modal-<?= $hotel->id ?>" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
    <div class="modal-content" style="max-width:500px;max-height:80vh;overflow-y:auto;">
        <button class="modal-close" onclick="document.getElementById('roomtypes-modal-<?= $hotel->id ?>').style.display='none'">&times;</button>
        <h2 style="color:#1A2B4A;margin-bottom:20px;">Lit Types de Chambres</h2>
        <p style="color:#666;margin-bottom:15px;"><strong><?= htmlspecialchars($hotel->name) ?></strong></p>
        
        <!-- Add new room type -->
        <form method="POST" action="/projetphp/admin/roomtype/create" style="background:#E8F5E9;padding:15px;border-radius:8px;margin-bottom:20px;">
            <input type="hidden" name="hotel_id" value="<?= $hotel->id ?>">
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
                <select name="room_type" class="form-input" required>
                    <option value="">Type</option>
                    <option value="simple">Lit Simple</option>
                    <option value="double">LitLit Double</option>
                    <option value="suite">Suite Suite</option>
                </select>
                <input type="number" name="price_per_night" class="form-input" placeholder="Prix" step="0.01" required>
                <input type="number" name="availability" class="form-input" placeholder="Dispo" value="10" required>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top:10px;width:100%;"> Ajouter</button>
        </form>
        
        <!-- Existing room types -->
        <?php 
        $roomTypesModel = new HotelRoomType();
        $hotelRoomTypes = $roomTypesModel->getByHotelId($hotel->id);
        ?>
        <?php if (!empty($hotelRoomTypes)): ?>
        <table class="admin-table" style="font-size:0.85rem;">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Prix</th>
                    <th>Dispo</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hotelRoomTypes as $rt): ?>
                <tr>
                    <td><strong><?= ucfirst($rt->room_type) ?></strong></td>
                    <td><?= formatPrice($rt->price_per_night) ?></td>
                    <td><?= $rt->availability ?></td>
                    <td>
                        <a href="/projetphp/admin/roomtype/delete?id=<?= $rt->id ?>" class="btn-action btn-danger" onclick="return confirm('Supprimer ce type ?')"></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p style="color:#999;text-align:center;padding:15px;">Aucun type défini</p>
        <?php endif; ?>
        
        <button type="button" onclick="document.getElementById('roomtypes-modal-<?= $hotel->id ?>').style.display='none'" class="btn btn-outline" style="margin-top:15px;width:100%;">Fermer</button>
    </div>
</div>
<?php endforeach; ?>

<!-- Modal pour ajouter -->
<div id="hotel-modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
    <div class="modal-content">
        <button class="modal-close" onclick="document.getElementById('hotel-modal').style.display='none'">&times;</button>
        <h2>Nouvel Hôtel</h2>
        <form method="POST" action="/projetphp/admin/create" enctype="multipart/form-data">
            <input type="hidden" name="type" value="hotel">
            <div class="form-group">
                <label>Destination</label>
                <select name="destination_id" class="form-input" required>
                    <?php foreach ($destinations as $d): ?>
                    <option value="<?= $d->id ?>"><?= htmlspecialchars($d->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="name" class="form-input" required>
            </div>
            <div class="form-group">
                <label>Adresse</label>
                <input type="text" name="address" class="form-input">
            </div>
            <div class="form-group">
                <label>Prix/nuit</label>
                <input type="number" name="price_per_night" class="form-input" step="0.01" required>
            </div>
            <div class="form-group">
                <label>Étoiles (1-5)</label>
                <input type="number" name="stars" class="form-input" min="1" max="5" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-input"></textarea>
            </div>
<div class="form-group">
                <label>Image</label>
                <input type="file" name="image_file" class="form-input" accept="image/*">
            </div>
            <div class="form-group">
                <label>Lien Google Maps</label>
                <input type="text" name="map_link" class="form-input" placeholder="https://goo.gl/maps/...">
            </div>
            <div class="form-group">
                <label>Disponibilité</label>
                <input type="number" name="availability" class="form-input" value="10">
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <button type="button" onclick="document.getElementById('hotel-modal').style.display='none'" class="btn btn-outline">Annuler</button>
        </form>
    </div>
</div>

<!-- Modal pour modifier -->
<div id="hotel-edit-modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
    <div class="modal-content">
        <button class="modal-close" onclick="document.getElementById('hotel-edit-modal').style.display='none'">&times;</button>
        <h2>Modifier Hôtel</h2>
        <form method="POST" action="/projetphp/admin/update" enctype="multipart/form-data">
            <input type="hidden" name="type" value="hotel">
            <input type="hidden" name="id" id="edit-hotel-id">
            <div class="form-group">
                <label>Destination</label>
                <select name="destination_id" id="edit-hotel-dest" class="form-input" required>
                    <?php foreach ($destinations as $d): ?>
                    <option value="<?= $d->id ?>"><?= htmlspecialchars($d->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="name" id="edit-hotel-name" class="form-input" required>
            </div>
            <div class="form-group">
                <label>Adresse</label>
                <input type="text" name="address" id="edit-hotel-address" class="form-input">
            </div>
            <div class="form-group">
                <label>Prix/nuit</label>
                <input type="number" name="price_per_night" id="edit-hotel-price" class="form-input" step="0.01" required>
            </div>
            <div class="form-group">
                <label>Étoiles (1-5)</label>
                <input type="number" name="stars" id="edit-hotel-stars" class="form-input" min="1" max="5" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" id="edit-hotel-desc" class="form-input"></textarea>
            </div>
            <div class="form-group">
                <label>Image (laisser vide pour garder)</label>
                <input type="file" name="image_file" class="form-input" accept="image/*">
            </div>
            <div class="form-group">
                <label>Lien Google Maps</label>
                <input type="text" name="map_link" id="edit-hotel-map" class="form-input" placeholder="https://goo.gl/maps/...">
            </div>
            <div class="form-group">
                <label>Disponibilité</label>
                <input type="number" name="availability" id="edit-hotel-availability" class="form-input" value="10">
            </div>
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <button type="button" onclick="document.getElementById('hotel-edit-modal').style.display='none'" class="btn btn-outline">Annuler</button>
        </form>
    </div>
</div>

<script>
function openHotelEdit(id, name, destId, address, price, stars, desc, mapLink, availability) {
    console.log('Opening edit modal for hotel:', id, name);
    document.getElementById('edit-hotel-id').value = id;
    document.getElementById('edit-hotel-name').value = name;
    document.getElementById('edit-hotel-dest').value = destId;
    document.getElementById('edit-hotel-address').value = address;
    document.getElementById('edit-hotel-price').value = price;
    document.getElementById('edit-hotel-stars').value = stars;
    document.getElementById('edit-hotel-desc').value = desc;
    document.getElementById('edit-hotel-map').value = mapLink || '';
    document.getElementById('edit-hotel-availability').value = availability || 10;
    document.getElementById('hotel-edit-modal').style.display = 'flex';
}
</script>