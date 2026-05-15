<?php
$pageTitle = $pageTitle ?? 'Gestion';
?>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Inscription</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
        <tr>
            <td>#<?= $user->id ?></td>
            <td><?= htmlspecialchars($user->name) ?></td>
            <td><?= htmlspecialchars($user->email) ?></td>
            <td><?= htmlspecialchars($user->phone ?? '-') ?></td>
            <td><?= date('d/m/Y', strtotime($user->created_at)) ?></td>
            <td>
                <a href="<?= BASE_URL ?>/admin/delete?type=user&id=<?= $user->id ?>" class="btn-action btn-danger" onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>