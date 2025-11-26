<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome, <?= session()->user['username'] ?></h2>

<p>Your personal information:</p>

<ul>
    <li><strong>ID:</strong> <?= session()->user['id'] ?></li>
    <li><strong>Username:</strong> <?= session()->user['username'] ?></li>
</ul>

<a href="/logout">Logout</a>

</body>
</html>
