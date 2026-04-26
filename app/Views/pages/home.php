<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<h2>Login</h2>

<form action="/login" method="post">
    <input type="text" name="username" placeholder="Masukkan Username" required>
    <button type="submit">Login</button>
</form>

<?= $this->endSection(); ?>