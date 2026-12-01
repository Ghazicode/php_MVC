<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create User</title>
</head>
<body>

    <h1>Create User</h1>

    <form action="/users/store" method="POST">
        <?= csrf_field() ?>
        <div>
            <label>Name</label>
            <input type="text" name="name" required>
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit">Create User</button>

    </form>

</body>
</html>