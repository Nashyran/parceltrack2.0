
<?php

require_once __DIR__ . '/../../src/bootstrap.php';
require_once __DIR__ . '/../../src/auth.php';

$admin = auth_require_role('admin');

$counts = [
    'Registered' => 0,
    'Assigned' => 0,
    'Out for Delivery' => 0,
    'Delivered' => 0,
    'Failed' => 0
];

// Get parcel statistics
$stmt = db()->query(
    'SELECT status, total FROM v_dashboard_counts'
);

foreach ($stmt->fetchAll() as $row) {
    $counts[$row['status']] = (int)$row['total'];
}

$totalParcels = array_sum($counts);

top('Admin Dashboard');
?>

<div class="admin-dashboard">

    <!-- Dashboard Heading -->
    <div class="dashboard-heading">
        <div>
            <span class="dashboard-label">ADMINISTRATION</span>
            <h2>Dashboard Overview</h2>
            <p>Monitor and manage your parcel delivery operations.</p>
        </div>

        <div class="dashboard-date">
            <span>Administrator</span>
            <strong><?= esc($admin['full_name']) ?></strong>
        </div>
    </div>

    <!-- Total Parcels -->
    <div class="total-parcel-card">
        <div>
            <span class="stat-label">TOTAL PARCELS</span>
            <h2><?= $totalParcels ?></h2>
            <p>All parcels registered in the system</p>
        </div>

        <div class="stat-icon">📦</div>
    </div>

    <!-- Parcel Statistics -->
    <div class="dashboard-section-heading">
        <div>
            <h3>Parcel Overview</h3>
            <p>Current delivery status summary</p>
        </div>
    </div>

    <div class="parcel-stat-grid">

        <?php foreach ($counts as $status => $total): ?>

            <?php
                $statusClass = match ($status) {
                    'Registered' => 'registered',
                    'Assigned' => 'assigned',
                    'Out for Delivery' => 'outgoing',
                    'Delivered' => 'delivered',
                    'Failed' => 'failed',
                    default => 'registered'
                };

                $statusIcons = [
                    'Registered' => '📋',
                    'Assigned' => '👤',
                    'Out for Delivery' => '🚚',
                    'Delivered' => '✅',
                    'Failed' => '⚠️'
                ];
            ?>

            <div class="parcel-stat-card <?= $statusClass ?>">

                <div class="parcel-stat-top">
                    <span><?= esc($status) ?></span>
                    <span class="parcel-stat-icon">
                        <?= $statusIcons[$status] ?? '📦' ?>
                    </span>
                </div>

                <h2><?= $total ?></h2>

                <span class="parcel-stat-caption">
                    Parcels
                </span>

            </div>

        <?php endforeach; ?>

    </div>

    <!-- Admin Management -->
    <div class="dashboard-section-heading management-heading">
        <div>
            <h3>Admin Management</h3>
            <p>Quick access to administrative functions</p>
        </div>
    </div>

    <div class="admin-management-grid">

        <a href="<?= esc(app_url('admin/create_rider.php')) ?>"
           class="management-card">

            <div class="management-icon blue">👤</div>

            <div>
                <h4>Create Rider Account</h4>
                <p>Register a new delivery rider.</p>
            </div>

            <span class="management-arrow">→</span>
        </a>

        <a href="<?= esc(app_url('admin/assign_parcel.php')) ?>"
           class="management-card">

            <div class="management-icon teal">🚚</div>

            <div>
                <h4>Assign Parcel</h4>
                <p>Assign parcels to available riders.</p>
            </div>

            <span class="management-arrow">→</span>
        </a>

        <a href="<?= esc(app_url('admin/view_parcels.php')) ?>"
           class="management-card">

            <div class="management-icon purple">📦</div>

            <div>
                <h4>View All Parcels</h4>
                <p>Manage and monitor parcel records.</p>
            </div>

            <span class="management-arrow">→</span>
        </a>

        <a href="<?= esc(app_url('admin/view_proofs.php')) ?>"
           class="management-card">

            <div class="management-icon orange">📸</div>

            <div>
                <h4>Delivery Proofs</h4>
                <p>Review submitted delivery evidence.</p>
            </div>

            <span class="management-arrow">→</span>
        </a>

    </div>

</div>

<?php bottom(); ?>
