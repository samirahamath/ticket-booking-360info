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
                <span class="eyebrow">Scheduling</span>
                <h2>Show timings</h2>
                <p>Assign show times and pricing for each movie slot.</p>
            </div>
            <a class="btn" href="<?php echo base_url('admin/shows/create'); ?>">Add show</a>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Movie</th><th>Show time</th><th>Price</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($shows as $show): ?>
                        <tr>
                            <td><strong><?php echo html_escape($show['movie_title']); ?></strong></td>
                            <td><?php echo date('d M Y h:i A', strtotime($show['show_time'])); ?></td>
                            <td>Rs. <?php echo number_format((float) $show['price'], 2); ?></td>
                            <td>
                                <a href="<?php echo base_url('admin/shows/delete/' . $show['id']); ?>" onclick="return confirm('Delete this show timing?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
