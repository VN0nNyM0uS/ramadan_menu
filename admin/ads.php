<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/layout.php';
require_login();
$errors = [];

function ad_row(string $slot): array {
    $r = q('SELECT * FROM ads WHERE slot = ? ORDER BY id LIMIT 1', [$slot])->fetch();
    return $r ?: ['id' => 0, 'slot' => $slot, 'desktop' => '', 'mobile' => '', 'link' => '', 'alt' => '', 'active' => 1, 'sort_order' => 0];
}
function save_ad(string $slot, ?array $cur, string $folder, bool $hasMobile, array &$errors): bool {
    $desktop = handle_image('desktop', $folder, $cur['desktop'] ?? '', $errors);
    $mobile = $hasMobile ? handle_image('mobile', $folder, $cur['mobile'] ?? '', $errors) : '';
    if ($errors) return false;
    $link = clean_link($_POST['link'] ?? ''); $alt = mb_substr(trim($_POST['alt'] ?? ''), 0, 150);
    $active = !empty($_POST['active']) ? 1 : 0; $ord = (int)($_POST['sort_order'] ?? 0);
    if ($cur && $cur['id']) {
        q('UPDATE ads SET desktop=?, mobile=?, link=?, alt=?, active=?, sort_order=? WHERE id=?', [$desktop, $mobile, $link, $alt, $active, $ord, $cur['id']]);
        if (($cur['desktop'] ?? '') !== $desktop) delete_if_unused($cur['desktop']);
        if (($cur['mobile'] ?? '') !== $mobile) delete_if_unused($cur['mobile']);
    } else {
        q('INSERT INTO ads (slot, desktop, mobile, link, alt, active, sort_order, created_at) VALUES (?,?,?,?,?,?,?,?)', [$slot, $desktop, $mobile, $link, $alt, $active, $ord, now()]);
    }
    return true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    if ($action === 'save_main') {
        if (save_ad('main', ad_row('main'), 'ads', true, $errors)) { flash('Main Sponsor banner saved.'); redirect('ads.php'); }
    } elseif ($action === 'save_restaurant') {
        if (save_ad('restaurant', ad_row('restaurant'), 'ads/restaurant-pages', false, $errors)) { flash('Restaurant Page Sponsor banner saved.'); redirect('ads.php'); }
    } elseif ($action === 'save_rot') {
        $aid = (int)($_POST['id'] ?? 0);
        $cur = $aid ? q("SELECT * FROM ads WHERE id = ? AND slot = 'rotating'", [$aid])->fetch() : null;
        if (!$cur && !$aid && empty($_FILES['desktop']['name']) && trim($_POST['desktop_existing'] ?? '') === '') $errors[] = 'Please choose the desktop banner image (728 × 90 px).';
        elseif (save_ad('rotating', $cur ?: null, 'ads/rotating', true, $errors)) { flash('Rotating banner saved.'); redirect('ads.php'); }
    } elseif ($action === 'delete_rot') {
        $aid = (int)($_POST['id'] ?? 0);
        $cur = q("SELECT * FROM ads WHERE id = ? AND slot = 'rotating'", [$aid])->fetch();
        if ($cur) { q('DELETE FROM ads WHERE id = ?', [$aid]); delete_if_unused($cur['desktop']); delete_if_unused($cur['mobile']); flash('Rotating banner removed.'); }
        redirect('ads.php');
    }
}

$main = ad_row('main'); $rest = ad_row('restaurant');
$rot = q("SELECT * FROM ads WHERE slot = 'rotating' ORDER BY sort_order, id")->fetchAll();
$editRot = null;
if (!empty($_GET['edit'])) { foreach ($rot as $r) if ((int)$r['id'] === (int)$_GET['edit']) $editRot = $r; }
$secs = max(3, (int)setting('rotationSeconds', '20'));
admin_header('Ad Slots', 'ads');
foreach ($errors as $m) echo '<div class="alert err">' . e($m) . '</div>';
?>
<p class="lead">Add a sponsor's banner image here and it appears on the website straight away. Banners with no image show an "Advertise here" box.</p>

