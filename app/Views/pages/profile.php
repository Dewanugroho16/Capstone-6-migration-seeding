<h2>Profil Pengguna</h2>

<p>Username : <?= session('username'); ?></p>
<p>Role : <?= session('role'); ?></p>
<p>Email : <?= session('email'); ?></p>
<p>Waktu Login : <?= session('login_time'); ?></p>
<p>Status Login : <?= session('logged_in') ? 'Aktif' : 'Tidak Aktif'; ?></p>

<a href="/dashboard">Kembali ke Dashboard</a>