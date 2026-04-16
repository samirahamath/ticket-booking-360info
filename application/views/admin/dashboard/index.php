<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?php echo base_url('admin/dashboard'); ?>">Movie Ticket Admin</a>
    <div class="admin-actions">
        <a class="admin-link-pill" href="<?php echo base_url('/'); ?>">View site</a>
        <a class="admin-link-pill" href="<?php echo base_url('admin/logout'); ?>">Logout</a>
    </div>
</header>

<main class="container admin-layout">
    <?php $this->load->view('admin/dashboard/nav'); ?>

    <section class="admin-main">
        <div class="dashboard-hero page-card">
            <div>
                <span class="eyebrow">Today at a glance</span>
                <h2>Booking operations dashboard</h2>
                <p>Monitor today's bookings, revenue, movie inventory, and active show timings from one place.</p>
            </div>
            <div class="hero-actions" style="margin:0; justify-content:flex-end;">
                <a class="btn-secondary" href="<?php echo base_url('admin/movies/create'); ?>">Add movie</a>
                <a class="btn" href="<?php echo base_url('admin/shows/create'); ?>">Add show</a>
            </div>
        </div>

        <div class="kpi-grid">
            <div class="kpi-card"><h4>Today bookings</h4><p><?php echo (int) $kpi['today_bookings']; ?></p></div>
            <div class="kpi-card"><h4>Today payments</h4><p>Rs. <?php echo number_format((float) $kpi['today_payments'], 2); ?></p></div>
            <div class="kpi-card"><h4>Total movies</h4><p><?php echo (int) $kpi['movies_count']; ?></p></div>
            <div class="kpi-card"><h4>Total shows</h4><p><?php echo (int) $kpi['shows_count']; ?></p></div>
        </div>
    </section>
</main>
</body>
</html>
