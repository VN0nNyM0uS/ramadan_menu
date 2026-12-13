<?php
function admin_header(string $title, string $active = ''): void {
    $nav = [
        'index' => ['index.php', 'Dashboard'],
        'restaurants' => ['restaurants.php', 'Restaurants'],
        'promotions' => ['promotions.php', 'Ramadan Promotions'],
        'ads' => ['ads.php', 'Ad Slots'],
        'settings' => ['settings.php', 'Site Settings'],
        'password' => ['password.php', 'Change Password'],
    ];
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<title>' . e($title) . ' | Roadha Admin</title><meta name="robots" content="noindex,nofollow">'
        . '<link rel="icon" href="../images/brand/favicon.png"><link rel="stylesheet" href="admin.css"></head><body>';
    echo '<header class="top"><a class="logo" href="index.php"><img src="../images/brand/roadha-logo-white.png" alt="Roadha.online"></a>'
        . '<button class="burger" type="button" aria-label="Menu" onclick="document.body.classList.toggle(\'navopen\')">&#9776;</button></header>';
    echo '<div class="shell"><nav class="side">';
    foreach ($nav as $k => [$href, $label]) echo '<a href="' . $href . '"' . ($k === $active ? ' class="on"' : '') . '>' . e($label) . '</a>';
    echo '<hr><a href="../index.html" target="_blank" rel="noopener">View website &#8599;</a>'
        . '<form method="post" action="logout.php">' . csrf_field() . '<button class="linkbtn" type="submit">Log out</button></form></nav>';
    echo '<main class="main"><h1>' . e($title) . '</h1>';
    foreach (flash() as [$t, $m]) echo '<div class="alert ' . ($t === 'err' ? 'err' : 'ok') . '">' . e($m) . '</div>';
}
function admin_footer(): void {
    echo '</main></div><script src="admin.js"></script></body></html>';
}
