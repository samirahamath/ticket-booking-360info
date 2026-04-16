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
        <div class="page-card form-card">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Scheduling</span>
                    <h2 class="form-heading">Add show timing</h2>
                    <p class="section-subtitle">Assign a new timing and price for a selected movie.</p>
                </div>
            </div>

            <form method="post" action="<?php echo base_url('admin/shows/store'); ?>">
                <div class="form-grid">
                    <select name="movie_id" required>
                        <option value="">Select movie</option>
                        <?php foreach ($movies as $movie): ?>
                            <option value="<?php echo $movie['id']; ?>"><?php echo html_escape($movie['title']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="datetime-local" name="show_time" required>
                </div>
                <div class="form-grid">
                    <input type="number" name="price" step="0.01" placeholder="Ticket price" required>
                </div>
                <div class="form-actions">
                    <button class="btn" type="submit">Save show</button>
                    <a class="btn-secondary" href="<?php echo base_url('admin/shows'); ?>">Cancel</a>
                </div>
            </form>
        </div>
    </section>
</main>
</body>
</html>
