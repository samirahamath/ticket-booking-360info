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
                <span class="eyebrow">Operations</span>
                <h2>Bookings</h2>
                <p>Track customer bookings, payment status, and allocated seats.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Movie</th>
                        <th>Show</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><strong><?php echo html_escape($b['booking_code']); ?></strong></td>
                            <td><?php echo html_escape($b['movie_title']); ?></td>
                            <td><?php echo date('d M Y h:i A', strtotime($b['show_time'])); ?></td>
                            <td><?php echo html_escape($b['customer_name']); ?><br><span class="muted"><?php echo html_escape($b['customer_email']); ?></span></td>
                            <td>Rs. <?php echo number_format((float) $b['total_amount'], 2); ?></td>
                            <td><?php echo strtoupper(html_escape($b['status'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
