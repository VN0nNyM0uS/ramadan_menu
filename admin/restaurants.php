<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/layout.php';
require_login();
$areas = areas_list();
$allTags = ['Iftar' => 'Iftar menu', 'Tharaweesh' => 'Tharaweesh menu', 'Offer' => 'Special offer label'];
$errors = [];
$row = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    $rid = (int)($_POST['id'] ?? 0);
    $cur = $rid ? q('SELECT * FROM restaurants WHERE id = ?', [$rid])->fetch() : null;

    if ($action === 'delete' && $cur) {
        $imgs = [$cur['photo'], $cur['sponsor_image']];
        foreach (q('SELECT image FROM gallery WHERE restaurant_id = ?', [$rid])->fetchAll() as $g) $imgs[] = $g['image'];
        q('DELETE FROM offers WHERE restaurant_id = ?', [$rid]);
        q('DELETE FROM gallery WHERE restaurant_id = ?', [$rid]);
        q('DELETE FROM restaurants WHERE id = ?', [$rid]);
        foreach ($imgs as $i) delete_if_unused($i);
        flash('Restaurant deleted.');
        redirect('restaurants.php');
    }

    if ($action === 'save') {
        $name = trim($_POST['name'] ?? '');
        $area = $_POST['area'] ?? '';
        if ($name === '') $errors[] = 'Please enter the restaurant name.';
        if (!in_array($area, $areas, true)) $area = $areas[0];
        $tags = array_values(array_intersect(array_keys($allTags), (array)($_POST['tags'] ?? [])));
        $data = [
            'name' => mb_substr($name, 0, 150), 'area' => $area, 'tags' => implode(',', $tags),
            'summary' => mb_substr(trim($_POST['summary'] ?? ''), 0, 300), 'address' => mb_substr(trim($_POST['address'] ?? ''), 0, 200),
            'phone' => mb_substr(trim($_POST['phone'] ?? ''), 0, 40), 'whatsapp' => preg_replace('/\D/', '', $_POST['whatsapp'] ?? ''),
            'active' => !empty($_POST['active']) ? 1 : 0, 'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'sponsor_link' => clean_link($_POST['sponsor_link'] ?? ''), 'sponsor_alt' => mb_substr(trim($_POST['sponsor_alt'] ?? ''), 0, 150),
        ];
        $offers = [];
        foreach ((array)($_POST['offer_title'] ?? []) as $i => $t) {
            $t = trim($t);
            if ($t === '') continue;
            $offers[] = [mb_substr($t, 0, 150), mb_substr(trim($_POST['offer_details'][$i] ?? ''), 0, 400), mb_substr(trim($_POST['offer_price'][$i] ?? ''), 0, 60)];
        }
        if (!$errors) {
            $data['photo'] = handle_image('photo', 'restaurants', $cur['photo'] ?? '', $errors);
            $data['sponsor_image'] = handle_image('sponsor_image', 'ads/restaurant-pages', $cur['sponsor_image'] ?? '', $errors);
        }
        if (!$errors) {
            if ($cur) {
                q('UPDATE restaurants SET name=?, area=?, tags=?, summary=?, address=?, phone=?, whatsapp=?, active=?, sort_order=?, sponsor_link=?, sponsor_alt=?, photo=?, sponsor_image=? WHERE id=?',
                    [$data['name'], $data['area'], $data['tags'], $data['summary'], $data['address'], $data['phone'], $data['whatsapp'], $data['active'], $data['sort_order'], $data['sponsor_link'], $data['sponsor_alt'], $data['photo'], $data['sponsor_image'], $rid]);
            } else {
                $base = slugify($name); $slug = $base; $n = 2;
                while (q('SELECT COUNT(*) FROM restaurants WHERE slug = ?', [$slug])->fetchColumn() > 0) $slug = $base . '-' . $n++;
                q('INSERT INTO restaurants (slug, name, area, tags, summary, address, phone, whatsapp, active, sort_order, sponsor_link, sponsor_alt, photo, sponsor_image, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                    [$slug, $data['name'], $data['area'], $data['tags'], $data['summary'], $data['address'], $data['phone'], $data['whatsapp'], $data['active'], $data['sort_order'], $data['sponsor_link'], $data['sponsor_alt'], $data['photo'], $data['sponsor_image'], now()]);
                $rid = (int)db()->lastInsertId();
            }
            q('DELETE FROM offers WHERE restaurant_id = ?', [$rid]);
            foreach ($offers as $k => $o) q('INSERT INTO offers (restaurant_id, title, details, price, sort_order) VALUES (?,?,?,?,?)', [$rid, $o[0], $o[1], $o[2], $k]);
            foreach ((array)($_POST['del_gallery'] ?? []) as $gid) {
                $g = q('SELECT image FROM gallery WHERE id = ? AND restaurant_id = ?', [(int)$gid, $rid])->fetch();
                if ($g) { q('DELETE FROM gallery WHERE id = ?', [(int)$gid]); delete_if_unused($g['image']); }
            }
            $next = (int)q('SELECT COALESCE(MAX(sort_order), 0) FROM gallery WHERE restaurant_id = ?', [$rid])->fetchColumn();
            foreach (normalise_files('gallery') as $f) {
                $err = null; $p = save_upload($f, 'restaurants', $err);
                if ($err) $errors[] = $err;
                elseif ($p) q('INSERT INTO gallery (restaurant_id, image, sort_order) VALUES (?,?,?)', [$rid, $p, ++$next]);
            }
            if ($cur) { if ($cur['photo'] !== $data['photo']) delete_if_unused($cur['photo']); if ($cur['sponsor_image'] !== $data['sponsor_image']) delete_if_unused($cur['sponsor_image']); }
            if ($errors) { foreach ($errors as $m) flash($m, 'err'); flash('Saved, but some images were skipped.', 'err'); redirect('restaurants.php?edit=' . $rid); }
            flash('Saved. "' . $data['name'] . '" is updated on the website.');
            redirect('restaurants.php');
        }
        // show the form again with what was typed
        $row = $data + ['id' => $rid, 'photo' => $cur['photo'] ?? '', 'sponsor_image' => $cur['sponsor_image'] ?? ''];
        $row['tags'] = implode(',', $tags);
        $row['_offers'] = $offers;
        $_GET[$rid ? 'edit' : 'new'] = $rid ?: 1;
    }
}

