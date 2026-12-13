<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/layout.php';
require_login();
$price = setting('promotionPrice', 'MVR 500 per promotion');
$errors = [];
$row = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    $pid = (int)($_POST['id'] ?? 0);
    $cur = $pid ? q('SELECT * FROM promotions WHERE id = ?', [$pid])->fetch() : null;

    if ($action === 'delete' && $cur) {
        q('DELETE FROM promotions WHERE id = ?', [$pid]);
        delete_if_unused($cur['image']);
        flash('Promotion deleted.');
        redirect('promotions.php');
    }
    if ($action === 'toggle' && $cur) {
        q('UPDATE promotions SET active = ? WHERE id = ?', [$cur['active'] ? 0 : 1, $pid]);
        flash($cur['active'] ? 'Promotion hidden from the website.' : 'Promotion is showing on the website.');
        redirect('promotions.php');
    }
    if ($action === 'save') {
        $data = [
            'business' => mb_substr(trim($_POST['business'] ?? ''), 0, 150), 'title' => mb_substr(trim($_POST['title'] ?? ''), 0, 180),
            'details' => mb_substr(trim($_POST['details'] ?? ''), 0, 300), 'link' => clean_link($_POST['link'] ?? ''),
            'button' => mb_substr(trim($_POST['button'] ?? ''), 0, 40), 'until_text' => mb_substr(trim($_POST['until_text'] ?? ''), 0, 80),
            'active' => !empty($_POST['active']) ? 1 : 0, 'sort_order' => (int)($_POST['sort_order'] ?? 0),
        ];
        if ($data['business'] === '') $errors[] = 'Please enter the business name.';
        if ($data['title'] === '') $errors[] = 'Please enter the promotion headline.';
        if (!$errors) $data['image'] = handle_image('image', 'promotions', $cur['image'] ?? '', $errors);
        if (!$errors) {
            if ($cur) {
                q('UPDATE promotions SET business=?, title=?, details=?, link=?, button=?, until_text=?, active=?, sort_order=?, image=? WHERE id=?',
                    [$data['business'], $data['title'], $data['details'], $data['link'], $data['button'], $data['until_text'], $data['active'], $data['sort_order'], $data['image'], $pid]);
                if ($cur['image'] !== $data['image']) delete_if_unused($cur['image']);
            } else {
                q('INSERT INTO promotions (business, title, details, link, button, until_text, active, sort_order, image, created_at) VALUES (?,?,?,?,?,?,?,?,?,?)',
                    [$data['business'], $data['title'], $data['details'], $data['link'], $data['button'], $data['until_text'], $data['active'], $data['sort_order'], $data['image'], now()]);
            }
            flash('Saved. The promotion is updated on the website.');
            redirect('promotions.php');
        }
        $row = $data + ['id' => $pid, 'image' => $cur['image'] ?? ''];
        $_GET[$pid ? 'edit' : 'new'] = $pid ?: 1;
    }
}

$editId = (int)($_GET['edit'] ?? 0);
if (isset($_GET['new']) || $editId) {
    if (!$row && $editId) $row = q('SELECT * FROM promotions WHERE id = ?', [$editId])->fetch();
    if ($editId && !$row) { flash('Promotion not found.', 'err'); redirect('promotions.php'); }
    if (!$row) $row = ['id' => 0, 'business' => '', 'title' => '', 'details' => '', 'link' => '', 'button' => 'View promotion', 'until_text' => '', 'active' => 1, 'sort_order' => 0, 'image' => ''];
    admin_header($row['id'] ? 'Edit promotion' : 'Add a Ramadan Promotion', 'promotions');
    foreach ($errors as $m) echo '<div class="alert err">' . e($m) . '</div>';
    ?>
<p><a href="promotions.php">&larr; All promotions</a></p>
<form method="post" enctype="multipart/form-data" class="card">
<?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
<p class="note">Price for this placement: <b><?= e($price) ?></b>.</p>
<div class="grid2">
  <div class="field"><label for="b">Business or brand name *</label><input id="b" name="business" value="<?= e($row['business']) ?>" required maxlength="150"></div>
  <div class="field"><label for="t">Promotion headline *</label><input id="t" name="title" value="<?= e($row['title']) ?>" required maxlength="180" placeholder="e.g. Free dessert with every Iftar set"></div>
</div>
<div class="field"><label for="d">Details</label><small class="hint">One or two short lines.</small><textarea id="d" name="details" rows="2" maxlength="300"><?= e($row['details']) ?></textarea></div>
<?= image_field('image', 'Promotion picture', 'promotions', $row['image'], 'Square picture, 800 × 800 px recommended (JPG, PNG or WebP).') ?>
<div class="grid2">
  <div class="field"><label for="l">Link when tapped</label><small class="hint">Website, Instagram post or WhatsApp link. Leave empty for no button.</small><input id="l" name="link" value="<?= e($row['link']) ?>" placeholder="https://"></div>
  <div class="field"><label for="bt">Button text</label><input id="bt" name="button" value="<?= e($row['button']) ?>" maxlength="40"></div>
  <div class="field"><label for="u">Closing date (optional)</label><input id="u" name="until_text" value="<?= e($row['until_text']) ?>" placeholder="e.g. Until 15 Ramadan"></div>
  <div class="field"><label for="o">Order on the website</label><small class="hint">Smaller numbers show first.</small><input id="o" name="sort_order" type="number" value="<?= (int)$row['sort_order'] ?>"></div>
</div>
<label class="chk big"><input type="checkbox" name="active" value="1" <?= $row['active'] ? 'checked' : '' ?>> Show this promotion on the website</label>
<div class="actions sticky"><button class="btn" type="submit">Save promotion</button><a class="btn ghost" href="promotions.php">Cancel</a></div>
</form>
<?php if ($row['id']): ?>
<form method="post" class="card danger" data-confirm="Delete this promotion? This cannot be undone.">
<?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
<h2>Delete promotion</h2><p>To hide it for now, untick "Show this promotion" above instead.</p><button class="btn red" type="submit">Delete promotion</button></form>
<?php endif;
    admin_footer();
    exit;
}

$list = q('SELECT * FROM promotions ORDER BY sort_order, id DESC')->fetchAll();
admin_header('Ramadan Promotions', 'promotions');
?>
<p class="lead">Each promotion is charged at <b><?= e($price) ?></b> and appears in the homepage strip and the Ramadan Promotions category.</p>
<div class="actions"><a class="btn red" href="promotions.php?new=1">+ Add a Ramadan Promotion</a></div>
<?php if (!$list): ?><div class="card"><p>No promotions yet. Click <b>Add a Ramadan Promotion</b> when a business has paid.</p></div><?php else: ?>
<div class="card tablewrap"><table class="list"><thead><tr><th></th><th>Business</th><th>Promotion</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($list as $p): ?><tr>
<td class="thumbcell"><?php if ($p['image']): ?><img class="thumb sq" src="../<?= e($p['image']) ?>" alt=""><?php else: ?><span class="thumb sq ph"></span><?php endif; ?></td>
<td><b><?= e($p['business']) ?></b></td><td><?= e($p['title']) ?></td>
<td><span class="pill <?= $p['active'] ? 'on' : 'off' ?>"><?= $p['active'] ? 'Showing' : 'Hidden' ?></span></td>
<td class="right"><form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn ghost small" type="submit"><?= $p['active'] ? 'Hide' : 'Show' ?></button></form>
<a class="btn small" href="promotions.php?edit=<?= (int)$p['id'] ?>">Edit</a></td></tr>
<?php endforeach; ?></tbody></table></div><?php endif;
admin_footer();
