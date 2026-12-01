<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users</title>
</head>
<body>

    <h1>Users List</h1>

    <?php foreach ($users as $user): ?>

        <div>
            <h3><?= e($user['name']) ?></h3>
            <p><?= e($user['email']) ?></p>
        </div>

    <?php endforeach; ?>

</body>
</html>