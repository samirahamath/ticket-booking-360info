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
                    <span class="eyebrow">System configuration</span>
                    <h2 class="form-heading">API and mail settings</h2>
                    <p class="section-subtitle">Update Stripe and SMTP values from the admin panel without editing code.</p>
                </div>
            </div>

            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert success"><?php echo $this->session->flashdata('success'); ?></div>
            <?php endif; ?>

            <form method="post" action="<?php echo base_url('admin/settings/update'); ?>">
                <div class="section-card" style="padding: 18px; box-shadow: none; background: rgba(255,255,255,0.7); margin-bottom: 18px;">
                    <h3 class="form-heading" style="font-size: 20px;">Stripe</h3>
                    <div class="form-grid">
                        <input type="text" name="stripe_secret_key" placeholder="Stripe Secret Key" value="<?php echo html_escape(app_setting('stripe_secret_key', STRIPE_SECRET_KEY)); ?>">
                        <input type="text" name="stripe_publishable_key" placeholder="Stripe Publishable Key" value="<?php echo html_escape(app_setting('stripe_publishable_key', STRIPE_PUBLISHABLE_KEY)); ?>">
                    </div>
                    <div class="form-grid">
                        <input type="text" name="stripe_webhook_secret" placeholder="Stripe Webhook Secret" value="<?php echo html_escape(app_setting('stripe_webhook_secret', STRIPE_WEBHOOK_SECRET)); ?>">
                    </div>
                </div>

                <div class="section-card" style="padding: 18px; box-shadow: none; background: rgba(255,255,255,0.7);">
                    <h3 class="form-heading" style="font-size: 20px;">Mail</h3>
                    <div class="form-grid">
                        <input type="email" name="mail_from_address" placeholder="From address" value="<?php echo html_escape(app_setting('mail_from_address', MAIL_FROM_ADDRESS)); ?>">
                        <input type="text" name="mail_from_name" placeholder="From name" value="<?php echo html_escape(app_setting('mail_from_name', MAIL_FROM_NAME)); ?>">
                    </div>
                    <div class="form-grid">
                        <input type="text" name="mail_host" placeholder="SMTP host" value="<?php echo html_escape(app_setting('mail_host', MAIL_HOST)); ?>">
                        <input type="number" name="mail_port" placeholder="SMTP port" value="<?php echo html_escape(app_setting('mail_port', MAIL_PORT)); ?>">
                    </div>
                    <div class="form-grid">
                        <input type="text" name="mail_username" placeholder="SMTP username" value="<?php echo html_escape(app_setting('mail_username', MAIL_USERNAME)); ?>">
                        <input type="password" name="mail_password" placeholder="SMTP password" value="<?php echo html_escape(app_setting('mail_password', MAIL_PASSWORD)); ?>">
                    </div>
                    <div class="form-grid">
                        <select name="mail_encryption">
                            <?php $mailEncryption = app_setting('mail_encryption', MAIL_ENCRYPTION); ?>
                            <option value="tls" <?php echo $mailEncryption === 'tls' ? 'selected' : ''; ?>>tls</option>
                            <option value="ssl" <?php echo $mailEncryption === 'ssl' ? 'selected' : ''; ?>>ssl</option>
                            <option value="" <?php echo $mailEncryption === '' ? 'selected' : ''; ?>>none</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions" style="margin-top: 18px;">
                    <button class="btn" type="submit">Save settings</button>
                    <a class="btn-secondary" href="<?php echo base_url('admin/dashboard'); ?>">Back to dashboard</a>
                </div>
            </form>
        </div>
    </section>
</main>
</body>
</html>
