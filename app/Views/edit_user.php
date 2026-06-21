<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>

<h2>Edit User</h2>

<form action="/update/<?= $user['id']; ?>" method="post">

    <p>
        Username:
        <input type="text"
               name="username"
               value="<?= $user['username']; ?>">
    </p>

    <p>
        Email:
        <input type="text"
               name="email"
               value="<?= $user['email']; ?>">
    </p>

    <p>
        Role:
        <input type="text"
               name="role"
               value="<?= $user['role']; ?>">
    </p>

    <button type="submit">
        Update
    </button>

</form>

</body>
</html>