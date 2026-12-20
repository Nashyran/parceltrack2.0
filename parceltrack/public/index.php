
<?php

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/auth.php';

// Check current user.
$user = auth_current_user();

// Force password change for new accounts.
if ($user !== null) {
    $user = auth_require_login();
}

top('Welcome to ParcelTrack');
?>

<p>
    ParcelTrack is a secure parcel delivery management system.
    Manage parcels, monitor delivery progress and track shipments.
</p>

<div class="cards">

    <?php if ($user === null): ?>

        <section class="card">
            <h2>Seller Account</h2>
            <p>Register an account to manage your parcels.</p>

            <a class="button-link"
               href="<?= esc(app_url('login.php')) ?>">
                Login
            </a>

            <a href="<?= esc(app_url('register.php')) ?>">
                Create Seller Account
            </a>
        </section>

    <?php elseif ($user['role'] === 'seller'): ?>

        <section class="card">
            <h2>Seller Dashboard</h2>
            <p>Register and manage your parcels.</p>

            <a class="button-link"
               href="<?= esc(app_url('register_parcel.php')) ?>">
                Register Parcel
            </a>

            <a href="<?= esc(app_url('my_parcels.php')) ?>">
                My Parcels
            </a>
        </section>

    <?php elseif ($user['role'] === 'admin'): ?>

        <section class="card">
            <h2>Admin Dashboard</h2>
            <p>Manage riders and parcel deliveries.</p>

            <a class="button-link"
               href="<?= esc(app_url('admin/dashboard.php')) ?>">
                Open Admin Dashboard
            </a>

            <a href="<?= esc(app_url('admin/create_rider.php')) ?>">
                Create Rider Account
            </a>

            <a href="<?= esc(app_url('admin/assign_parcel.php')) ?>">
                Assign Parcel
            </a>

            <a href="<?= esc(app_url('admin/view_parcels.php')) ?>">
                View All Parcels
            </a>

            <a href="<?= esc(app_url('admin/view_proofs.php')) ?>">
                View Delivery Proofs
            </a>
        </section>

    <?php elseif ($user['role'] === 'rider'): ?>

        <section class="card">
            <h2>Rider Dashboard</h2>
            <p>View assigned parcels and update delivery status.</p>

            <a class="button-link"
               href="<?= esc(app_url('rider/my_deliveries.php')) ?>">
                My Deliveries
            </a>
        </section>

    <?php endif; ?>

    <section class="card">
        <h2>Public Tracking</h2>
        <p>Check parcel delivery progress using a tracking number.</p>

        <a class="button-link"
           href="<?= esc(app_url('track.php')) ?>">
            Track Parcel
        </a>
    </section>

</div>

<?php bottom(); ?>
