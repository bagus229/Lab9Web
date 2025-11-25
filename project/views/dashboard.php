<link rel="stylesheet" href="assets/css/style.css">
<div class="card">
<h2>Selamat Datang di Website Barang Management</h2>

<?php if ($is_logged_in): ?>

<?php else: ?>
    <p>Silakan <a href="index.php?page=auth/login">Login</a> untuk memulai sesi.</p>
<?php endif; ?>
</div>

