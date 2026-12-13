<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function root_path(): string { return dirname(__DIR__); }
function redirect(string $url): void { header('Location: ' . $url); exit; }

function flash($msg = null, string $type = 'ok') {
    if ($msg !== null) { $_SESSION['flash'][] = [$type, $msg]; return null; }
    $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Your session expired. Go back, refresh the page and try again.');
    }
}
function slugify(string $s): string {
    $t = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
    if ($t === false || $t === '') $t = $s;
    $t = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $t), '-'));
    return $t !== '' ? $t : 'item';
}
function clean_link(string $l): string {
    $l = trim($l);
    if ($l === '') return '';
    if (!preg_match('#^https?://#i', $l)) $l = 'https://' . $l;
    return mb_substr($l, 0, 500);
}

/* ---------- settings ---------- */
function settings(bool $reload = false): array {
    static $c = null;
    if ($c === null || $reload) {
        $c = [];
        foreach (db()->query('SELECT k, v FROM settings') as $r) $c[$r['k']] = $r['v'];
    }
    return $c;
}
function setting(string $k, string $d = ''): string { $s = settings(); return array_key_exists($k, $s) ? (string)$s[$k] : $d; }
function save_setting(string $k, string $v): void {
    if (q('SELECT COUNT(*) FROM settings WHERE k = ?', [$k])->fetchColumn() > 0) q('UPDATE settings SET v = ? WHERE k = ?', [$v, $k]);
    else q('INSERT INTO settings (k, v) VALUES (?, ?)', [$k, $v]);
}
function areas_list(): array {
    $a = array_values(array_filter(array_map('trim', preg_split('/\R|\\\\n/', setting('areas', "Malé\nHulhumalé")))));
    return $a ?: ['Malé'];
}

/* ---------- images ---------- */
function valid_image_path(string $p): bool {
    return (bool)preg_match('#^images/(restaurants|promotions|ads|ads/rotating|ads/restaurant-pages)/[A-Za-z0-9._-]+\.(jpe?g|png|webp|gif)$#i', $p);
}
function list_images(string $folder): array {
    $out = [];
    foreach (glob(root_path() . '/images/' . $folder . '/*') ?: [] as $f) {
        if (is_file($f) && preg_match('/\.(jpe?g|png|webp|gif)$/i', $f)) $out[filemtime($f) . basename($f)] = 'images/' . $folder . '/' . basename($f);
    }
    krsort($out);
    return array_values($out);
}
function save_upload(array $f, string $folder, ?string &$err): ?string {
    $code = $f['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($code === UPLOAD_ERR_NO_FILE) return null;
    if ($code !== UPLOAD_ERR_OK) { $err = 'The image could not be uploaded. It may be too large.'; return null; }
    if ($f['size'] > 8 * 1024 * 1024) { $err = 'An image is larger than 8 MB. Please make it smaller and try again.'; return null; }
    $info = @getimagesize($f['tmp_name']);
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    if (!$info || !isset($types[$info['mime']])) { $err = 'Only JPG, PNG, WebP or GIF images can be uploaded.'; return null; }
    $name = slugify(pathinfo($f['name'], PATHINFO_FILENAME)) . '-' . bin2hex(random_bytes(3)) . '.' . $types[$info['mime']];
    $dir = root_path() . '/images/' . $folder;
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) { $err = 'The server could not save the image. Check the images folder permissions.'; return null; }
    @chmod($dir . '/' . $name, 0644);
    return 'images/' . $folder . '/' . $name;
}
/* Decides the final image path for one image field in a form. */
function handle_image(string $key, string $folder, string $current, array &$errors): string {
    if (!empty($_POST[$key . '_remove'])) return '';
    $err = null;
    $p = save_upload($_FILES[$key] ?? ['error' => UPLOAD_ERR_NO_FILE], $folder, $err);
    if ($err) { $errors[] = $err; return $current; }
    if ($p) return $p;
    $ex = trim($_POST[$key . '_existing'] ?? '');
    if ($ex !== '' && valid_image_path($ex)) return $ex;
    return $current;
}
function image_in_use(string $p): bool {
    $checks = [['restaurants', 'photo'], ['restaurants', 'sponsor_image'], ['gallery', 'image'], ['promotions', 'image'], ['ads', 'desktop'], ['ads', 'mobile']];
    foreach ($checks as [$t, $c]) if (q("SELECT COUNT(*) FROM $t WHERE $c = ?", [$p])->fetchColumn() > 0) return true;
    return false;
}
function delete_if_unused(?string $p): void {
    if (!$p || !valid_image_path($p) || image_in_use($p)) return;
    $f = root_path() . '/' . $p;
    if (is_file($f)) @unlink($f);
}
function normalise_files(string $key): array {
    $out = [];
    if (empty($_FILES[$key]['name']) || !is_array($_FILES[$key]['name'])) return $out;
    foreach ($_FILES[$key]['name'] as $i => $n) {
        $out[] = ['name' => $n, 'type' => $_FILES[$key]['type'][$i], 'tmp_name' => $_FILES[$key]['tmp_name'][$i], 'error' => $_FILES[$key]['error'][$i], 'size' => $_FILES[$key]['size'][$i]];
    }
    return $out;
}

/* ---------- form widget for one image ---------- */
function image_field(string $key, string $label, string $folder, string $current = '', string $hint = ''): string {
    $h = '<div class="field imgfield"><label>' . e($label) . '</label>';
    if ($hint) $h .= '<small class="hint">' . e($hint) . '</small>';
    if ($current !== '') {
        $h .= '<div class="curimg"><img src="../' . e($current) . '" alt=""><div><span class="fname">' . e(basename($current)) . '</span>'
            . '<label class="chk"><input type="checkbox" name="' . e($key) . '_remove" value="1"> Remove this image</label></div></div>';
    }
    $h .= '<div class="uprow"><span>Upload new:</span><input type="file" name="' . e($key) . '" accept="image/jpeg,image/png,image/webp,image/gif"></div>';
    $files = list_images($folder);
    if ($files) {
        $h .= '<div class="uprow"><span>Or choose one already uploaded:</span><select name="' . e($key) . '_existing"><option value="">None (keep as it is)</option>';
        foreach ($files as $f) $h .= '<option value="' . e($f) . '">' . e(basename($f)) . '</option>';
        $h .= '</select></div>';
    }
    return $h . '</div>';
}
