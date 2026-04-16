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
                <span class="eyebrow">Content management</span>
                <h2>Movies</h2>
                <p>Manage the catalogue that appears on the public landing page.</p>
            </div>
            <a class="btn" href="<?php echo base_url('admin/movies/create'); ?>">Add movie</a>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Title</th><th>Duration</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($movies as $movie): ?>
                        <tr>
                            <td><strong><?php echo html_escape($movie['title']); ?></strong></td>
                            <td><?php echo (int) $movie['duration_minutes']; ?> mins</td>
                            <td><?php echo ((int) $movie['status'] === 1) ? 'Active' : 'Inactive'; ?></td>
                            <td>
                                <a href="<?php echo base_url('admin/movies/edit/' . $movie['id']); ?>">Edit</a> |
                                <a href="<?php echo base_url('admin/movies/delete/' . $movie['id']); ?>" onclick="return confirm('Delete this movie?')">Delete</a>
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