<form method="post" enctype="multipart/form-data" class="card">
<?= csrf_field() ?><input type="hidden" name="action" value="save_main">
<h2>1. Main Sponsor <span class="tag">MVR 20,000 · one exclusive sponsor</span></h2>
<p class="note">Shown directly below the logo, above the restaurant list.</p>
<?= image_field('desktop', 'Desktop banner', 'ads', $main['desktop'], '970 × 90 px') ?>
<?= image_field('mobile', 'Mobile banner', 'ads', $main['mobile'], '320 × 100 px') ?>
<div class="grid2"><div class="field"><label for="ml">Link when tapped</label><input id="ml" name="link" value="<?= e($main['link']) ?>" placeholder="https://"></div>
<div class="field"><label for="ma">Sponsor name</label><input id="ma" name="alt" value="<?= e($main['alt']) ?>"></div></div>
<label class="chk big"><input type="checkbox" name="active" value="1" <?= $main['active'] ? 'checked' : '' ?>> Show this banner</label>
<div class="actions"><button class="btn" type="submit">Save Main Sponsor</button></div>
</form>

<form method="post" enctype="multipart/form-data" class="card">
<?= csrf_field() ?><input type="hidden" name="action" value="save_restaurant">
<h2>2. Restaurant Page Sponsor <span class="tag">price on request</span></h2>
<p class="note">The default banner shown on every restaurant page, below the restaurant name. To sponsor just one restaurant, add a banner on that restaurant's edit page instead.</p>
<?= image_field('desktop', 'Banner', 'ads/restaurant-pages', $rest['desktop'], '300 × 250 px') ?>
<div class="grid2"><div class="field"><label for="rl">Link when tapped</label><input id="rl" name="link" value="<?= e($rest['link']) ?>" placeholder="https://"></div>
<div class="field"><label for="ra">Sponsor name</label><input id="ra" name="alt" value="<?= e($rest['alt']) ?>"></div></div>
<label class="chk big"><input type="checkbox" name="active" value="1" <?= $rest['active'] ? 'checked' : '' ?>> Show this banner</label>
<div class="actions"><button class="btn" type="submit">Save Restaurant Page Sponsor</button></div>
</form>

<div class="card">
<h2>3. Homepage Rotating Banners <span class="tag">MVR 2,000 per 20-second slot</span></h2>
<p class="note">Shown at the bottom of the homepage. Each advertiser below gets one slot in the rotation (<?= $secs ?> seconds each, change it in Site Settings).</p>
<?php if ($rot): ?><table class="list"><thead><tr><th>Banner</th><th>Advertiser</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rot as $r): ?><tr><td class="thumbcell"><img class="thumb wide" src="../<?= e($r['desktop']) ?>" alt=""></td><td><b><?= e($r['alt'] ?: 'Advertiser') ?></b><br><small><?= e($r['link']) ?></small></td>
<td><span class="pill <?= $r['active'] ? 'on' : 'off' ?>"><?= $r['active'] ? 'In rotation' : 'Paused' ?></span></td>
<td class="right"><a class="btn small" href="ads.php?edit=<?= (int)$r['id'] ?>#rotform">Edit</a>
<form method="post" class="inline" data-confirm="Remove this banner from the rotation?"><?= csrf_field() ?><input type="hidden" name="action" value="delete_rot"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn red small" type="submit">Remove</button></form></td></tr>
<?php endforeach; ?></tbody></table><?php else: ?><p>No rotating banners yet.</p><?php endif; ?>
</div>

<form method="post" enctype="multipart/form-data" class="card" id="rotform">
<?= csrf_field() ?><input type="hidden" name="action" value="save_rot"><input type="hidden" name="id" value="<?= $editRot ? (int)$editRot['id'] : 0 ?>">
<h2><?= $editRot ? 'Edit rotating banner' : 'Add a rotating banner' ?></h2>
<?= image_field('desktop', 'Desktop banner *', 'ads/rotating', $editRot['desktop'] ?? '', '728 × 90 px') ?>
<?= image_field('mobile', 'Mobile banner', 'ads/rotating', $editRot['mobile'] ?? '', '320 × 100 px (if empty, the desktop banner is used on phones)') ?>
<div class="grid2"><div class="field"><label for="ol">Link when tapped</label><input id="ol" name="link" value="<?= e($editRot['link'] ?? '') ?>" placeholder="https://"></div>
<div class="field"><label for="oa">Advertiser name</label><input id="oa" name="alt" value="<?= e($editRot['alt'] ?? '') ?>"></div>
<div class="field"><label for="oo">Order in rotation</label><input id="oo" name="sort_order" type="number" value="<?= (int)($editRot['sort_order'] ?? 0) ?>"></div></div>
<label class="chk big"><input type="checkbox" name="active" value="1" <?= ($editRot['active'] ?? 1) ? 'checked' : '' ?>> Include in the rotation</label>
<div class="actions"><button class="btn" type="submit"><?= $editRot ? 'Save changes' : 'Add to rotation' ?></button><?php if ($editRot): ?><a class="btn ghost" href="ads.php">Cancel</a><?php endif; ?></div>
</form>
<?php admin_footer();
