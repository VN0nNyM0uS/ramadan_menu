<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/layout.php';
$admin = require_login(true);
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $row = q('SELECT * FROM admins WHERE id = ?', [$admin['id']])->fetch();
    $new = $_POST['new'] ?? '';
    $uname = trim($_POST['username'] ?? $admin['username']);
    if (!password_verify($_POST['current'] ?? '', $row['password_hash'])) $errors[] = 'Your current password is not correct.';
    if (strlen($new) < 10) $errors[] = 'The new password must be at least 10 characters.';
    if ($new !== ($_POST['confirm'] ?? '')) $errors[] = 'The two new passwords do not match.';
    if ($new === 'ChangeMe123!') $errors[] = 'Please choose a different password from the starter one.';
    if (!preg_match('/^[A-Za-z0-9._-]{3,40}$/', $uname)) $errors[] = 'Username can use letters, numbers, dot, dash and underscore (3 to 40 characters).';
    if (!$errors && q('SELECT COUNT(*) FROM admins WHERE username = ? AND id <> ?', [$uname, $admin['id']])->fetchColumn() > 0) $errors[] = 'That username is already taken.';
    if (!$errors) {
        q('UPDATE admins SET password_hash = ?, username = ?, must_change = 0 WHERE id = ?', [password_hash($new, PASSWORD_DEFAULT), $uname, $admin['id']]);
        session_regenerate_id(true);
        flash('Password changed. Keep it safe.');
        redirect('index.php');
    }
}
admin_header('Change Password', 'password');
if ($admin['must_change']) echo '<div class="alert err">For safety, please choose your own password before you continue.</div>';
foreach ($errors as $m) echo '<div class="alert err">' . e($m) . '</div>';
?>
<form method="post" class="card narrow" autocomplete="off">
<?= csrf_field() ?>
<div class="field"><label for="un">Username</label><input id="un" name="username" value="<?= e($_POST['username'] ?? $admin['username']) ?>" required></div>
<div class="field"><label for="c">Current password</label><input id="c" name="current" type="password" required></div>
<div class="field"><label for="n">New password</label><small class="hint">At least 10 characters. A short sentence works well.</small><input id="n" name="new" type="password" minlength="10" required></div>
<div class="field"><label for="f">Repeat new password</label><input id="f" name="confirm" type="password" minlength="10" required></div>
<button class="btn" type="submit">Save password</button>
</form>
<?php admin_footer();
