<?php
$pageTitle = $pageTitle ?? 'Gestion';
?>

<div class="admin-toolbar">
    <button type="button" class="btn btn-primary" onclick="document.getElementById('transport-modal').style.display='flex'">+ Ajouter un transport</button>
</div>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Type</th>
            <th>Destination</th>
            <th>Compagnie</th>
            <th>Prix</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($transports as $transport): ?>
        <tr>
            <td>#<?= $transport->id ?></td>
            <td>
                <?php if (!empty($transport->image)): ?>
                <img src="http://localhost/projetphp/assets/images/<?= $transport->image ?>" style="width:50px;height:50px;object-fit:cover;border-radius:4px;">
                <?php else: ?>
                <span style="color:#999;">-</span>
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars(ucfirst($transport->type)) ?></td>
            <td><?= htmlspecialchars($transport->destination_name ?? '') ?></td>
            <td><?= htmlspecialchars($transport->company ?? '') ?></td>
            <td><?= formatPrice($transport->price) ?></td>
            <td>
                <button class="btn-action" onclick="openTransEdit(<?= $transport->id ?>, '<?= $transport->transport_type ?? $transport->type ?>', <?= $transport->destination_id ?>, '<?= htmlspecialchars($transport->company ?? '') ?>', <?= $transport->price ?>, '<?= htmlspecialchars($transport->departure_city ?? '') ?>', '<?= htmlspecialchars($transport->arrival_city ?? '') ?>', '<?= htmlspecialchars($transport->image ?? '') ?>', '<?= htmlspecialchars($transport->itinerary ?? '') ?>')">Modifier</button>
                <a href="/projetphp/admin/delete?type=transport&id=<?= $transport->id ?>" class="btn-action btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Modal pour ajouter -->
<div id="transport-modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
    <div class="modal-content">
        <button class="modal-close" onclick="document.getElementById('transport-modal').style.display='none'">&times;</button>
        <h2>Nouveau Transport</h2>
        <form method="POST" action="/projetphp/admin/create" id="transport-form" enctype="multipart/form-data">
            <input type="hidden" name="type" value="transport">
            <div class="form-group">
                <label>Destination</label>
                <select name="destination_id" class="form-input" required>
                    <?php foreach ($destinations as $d): ?>
                    <option value="<?= $d->id ?>"><?= htmlspecialchars($d->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Type de transport</label>
                <select name="transport_type" class="form-input" required>
                    <option value="avion">Avion</option>
                    <option value="train">Train</option>
                    <option value="bus">Bus</option>
                    <option value="taxi">Taxi</option>
                    <option value="voiture">Location</option>
                </select>
            </div>
            <div class="form-group">
                <label>Compagnie</label>
                <input type="text" name="company" class="form-input">
            </div>
            <div class="form-group">
                <label>Prix</label>
                <input type="number" name="price" class="form-input" step="0.01" required>
            </div>
            <div class="form-group">
                <label>Ville de départ</label>
                <input type="text" name="departure_city" class="form-input">
            </div>
<div class="form-group">
                <label>Ville d'arrivee</label>
                <input type="text" name="arrival_city" class="form-input">
            </div>
            <div class="form-group">
                <label>URL Google Maps (Itineraire)</label>
                <input type="url" name="itinerary" class="form-input" placeholder="https://www.google.com/maps/dir/...">
            </div>
            <div class="form-group">
                <label>Image (optionnel)</label>
                <input type="file" name="image_file" class="form-input" accept="image/*">
            </div>
            <div class="form-group">
                <label>Disponibilité</label>
                <input type="number" name="availability" class="form-input" value="20">
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <button type="button" onclick="document.getElementById('transport-modal').style.display='none'" class="btn btn-outline">Annuler</button>
        </form>
    </div>
</div>

<!-- Modal pour modifier -->
<div id="transport-edit-modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
    <div class="modal-content">
        <button class="modal-close" onclick="document.getElementById('transport-edit-modal').style.display='none'">&times;</button>
        <h2>Modifier Transport</h2>
        <form method="POST" action="/projetphp/admin/update" enctype="multipart/form-data">
            <input type="hidden" name="type" value="transport">
            <input type="hidden" name="id" id="edit-trans-id">
            <div class="form-group">
                <label>Type de transport</label>
                <select name="transport_type" id="edit-trans-type" class="form-input" required>
                    <option value="avion">Avion</option>
                    <option value="train">Train</option>
                    <option value="bus">Bus</option>
                    <option value="taxi">Taxi</option>
                    <option value="voiture">Location</option>
                </select>
            </div>
            <div class="form-group">
                <label>Destination</label>
                <select name="destination_id" id="edit-trans-dest" class="form-input" required>
                    <?php foreach ($destinations as $d): ?>
                    <option value="<?= $d->id ?>"><?= htmlspecialchars($d->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Compagnie</label>
                <input type="text" name="company" id="edit-trans-company" class="form-input">
            </div>
            <div class="form-group">
                <label>Prix</label>
                <input type="number" name="price" id="edit-trans-price" class="form-input" step="0.01" required>
            </div>
            <div class="form-group">
                <label>Ville de départ</label>
                <input type="text" name="departure_city" id="edit-trans-dep" class="form-input">
            </div>
<div class="form-group">
                <label>Ville d'arrivee</label>
                <input type="text" name="arrival_city" id="edit-trans-arr" class="form-input">
            </div>
            <div class="form-group">
                <label>URL Google Maps (Itineraire)</label>
                <input type="url" name="itinerary" id="edit-trans-itinerary" class="form-input" placeholder="https://www.google.com/maps/dir/...">
            </div>
            <div class="form-group">
                <label>Image (laisser vide pour garder)</label>
                <input type="file" name="image_file" class="form-input" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <button type="button" onclick="document.getElementById('transport-edit-modal').style.display='none'" class="btn btn-outline">Annuler</button>
        </form>
    </div>
</div>

<script>
function openTransEdit(id, type, destId, company, price, dep, arr, image, itinerary) {
    document.getElementById('edit-trans-id').value = id;
    document.getElementById('edit-trans-type').value = type;
    document.getElementById('edit-trans-dest').value = destId;
    document.getElementById('edit-trans-company').value = company;
    document.getElementById('edit-trans-price').value = price;
    document.getElementById('edit-trans-dep').value = dep;
    document.getElementById('edit-trans-arr').value = arr;
    document.getElementById('edit-trans-itinerary').value = itinerary || '';
    document.getElementById('transport-edit-modal').style.display = 'flex';
}
</script>