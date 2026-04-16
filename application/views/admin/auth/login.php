<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
</head>
<body>
<div class="auth-shell">
    <div class="admin-auth">
        <section class="auth-visual">
            <div>
                <span class="eyebrow" style="background: rgba(255,255,255,0.12); color: #fff;">Admin access</span>
                <h1>Movie operations made simple.</h1>
                <p>Manage movies, timings, bookings, and daily KPIs from a focused control panel built for interview presentation.</p>
            </div>
            <div class="auth-badges">
                <span class="auth-badge">Bookings</span>
                <span class="auth-badge">Timings</span>
                <span class="auth-badge">Revenue</span>
                <span class="auth-badge">KPI</span>
            </div>
        </section>

        <section class="auth-form">
            <h2 class="form-heading">Sign in</h2>
            <p class="section-subtitle">Use the admin credentials to open the dashboard.</p>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert error"><?php echo $this->session->flashdata('error'); ?></div>
            <?php endif; ?>
            <form method="post" action="<?php echo base_url('admin/login'); ?>">
                <div class="form-grid" style="grid-template-columns: 1fr;">
                    <input type="email" name="email" placeholder="Admin email" required>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <div class="form-actions">
                    <button class="btn" type="submit">Login</button>
                    <a class="btn-secondary" href="<?php echo base_url('/'); ?>">Back to site</a>
                </div>
            </form>
        </section>
    </div>
</div>
</body>
</html>
