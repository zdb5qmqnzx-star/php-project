<?php
$pageTitle = $pageTitle ?? 'Gestion';
?>

<div class="admin-toolbar">
    <button type="button" class="btn btn-primary" onclick="document.getElementById('destination-modal').style.display='flex'">+ Ajouter une destination</button>
</div>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Nom</th>
            <th>Ville</th>
            <th>Pays</th>
            <th>Prix moyen</th>
            <th>Note</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($destinations as $dest): ?>
        <tr>
            <td>#<?= $dest->id ?></td>
            <td>
                <?php $imgFile = 'C:/xampp/htdocs/projetphp/assets/images/' . ($dest->image ?? 'default.jpg'); ?>
                <?php if (!empty($dest->image) && file_exists($imgFile)): ?>
                    <img src="http://localhost/projetphp/assets/images/<?= $dest->image ?>" class="table-img">
                <?php else: ?>
                    <div class="table-img" style="background:var(--cream);display:flex;align-items:center;justify-content:center;font-size:1.5rem;">Photo</div>
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($dest->name) ?></td>
            <td><?= htmlspecialchars($dest->city) ?></td>
            <td><?= htmlspecialchars($dest->country) ?></td>
            <td><?= formatPrice($dest->avg_price) ?></td>
            <td><?= $dest->rating ?> </td>
            <td>
                <button class="btn-action" onclick="openEditModal(<?= $dest->id ?>, '<?= htmlspecialchars($dest->name) ?>', '<?= htmlspecialchars($dest->city) ?>', '<?= htmlspecialchars($dest->country) ?>', '<?= htmlspecialchars($dest->description ?? '') ?>', '<?= $dest->avg_price ?>', '<?= $dest->rating ?>', '<?= htmlspecialchars($dest->map_link ?? '') ?>', '<?= $dest->latitude ?? '' ?>', '<?= $dest->longitude ?? '' ?>')">Modifier</button>
                <a href="<?= BASE_URL ?>/admin/delete?type=destination&id=<?= $dest->id ?>" class="btn-action btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Modal pour ajouter/modifier -->
<div id="destination-modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
    <div class="modal-content">
        <button class="modal-close" onclick="document.getElementById('destination-modal').style.display='none'">&times;</button>
        <h2>Nouvelle Destination</h2>
        <form method="POST" action="/projetphp/admin/create" enctype="multipart/form-data">
            <input type="hidden" name="type" value="destination">
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="name" class="form-input" required>
            </div>
            <div class="form-group">
                <label>Ville</label>
                <input type="text" name="city" class="form-input" required>
            </div>
            <div class="form-group">
                <label>Pays</label>
                <input type="text" name="country" class="form-input" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-input"></textarea>
            </div>
            <div class="form-group">
                <label>Prix moyen</label>
                <input type="number" name="avg_price" class="form-input" step="0.01">
            </div>
            <div class="form-group">
                <label>Note (1-5)</label>
                <input type="number" name="rating" class="form-input" min="1" max="5" step="0.1">
            </div>
            <div class="form-group">
                <label>Image</label>
                <input type="file" name="image_file" class="form-input" accept="image/*">
            </div>
            <div class="form-group">
                <label>Lien Google Maps</label>
                <input type="text" name="map_link" class="form-input" placeholder="https://goo.gl/maps/...">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                <div class="form-group">
                    <label>Latitude</label>
                    <input type="text" name="latitude" class="form-input" placeholder="ex: 31.6295">
                </div>
                <div class="form-group">
                    <label>Longitude</label>
                    <input type="text" name="longitude" class="form-input" placeholder="ex: -7.9811">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <button type="button" onclick="document.getElementById('destination-modal').style.display = 'none'" class="btn btn-outline">Annuler</button>
        </form>
    </div>
</div>

<!-- Modal pour modifier -->
<div id="destination-edit-modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
    <div class="modal-content">
        <button class="modal-close" onclick="document.getElementById('destination-edit-modal').style.display='none'">&times;</button>
        <h2>Modifier Destination</h2>
        <form method="POST" action="/projetphp/admin/update" enctype="multipart/form-data">
            <input type="hidden" name="type" value="destination">
            <input type="hidden" name="id" id="edit-dest-id">
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="name" id="edit-dest-name" class="form-input" required>
            </div>
            <div class="form-group">
                <label>Ville</label>
                <input type="text" name="city" id="edit-dest-city" class="form-input" required>
            </div>
            <div class="form-group">
                <label>Pays</label>
                <input type="text" name="country" id="edit-dest-country" class="form-input" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" id="edit-dest-description" class="form-input"></textarea>
            </div>
            <div class="form-group">
                <label>Prix moyen</label>
                <input type="number" name="avg_price" id="edit-dest-price" class="form-input" step="0.01">
            </div>
            <div class="form-group">
                <label>Note (1-5)</label>
                <input type="number" name="rating" id="edit-dest-rating" class="form-input" min="1" max="5" step="0.1">
            </div>
            <div class="form-group">
                <label>Image (laisser vide pour garder l'actuelle)</label>
                <input type="file" name="image_file" class="form-input" accept="image/*">
            </div>
            <div class="form-group">
                <label>Lien Google Maps</label>
                <input type="text" name="map_link" id="edit-dest-map" class="form-input" placeholder="https://goo.gl/maps/...">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                <div class="form-group">
                    <label>Latitude</label>
                    <input type="text" name="latitude" id="edit-dest-lat" class="form-input" placeholder="ex: 31.6295">
                </div>
                <div class="form-group">
                    <label>Longitude</label>
                    <input type="text" name="longitude" id="edit-dest-lng" class="form-input" placeholder="ex: -7.9811">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <button type="button" onclick="document.getElementById('destination-edit-modal').style.display='none'" class="btn btn-outline">Annuler</button>
        </form>
    </div>
</div>

<script>
function openEditModal(id, name, city, country, description, price, rating, mapLink, lat, lng) {
    document.getElementById('edit-dest-id').value = id;
    document.getElementById('edit-dest-name').value = name;
    document.getElementById('edit-dest-city').value = city;
    document.getElementById('edit-dest-country').value = country;
    document.getElementById('edit-dest-description').value = description;
    document.getElementById('edit-dest-price').value = price;
    document.getElementById('edit-dest-rating').value = rating;
    document.getElementById('edit-dest-map').value = mapLink || '';
    document.getElementById('edit-dest-lat').value = lat || '';
    document.getElementById('edit-dest-lng').value = lng || '';
    document.getElementById('destination-edit-modal').style.display = 'flex';
}
</script>