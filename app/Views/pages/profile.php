<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<h3>Profil Pengguna</h3>

<ul>
    <li><b>Username:</b> <?= session()->get('username'); ?></li>
    <li><b>Role:</b> admin</li>
    <li><b>Email:</b> user@gmail.com</li>
    <li><b>Waktu Login:</b> <?= session()->get('login_time'); ?></li>
    <li><b>Status:</b> Sudah Login</li>
</ul>

<?= $this->endSection(); ?>