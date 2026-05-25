<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<h3>Dashboard</h3>
<p>Selamat datang, <b><?= session()->get('username'); ?></b></p>

<?= $this->endSection(); ?>