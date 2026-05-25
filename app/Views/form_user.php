<!DOCTYPE html>
<html>
<head>
    <title>Tambah User</title>
</head>
<body>

<h2>Tambah User</h2>

<?php if(session()->getFlashdata('errors')) : ?>

    <?php foreach(session()->getFlashdata('errors') as $error) : ?>

        <p style="color:red;">
            <?= $error ?>
        </p>

    <?php endforeach ?>

<?php endif ?>

<form action="/simpan" method="post">

    <p>
        Username :
        <input type="text" name="username">
    </p>

    <p>
        Email :
        <input type="text" name="email">
    </p>

    <p>
        Password :
        <input type="password" name="password">
    </p>

    <p>
        Role :
        <input type="text" name="role">
    </p>

    <button type="submit">Simpan</button>

</form>

</body>
</html>