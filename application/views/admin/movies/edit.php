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
                    <span class="eyebrow">Content management</span>
                    <h2 class="form-heading">Edit movie</h2>
                    <p class="section-subtitle">Update the movie details shown to customers.</p>
                </div>
            </div>

            <form method="post" action="<?php echo base_url('admin/movies/update/' . $movie['id']); ?>">
                <div class="form-grid">
                    <input type="text" name="title" value="<?php echo html_escape($movie['title']); ?>" required>
                    <input type="number" name="duration_minutes" value="<?php echo (int) $movie['duration_minutes']; ?>" required>
                </div>
                <div class="form-grid">
                    <input type="text" name="poster_url" value="<?php echo html_escape($movie['poster_url']); ?>">
                    <select name="status">
                        <option value="1" <?php echo ((int) $movie['status'] === 1) ? 'selected' : ''; ?>>Active</option>
                        <option value="0" <?php echo ((int) $movie['status'] === 0) ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <textarea name="description"><?php echo html_escape($movie['description']); ?></textarea>
                <div class="form-actions">
                    <button class="btn" type="submit">Update movie</button>
                    <a class="btn-secondary" href="<?php echo base_url('admin/movies'); ?>">Cancel</a>
                </div>
            </form>
        </div>
    </section>
</main>
</body>
</html>
