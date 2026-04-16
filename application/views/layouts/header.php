<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo isset($title) ? $title : 'Movie Ticket'; ?></title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
    <script src="https://js.stripe.com/v3/"></script>
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?php echo base_url('/'); ?>">Cinema Seat</a>
    <a class="admin-link" href="<?php echo base_url('admin/login'); ?>">Admin</a>
</header>
<main class="container">
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert error"><?php echo $this->session->flashdata('error'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert success"><?php echo $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
