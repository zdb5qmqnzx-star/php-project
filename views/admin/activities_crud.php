<?php
$pageTitle = $pageTitle ?? 'Gestion';
?>

<div class="admin-toolbar">
    <button type="button" class="btn btn-primary" onclick="document.getElementById('activity-modal').style.display='flex'">+ Ajouter une activité</button>
</div>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Nom</th>
            <th>Destination</th>
            <th>Catégorie</th>
            <th>Prix</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($activities as $activity): ?>
        <tr>
            <td>#<?= $activity->id ?></td>
            <td>
                <?php if (!empty($activity->image)): ?>
                    <img src="http://localhost/projetphp/assets/images/<?= $activity->image ?>" class="table-img" onerror="this.style.display='none'">
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($activity->name) ?></td>
            <td><?= htmlspecialchars($activity->destination_name ?? '') ?></td>
            <td><?= htmlspecialchars($activity->category) ?></td>
            <td><?= formatPrice($activity->price) ?></td>
            <td>
                <button class="btn-action" onclick="openActEdit(<?= $activity->id ?>, '<?= htmlspecialchars($activity->name) ?>', '<?= $activity->destination_id ?>', '<?= htmlspecialchars($activity->category) ?>', '<?= $activity->price ?>', '<?= htmlspecialchars($activity->duration ?? '') ?>', '<?= htmlspecialchars($activity->location ?? '') ?>', '<?= htmlspecialchars($activity->description ?? '') ?>')">Modifier</button>
                <a href="/projetphp/admin/delete?type=activity&id=<?= $activity->id ?>" class="btn-action btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Modal pour ajouter -->
<div id="activity-modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
    <div class="modal-content">
        <button class="modal-close" onclick="document.getElementById('activity-modal').style.display='none'">&times;</button>
        <h2>Nouvelle Activité</h2>
        <form method="POST" action="/projetphp/admin/create" enctype="multipart/form-data">
            <input type="hidden" name="type" value="activity">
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
                <label>Catégorie</label>
                <input type="text" name="category" class="form-input">
            </div>
            <div class="form-group">
                <label>Prix</label>
                <input type="number" name="price" class="form-input" step="0.01">
            </div>
            <div class="form-group">
                <label>Durée</label>
                <input type="text" name="duration" class="form-input" placeholder="2h">
            </div>
            <div class="form-group">
                <label>Localisation</label>
                <input type="text" name="location" class="form-input">
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-input"></textarea>
            </div>
            <div class="form-group">
                <label>Image</label>
                <input type="file" name="image_file" class="form-input" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <button type="button" onclick="document.getElementById('activity-modal').style.display='none'" class="btn btn-outline">Annuler</button>
        </form>
    </div>
</div>

<!-- Modal pour modifier -->
<div id="activity-edit-modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
    <div class="modal-content">
        <button class="modal-close" onclick="document.getElementById('activity-edit-modal').style.display='none'">&times;</button>
        <h2>Modifier Activité</h2>
        <form method="POST" action="/projetphp/admin/update" enctype="multipart/form-data">
            <input type="hidden" name="type" value="activity">
            <input type="hidden" name="id" id="edit-act-id">
            <div class="form-group">
                <label>Destination</label>
                <select name="destination_id" id="edit-act-dest" class="form-input" required>
                    <?php foreach ($destinations as $d): ?>
                    <option value="<?= $d->id ?>"><?= htmlspecialchars($d->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="name" id="edit-act-name" class="form-input" required>
            </div>
            <div class="form-group">
                <label>Catégorie</label>
                <input type="text" name="category" id="edit-act-cat" class="form-input">
            </div>
            <div class="form-group">
                <label>Prix</label>
                <input type="number" name="price" id="edit-act-price" class="form-input" step="0.01">
            </div>
            <div class="form-group">
                <label>Durée</label>
                <input type="text" name="duration" id="edit-act-duration" class="form-input">
            </div>
            <div class="form-group">
                <label>Localisation</label>
                <input type="text" name="location" id="edit-act-location" class="form-input">
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" id="edit-act-desc" class="form-input"></textarea>
            </div>
            <div class="form-group">
                <label>Image (laisser vide pour garder)</label>
                <input type="file" name="image_file" class="form-input" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <button type="button" onclick="document.getElementById('activity-edit-modal').style.display='none'" class="btn btn-outline">Annuler</button>
        </form>
    </div>
</div>

<script>
function openActEdit(id, name, destId, category, price, duration, location, description) {
    document.getElementById('edit-act-id').value = id;
    document.getElementById('edit-act-name').value = name;
    document.getElementById('edit-act-dest').value = destId;
    document.getElementById('edit-act-cat').value = category;
    document.getElementById('edit-act-price').value = price;
    document.getElementById('edit-act-duration').value = duration;
    document.getElementById('edit-act-location').value = location;
    document.getElementById('edit-act-desc').value = description;
    document.getElementById('activity-edit-modal').style.display = 'flex';
}
</script>