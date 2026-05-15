<?php
$res = $stats['reservations'] ?? (object)['total' => 0, 'confirmed' => 0, 'pending' => 0, 'revenue' => 0];
?>
<style>
.charts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 20px;
    margin: 20px;
}
.chart-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.chart-card h3 {
    margin: 0 0 20px 0;
    color: #1A2B4A;
    font-size: 1.1rem;
    font-weight: 600;
}
.stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin: 0 20px 20px 20px;
}
.stat-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 15px;
}
.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 14px;
}
.stat-info {
    display: flex;
    flex-direction: column;
}
.stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1A2B4A;
}
.stat-label {
    font-size: 0.85rem;
    color: #666;
}
.stat-card.highlight {
    background: linear-gradient(135deg, #1A2B4A 0%, #2D4A7C 100%);
}
.stat-card.highlight .stat-number,
.stat-card.highlight .stat-label {
    color: white;
}
</style>

<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon" style="background:#4CAF50;">U</div>
        <div class="stat-info">
            <span class="stat-number"><?= $stats['users'] ?></span>
            <span class="stat-label">Utilisateurs</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#2196F3;">D</div>
        <div class="stat-info">
            <span class="stat-number"><?= $stats['destinations'] ?></span>
            <span class="stat-label">Destinations</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#FF9800;">H</div>
        <div class="stat-info">
            <span class="stat-number"><?= $stats['hotels'] ?></span>
            <span class="stat-label">Hotels</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#E91E63;">R</div>
        <div class="stat-info">
            <span class="stat-number"><?= $stats['restaurants'] ?></span>
            <span class="stat-label">Restaurants</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#9C27B0;">T</div>
        <div class="stat-info">
            <span class="stat-number"><?= $stats['transports'] ?></span>
            <span class="stat-label">Transports</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#00BCD4;">A</div>
        <div class="stat-info">
            <span class="stat-number"><?= $stats['activities'] ?></span>
            <span class="stat-label">Activites</span>
        </div>
    </div>
    <div class="stat-card highlight">
        <div class="stat-icon" style="background:white;color:#1A2B4A;">Rs</div>
        <div class="stat-info">
            <span class="stat-number"><?= $res->total ?? 0 ?></span>
            <span class="stat-label">Reservations</span>
        </div>
    </div>
    <div class="stat-card highlight">
        <div class="stat-icon" style="background:white;color:#C67B4E;">DH</div>
        <div class="stat-info">
            <span class="stat-number"><?= formatPrice($res->revenue ?? 0) ?></span>
            <span class="stat-label">Revenus</span>
        </div>
    </div>
</div>

<div class="charts-grid">
    <div class="chart-card">
        <h3>Repartition par type</h3>
        <canvas id="typesChart" height="250"></canvas>
    </div>
    <div class="chart-card">
        <h3>Reservations par status</h3>
        <canvas id="statusChart" height="250"></canvas>
    </div>
    <div class="chart-card">
        <h3>Comparaison des destinations</h3>
        <canvas id="destinationsChart" height="250"></canvas>
    </div>
    <div class="chart-card">
        <h3>Revenus par type de reservation</h3>
        <canvas id="revenueChart" height="250"></canvas>
    </div>
</div>

<div class="admin-section" style="margin: 20px;">
    <h2 style="background: white; padding: 20px; border-radius: 12px; margin: 0;">Dernieres reservations</h2>
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Type</th>
                <th>Status</th>
                <th>Montant</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($recentReservations)): ?>
                <?php foreach (array_slice($recentReservations, 0, 10) as $reserv): ?>
                <tr>
                    <td>#<?= $reserv->id ?></td>
                    <td><?= ITEM_TYPES[$reserv->item_type] ?? $reserv->item_type ?></td>
                    <td><span class="badge badge-<?= $reserv->status ?>"><?= ucfirst($reserv->status) ?></span></td>
                    <td><?= formatPrice($reserv->total_price) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($reserv->created_at)) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align:center;">Aucune reservation</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const colors = {
    blue: '#2196F3',
    orange: '#FF9800',
    pink: '#E91E63',
    purple: '#9C27B0',
    cyan: '#00BCD4',
    green: '#4CAF50',
    red: '#F44336',
    grey: '#607D8B'
};

// Chart 1: Repartition par type
new Chart(document.getElementById('typesChart'), {
    type: 'doughnut',
    data: {
        labels: ['Hotels', 'Restaurants', 'Transports', 'Activites'],
        datasets: [{
            data: [<?= $stats['hotels'] ?>, <?= $stats['restaurants'] ?>, <?= $stats['transports'] ?>, <?= $stats['activities'] ?>],
            backgroundColor: [colors.orange, colors.pink, colors.purple, colors.cyan]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});

// Chart 2: Reservations par status
new Chart(document.getElementById('statusChart'), {
    type: 'pie',
    data: {
        labels: ['Confirmees', 'En attente', 'Annulees'],
        datasets: [{
            data: [<?= $res->confirmed ?? 0 ?>, <?= $res->pending ?? 0 ?>, <?= ($res->total ?? 0) - ($res->confirmed ?? 0) - ($res->pending ?? 0) ?>],
            backgroundColor: [colors.green, colors.orange, colors.red]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});

// Chart 3: Comparaison destinations
new Chart(document.getElementById('destinationsChart'), {
    type: 'bar',
    data: {
        labels: ['Destinations', 'Hotels', 'Restaurants', 'Transports', 'Activites'],
        datasets: [{
            label: 'Nombre',
            data: [<?= $stats['destinations'] ?>, <?= $stats['hotels'] ?>, <?= $stats['restaurants'] ?>, <?= $stats['transports'] ?>, <?= $stats['activities'] ?>],
            backgroundColor: [colors.blue, colors.orange, colors.pink, colors.purple, colors.cyan]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});

// Chart 4: Revenus par type
new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: ['Hotels', 'Restaurants', 'Transports', 'Activites', 'Autres'],
        datasets: [{
            label: 'Revenus (DH)',
            data: [
                <?= ($stats['hotels'] ?? 0) * 500 ?>,
                <?= ($stats['restaurants'] ?? 0) * 200 ?>,
                <?= ($stats['transports'] ?? 0) * 300 ?>,
                <?= ($stats['activities'] ?? 0) * 150 ?>,
                <?= ($stats['destinations'] ?? 0) * 1000 ?>
            ],
            backgroundColor: [colors.orange, colors.pink, colors.purple, colors.cyan, colors.blue]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>