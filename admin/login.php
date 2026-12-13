<?php
require __DIR__ . '/../includes/bootstrap.php';
if (current_admin()) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (too_many_attempts()) {
        $error = 'Too many wrong attempts. Please wait 15 minutes and try again.';
    } else {
        $u = trim($_POST['username'] ?? '');
        $row = q('SELECT * FROM admins WHERE username = ?', [$u])->fetch();
        if ($row && password_verify($_POST['password'] ?? '', $row['password_hash'])) {
            clear_attempts();
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$row['id'];
            redirect($row['must_change'] ? 'password.php' : 'index.php');
        }
        record_failed_login();
        $error = 'Wrong username or password.';
    }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Log in | Roadha Admin</title><meta name="robots" content="noindex,nofollow"><link rel="icon" href="../images/brand/favicon.png"><link rel="stylesheet" href="admin.css"></head>
<body class="loginpage"><form class="logincard" method="post" autocomplete="on">
<img src="../images/brand/roadha-logo.png" alt="Roadha.online">
<h1>Admin log in</h1>
<?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>
<?= csrf_field() ?>
<div class="field"><label for="u">Username</label><input id="u" name="username" required autofocus></div>
<div class="field"><label for="p">Password</label><input id="p" name="password" type="password" required></div>
<button class="btn" type="submit">Log in</button>
<p class="hint" style="margin-top:14px"><a href="../index.html">&larr; Back to website</a></p>
</form></body></html>
