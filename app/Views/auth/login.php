<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
<h2>Login</h2>
<?php if(session()->getFlashdata('msg')): ?>
    <p style="color:green"><?= session()->getFlashdata('msg') ?></p>
<?php endif; ?>

<?php if(session()->getFlashdata('errors')): ?>
    <ul style="color:red">
        <?php foreach(session()->getFlashdata('errors') as $error): ?>
            <li><?= $error ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST" action="/login">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
</form>

<a href="/register">Create new account</a>

</body>
</html>
