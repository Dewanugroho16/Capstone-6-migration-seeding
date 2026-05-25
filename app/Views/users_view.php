<!DOCTYPE html>
<html>
<head>
    <title>Data Users</title>
</head>
<body>

    <h2>Data Users</h2>

    <a href="/tambah">Tambah User</a>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
        </tr>

        <?php foreach($users as $user): ?>

        <tr>
            <td><?= $user['id']; ?></td>
            <td><?= $user['username']; ?></td>
            <td><?= $user['email']; ?></td>
            <td><?= $user['role']; ?></td>
        </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>