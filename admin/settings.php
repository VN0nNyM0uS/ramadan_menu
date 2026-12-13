<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/layout.php';
require_login();
$errors = [];
$fields = [
    'email' => ['Email address', 'Used for the "Email us" buttons and the "Advertise here" boxes.', 'hello@yourdomain.com'],
    'phone' => ['Phone number', 'Shown as a call button in the footer.', '+960 7xx xxxx'],
    'whatsapp' => ['WhatsApp number', 'Digits only with country code, e.g. 9607771234', ''],
    'facebook' => ['Facebook page link', '', 'https://facebook.com/...'],
    'instagram' => ['Instagram page link', '', 'https://instagram.com/...'],
    'tiktok' => ['TikTok page link', '', 'https://tiktok.com/@...'],
];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = trim($_POST['email'] ?? '');
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'That email address does not look right.';
    $areas = array_values(array_unique(array_filter(array_map('trim', preg_split('/\R/', $_POST['areas'] ?? '')))));
    if (!$areas) $errors[] = 'Please keep at least one area (for example Malé).';
    $secs = (int)($_POST['rotationSeconds'] ?? 20);
    if ($secs < 3 || $secs > 120) $errors[] = 'Rotation time must be between 3 and 120 seconds.';
    if (!$errors) {
        save_setting('email', $email);
        save_setting('phone', mb_substr(trim($_POST['phone'] ?? ''), 0, 40));
        save_setting('whatsapp', preg_replace('/\D/', '', $_POST['whatsapp'] ?? ''));
        foreach (['facebook', 'instagram', 'tiktok'] as $k) save_setting($k, clean_link($_POST[$k] ?? ''));
        save_setting('heroTitle', mb_substr(trim($_POST['heroTitle'] ?? ''), 0, 80) ?: 'Ramadan Mubarak');
        save_setting('heroSubtitle', mb_substr(trim($_POST['heroSubtitle'] ?? ''), 0, 120));
        save_setting('areas', implode("\n", $areas));
        save_setting('rotationSeconds', (string)$secs);
        save_setting('promotionPrice', mb_substr(trim($_POST['promotionPrice'] ?? ''), 0, 80) ?: 'MVR 500 per promotion');
        save_setting('showEmptySlots', !empty($_POST['showEmptySlots']) ? '1' : '0');
        flash('Settings saved.');
        redirect('settings.php');
    }
}
$S = settings(true);
admin_header('Site Settings', 'settings');
foreach ($errors as $m) echo '<div class="alert err">' . e($m) . '</div>';
$val = fn($k, $d = '') => e($_POST[$k] ?? ($S[$k] ?? $d));
?>
<form method="post" class="card">
<?= csrf_field() ?>
<h2>Contact details</h2>
<div class="grid2">
<?php foreach ($fields as $k => [$label, $hint, $ph]): ?>
<div class="field"><label for="f_<?= $k ?>"><?= e($label) ?></label><?php if ($hint) echo '<small class="hint">' . e($hint) . '</small>'; ?><input id="f_<?= $k ?>" name="<?= $k ?>" value="<?= $val($k) ?>" placeholder="<?= e($ph) ?>"></div>
<?php endforeach; ?>
</div>
<h2>Homepage banner</h2>
<div class="grid2">
<div class="field"><label for="ht">Banner title</label><input id="ht" name="heroTitle" value="<?= $val('heroTitle', 'Ramadan Mubarak') ?>"></div>
<div class="field"><label for="hs">Banner subtitle</label><input id="hs" name="heroSubtitle" value="<?= $val('heroSubtitle') ?>"></div>
</div>
<p class="note">Want a photo banner? Upload a 1600 × 400 px image named <b>ramadan-mubarak.jpg</b> into the <b>images/hero</b> folder using Hostinger File Manager.</p>
<h2>Areas, prices and ads</h2>
<div class="field"><label for="ar">Areas (one per line)</label><small class="hint">These become the filter buttons (Malé, Hulhumalé...). Add a new island or area on a new line.</small><textarea id="ar" name="areas" rows="4"><?= e($_POST['areas'] ?? ($S['areas'] ?? "Malé\nHulhumalé")) ?></textarea></div>
<div class="grid2">
<div class="field"><label for="pp">Ramadan Promotion price text</label><input id="pp" name="promotionPrice" value="<?= $val('promotionPrice', 'MVR 500 per promotion') ?>"></div>
<div class="field"><label for="rs">Rotating banner seconds</label><small class="hint">How long each advertiser shows (default 20).</small><input id="rs" name="rotationSeconds" type="number" min="3" max="120" value="<?= $val('rotationSeconds', '20') ?>"></div>
</div>
<label class="chk big"><input type="checkbox" name="showEmptySlots" value="1" <?= (($_POST ? !empty($_POST['showEmptySlots']) : (($S['showEmptySlots'] ?? '1') === '1'))) ? 'checked' : '' ?>> Show "Advertise here" boxes where no banner has been added yet</label>
<div class="actions sticky"><button class="btn" type="submit">Save settings</button></div>
</form>
<?php admin_footer();
