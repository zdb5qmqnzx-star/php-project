<?php
$pageTitle = $pageTitle ?? 'Gestion';
?>

<div class="admin-toolbar">
    <button type="button" class="btn btn-primary" onclick="document.getElementById('restaurant-modal').style.display='flex'">+ Ajouter un restaurant</button>
</div>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Nom</th>
            <th>Destination</th>
            <th>Spécialité</th>
            <th>Prix moyen</th>
            <th>Note</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($restaurants as $resto): ?>
        <tr>
            <td>#<?= $resto->id ?></td>
            <td>
                <?php if (!empty($resto->image)): ?>
                    <img src="http://localhost/projetphp/assets/images/<?= $resto->image ?>" class="table-img" onerror="this.style.display='none'">
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($resto->name) ?></td>
            <td><?= htmlspecialchars($resto->destination_name ?? '') ?></td>
            <td><?= htmlspecialchars($resto->specialty) ?></td>
            <td><?= formatPrice($resto->avg_price) ?></td>
            <td><?= $resto->rating ?> </td>
            <td>
                <button class="btn-action" onclick="openRestoEdit(<?= $resto->id ?>, '<?= htmlspecialchars($resto->name) ?>', '<?= $resto->destination_id ?>', '<?= htmlspecialchars($resto->specialty) ?>', '<?= $resto->avg_price ?>', '<?= htmlspecialchars($resto->location ?? '') ?>', '<?= htmlspecialchars($resto->hours ?? '') ?>', '<?= htmlspecialchars($resto->map_link ?? '') ?>')">Modifier</button>
                <a href="/projetphp/admin/delete?type=restaurant&id=<?= $resto->id ?>" class="btn-action btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Modal pour ajouter -->
<div id="restaurant-modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
    <div class="modal-content">
        <button class="modal-close" onclick="document.getElementById('restaurant-modal').style.display='none'">&times;</button>
        <h2>Nouveau Restaurant</h2>
        <form method="POST" action="/projetphp/admin/create" enctype="multipart/form-data">
            <input type="hidden" name="type" value="restaurant">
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
                <label>Spécialité</label>
                <input type="text" name="specialty" class="form-input">
            </div>
            <div class="form-group">
                <label>Prix moyen</label>
                <input type="number" name="avg_price" class="form-input" step="0.01">
            </div>
            <div class="form-group">
                <label>Localisation</label>
                <input type="text" name="location" class="form-input">
            </div>
            <div class="form-group">
                <label>Horaires</label>
                <input type="text" name="hours" class="form-input" placeholder="12h-23h">
            </div>
            <div class="form-group">
                <label>Image</label>
                <input type="file" name="image_file" class="form-input" accept="image/*">
            </div>
            <div class="form-group">
                <label>Lien Google Maps</label>
                <input type="text" name="map_link" class="form-input" placeholder="https://goo.gl/maps/...">
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <button type="button" onclick="document.getElementById('restaurant-modal').style.display='none'" class="btn btn-outline">Annuler</button>
        </form>
    </div>
</div>

<!-- Modal pour modifier -->
<div id="restaurant-edit-modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
    <div class="modal-content">
        <button class="modal-close" onclick="document.getElementById('restaurant-edit-modal').style.display='none'">&times;</button>
        <h2>Modifier Restaurant</h2>
        <form method="POST" action="/projetphp/admin/update" enctype="multipart/form-data">
            <input type="hidden" name="type" value="restaurant">
            <input type="hidden" name="id" id="edit-resto-id">
            <div class="form-group">
                <label>Destination</label>
                <select name="destination_id" id="edit-resto-dest" class="form-input" required>
                    <?php foreach ($destinations as $d): ?>
                    <option value="<?= $d->id ?>"><?= htmlspecialchars($d->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="name" id="edit-resto-name" class="form-input" required>
            </div>
            <div class="form-group">
                <label>Spécialité</label>
                <input type="text" name="specialty" id="edit-resto-specialty" class="form-input">
            </div>
            <div class="form-group">
                <label>Prix moyen</label>
                <input type="number" name="avg_price" id="edit-resto-price" class="form-input" step="0.01">
            </div>
            <div class="form-group">
                <label>Localisation</label>
                <input type="text" name="location" id="edit-resto-location" class="form-input">
            </div>
            <div class="form-group">
                <label>Horaires</label>
                <input type="text" name="hours" id="edit-resto-hours" class="form-input">
            </div>
            <div class="form-group">
                <label>Image (laisser vide pour garder)</label>
                <input type="file" name="image_file" class="form-input" accept="image/*">
            </div>
            <div class="form-group">
                <label>Lien Google Maps</label>
                <input type="text" name="map_link" id="edit-resto-map" class="form-input" placeholder="https://goo.gl/maps/...">
            </div>
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <button type="button" onclick="document.getElementById('restaurant-edit-modal').style.display='none'" class="btn btn-outline">Annuler</button>
        </form>
    </div>
</div>

<script>
function openRestoEdit(id, name, destId, specialty, price, location, hours, mapLink) {
    document.getElementById('edit-resto-id').value = id;
    document.getElementById('edit-resto-name').value = name;
    document.getElementById('edit-resto-dest').value = destId;
    document.getElementById('edit-resto-specialty').value = specialty;
    document.getElementById('edit-resto-price').value = price;
    document.getElementById('edit-resto-location').value = location;
    document.getElementById('edit-resto-hours').value = hours;
    document.getElementById('edit-resto-map').value = mapLink || '';
    document.getElementById('restaurant-edit-modal').style.display = 'flex';
}
</script>