$editId = (int)($_GET['edit'] ?? 0);
$showForm = isset($_GET['new']) || $editId;

if ($showForm) {
    if (!$row && $editId) $row = q('SELECT * FROM restaurants WHERE id = ?', [$editId])->fetch();
    if ($editId && !$row) { flash('Restaurant not found.', 'err'); redirect('restaurants.php'); }
    if (!$row) $row = ['id' => 0, 'name' => '', 'area' => $areas[0], 'tags' => 'Iftar', 'summary' => '', 'address' => '', 'phone' => '', 'whatsapp' => '', 'active' => 1, 'sort_order' => 0, 'photo' => '', 'sponsor_image' => '', 'sponsor_link' => '', 'sponsor_alt' => ''];
    $offers = $row['_offers'] ?? ($row['id'] ? array_map('array_values', q('SELECT title, details, price FROM offers WHERE restaurant_id = ? ORDER BY sort_order, id', [$row['id']])->fetchAll()) : []);
    if (!$offers) $offers = [['', '', '']];
    $gallery = $row['id'] ? q('SELECT id, image FROM gallery WHERE restaurant_id = ? ORDER BY sort_order, id', [$row['id']])->fetchAll() : [];
    $myTags = explode(',', (string)$row['tags']);
    admin_header($row['id'] ? 'Edit restaurant' : 'Add a restaurant', 'restaurants');
    foreach ($errors as $m) echo '<div class="alert err">' . e($m) . '</div>';
    ?>
<p><a href="restaurants.php">&larr; All restaurants</a></p>
<form method="post" enctype="multipart/form-data" class="card">
<?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
<h2>Restaurant details</h2>
<div class="grid2">
  <div class="field"><label for="name">Restaurant / café name *</label><input id="name" name="name" value="<?= e($row['name']) ?>" required maxlength="150"></div>
  <div class="field"><label for="area">Area</label><select id="area" name="area"><?php foreach ($areas as $a) echo '<option' . ($a === $row['area'] ? ' selected' : '') . '>' . e($a) . '</option>'; ?></select></div>
</div>
<div class="field"><label>Shows under</label><div class="checks"><?php foreach ($allTags as $k => $label) echo '<label class="chk"><input type="checkbox" name="tags[]" value="' . e($k) . '"' . (in_array($k, $myTags, true) ? ' checked' : '') . '> ' . e($label) . '</label>'; ?></div>
<small class="hint">Tick "Iftar menu" to appear under Iftar Menus, "Tharaweesh menu" to appear under Tharaweesh Menus.</small></div>
<div class="field"><label for="summary">Short description</label><small class="hint">One or two lines shown on the restaurant card.</small><textarea id="summary" name="summary" rows="2" maxlength="300"><?= e($row['summary']) ?></textarea></div>
<div class="grid2">
  <div class="field"><label for="address">Address / location</label><input id="address" name="address" value="<?= e($row['address']) ?>"></div>
  <div class="field"><label for="phone">Phone (for "Call to book")</label><input id="phone" name="phone" value="<?= e($row['phone']) ?>" placeholder="+960 7xx xxxx"></div>
  <div class="field"><label for="whatsapp">WhatsApp number</label><small class="hint">Digits only with country code, e.g. 9607771234</small><input id="whatsapp" name="whatsapp" value="<?= e($row['whatsapp']) ?>"></div>
  <div class="field"><label for="sort_order">Order on the website</label><small class="hint">Smaller numbers show first (0, 1, 2...).</small><input id="sort_order" name="sort_order" type="number" value="<?= (int)$row['sort_order'] ?>"></div>
</div>
<?= image_field('photo', 'Main photo', 'restaurants', $row['photo'], 'Recommended 800 × 600 px, JPG, under 300 KB.') ?>
<label class="chk big"><input type="checkbox" name="active" value="1" <?= $row['active'] ? 'checked' : '' ?>> Show this restaurant on the website</label>

<h2>Menus &amp; offers</h2>
<small class="hint">Shown on the restaurant's page. Leave a row empty to ignore it.</small>
<div id="offers"><?php foreach ($offers as $o): ?>
<div class="offerrow"><input name="offer_title[]" placeholder="Offer title, e.g. Iftar Buffet" value="<?= e($o[0] ?? $o['title'] ?? '') ?>"><input name="offer_details[]" placeholder="Details" value="<?= e($o[1] ?? $o['details'] ?? '') ?>"><input name="offer_price[]" placeholder="Price, e.g. MVR 250" value="<?= e($o[2] ?? $o['price'] ?? '') ?>"></div>
<?php endforeach; ?></div>
<button class="btn ghost small" type="button" id="addoffer">+ Add another offer</button>

<h2>Photos &amp; menu pictures</h2>
<?php if ($gallery): ?><div class="gal"><?php foreach ($gallery as $g): ?><label class="galitem"><img src="../<?= e($g['image']) ?>" alt=""><span class="chk"><input type="checkbox" name="del_gallery[]" value="<?= (int)$g['id'] ?>"> Delete</span></label><?php endforeach; ?></div><?php endif; ?>
<div class="field"><label for="gallery">Add more pictures</label><small class="hint">You can choose several files at once.</small><input id="gallery" type="file" name="gallery[]" multiple accept="image/jpeg,image/png,image/webp,image/gif"></div>

<h2>Restaurant Page Sponsor <span class="tag">optional</span></h2>
<small class="hint">A banner (300 × 250 px) shown only on this restaurant's page. If empty, the default banner from Ad Slots is used.</small>
<?= image_field('sponsor_image', 'Sponsor banner', 'ads/restaurant-pages', $row['sponsor_image']) ?>
<div class="grid2"><div class="field"><label for="sl">Banner link</label><input id="sl" name="sponsor_link" value="<?= e($row['sponsor_link']) ?>" placeholder="https://"></div>
<div class="field"><label for="sa">Sponsor name</label><input id="sa" name="sponsor_alt" value="<?= e($row['sponsor_alt']) ?>"></div></div>

<div class="actions sticky"><button class="btn" type="submit">Save restaurant</button><a class="btn ghost" href="restaurants.php">Cancel</a></div>
</form>
<?php if ($row['id']): ?>
<form method="post" class="card danger" data-confirm="Delete this restaurant and all its offers and pictures? This cannot be undone.">
<?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
<h2>Delete restaurant</h2><p>Removes it from the website for good. To hide it for now, untick "Show this restaurant" above instead.</p><button class="btn red" type="submit">Delete restaurant</button></form>
<?php endif;
    admin_footer();
    exit;
}

