<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<h2>Dashboard</h2>

<p>Selamat datang, <?= session('username'); ?> 👋</p>

<a href="/logout">Logout</a>

<?= $this->endSection(); ?>

<a href="/profile">Lihat Profil</a>