$list = q('SELECT r.*, (SELECT COUNT(*) FROM offers o WHERE o.restaurant_id = r.id) AS n_offers FROM restaurants r ORDER BY sort_order, name')->fetchAll();
admin_header('Restaurants', 'restaurants');
?>
<div class="actions"><a class="btn" href="restaurants.php?new=1">+ Add a restaurant</a></div>
<?php if (!$list): ?><div class="card"><p>No restaurants yet. Click <b>Add a restaurant</b> to add the first one.</p></div><?php else: ?>
<div class="card tablewrap"><table class="list"><thead><tr><th></th><th>Name</th><th>Area</th><th>Shows under</th><th>Offers</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($list as $r): ?><tr>
<td class="thumbcell"><?php if ($r['photo']): ?><img class="thumb" src="../<?= e($r['photo']) ?>" alt=""><?php else: ?><span class="thumb ph"></span><?php endif; ?></td>
<td><b><?= e($r['name']) ?></b></td><td><?= e($r['area']) ?></td><td><?= e(str_replace(',', ', ', $r['tags'])) ?></td><td><?= (int)$r['n_offers'] ?></td>
<td><span class="pill <?= $r['active'] ? 'on' : 'off' ?>"><?= $r['active'] ? 'Showing' : 'Hidden' ?></span></td>
<td class="right"><a class="btn small" href="restaurants.php?edit=<?= (int)$r['id'] ?>">Edit</a></td></tr>
<?php endforeach; ?></tbody></table></div><?php endif;
admin_footer();
