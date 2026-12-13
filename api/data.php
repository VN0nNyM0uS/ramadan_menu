<?php
/* Turns the database into the data the website pages use. No need to edit. */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
header('Content-Type: application/javascript; charset=utf-8');
header('Cache-Control: no-store, max-age=0');
header('X-Content-Type-Options: nosniff');

function js($v): string { return json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); }

try {
    $s = settings();
    $site = [
        'name' => 'Roadha.online',
        'tagline' => "The Maldives' Ramadan Digital Destination.",
        'email' => $s['email'] ?? '', 'phone' => $s['phone'] ?? '', 'whatsapp' => $s['whatsapp'] ?? '',
        'facebook' => $s['facebook'] ?? '', 'instagram' => $s['instagram'] ?? '', 'tiktok' => $s['tiktok'] ?? '',
        'heroTitle' => $s['heroTitle'] ?? 'Ramadan Mubarak', 'heroSubtitle' => $s['heroSubtitle'] ?? '',
        'areas' => areas_list(),
        'promotionPrice' => $s['promotionPrice'] ?? 'MVR 500 per promotion',
        'rotationSeconds' => max(3, (int)($s['rotationSeconds'] ?? 20)),
        'showEmptySlots' => ($s['showEmptySlots'] ?? '1') === '1',
    ];

    $restaurants = [];
    foreach (q('SELECT * FROM restaurants WHERE active = 1 ORDER BY sort_order, name')->fetchAll() as $r) {
        $offers = q('SELECT title, details, price FROM offers WHERE restaurant_id = ? ORDER BY sort_order, id', [$r['id']])->fetchAll();
        $gallery = array_column(q('SELECT image FROM gallery WHERE restaurant_id = ? ORDER BY sort_order, id', [$r['id']])->fetchAll(), 'image');
        $restaurants[] = [
            'id' => $r['slug'], 'name' => $r['name'], 'area' => $r['area'], 'photo' => $r['photo'], 'gallery' => $gallery,
            'tags' => array_values(array_filter(explode(',', (string)$r['tags']))), 'summary' => $r['summary'], 'address' => $r['address'],
            'phone' => $r['phone'], 'whatsapp' => $r['whatsapp'], 'offers' => $offers,
            'sponsor' => ['image' => $r['sponsor_image'], 'link' => $r['sponsor_link'], 'alt' => $r['sponsor_alt']],
        ];
    }

    $promos = [];
    foreach (q('SELECT * FROM promotions WHERE active = 1 ORDER BY sort_order, id DESC')->fetchAll() as $p) {
        $promos[] = ['id' => 'p' . $p['id'], 'business' => $p['business'], 'title' => $p['title'], 'details' => $p['details'],
            'image' => $p['image'], 'link' => $p['link'], 'button' => $p['button'] ?: 'View promotion', 'until' => $p['until_text']];
    }

    $ads = ['mainSponsor' => ['desktop' => '', 'mobile' => '', 'link' => '', 'alt' => 'Main Sponsor'],
            'restaurantPage' => ['image' => '', 'link' => '', 'alt' => 'Restaurant Page Sponsor'], 'rotating' => []];
    foreach (q('SELECT * FROM ads WHERE active = 1 ORDER BY sort_order, id')->fetchAll() as $a) {
        if ($a['slot'] === 'main') $ads['mainSponsor'] = ['desktop' => $a['desktop'], 'mobile' => $a['mobile'], 'link' => $a['link'], 'alt' => $a['alt'] ?: 'Main Sponsor'];
        elseif ($a['slot'] === 'restaurant') $ads['restaurantPage'] = ['image' => $a['desktop'], 'link' => $a['link'], 'alt' => $a['alt'] ?: 'Restaurant Page Sponsor'];
        elseif ($a['slot'] === 'rotating') $ads['rotating'][] = ['desktop' => $a['desktop'], 'mobile' => $a['mobile'], 'link' => $a['link'], 'alt' => $a['alt'] ?: 'Sponsor'];
    }

    echo 'window.SITE=' . js($site) . ";\nwindow.ADS=" . js($ads) . ";\nwindow.RESTAURANTS=" . js($restaurants) . ";\nwindow.PROMOTIONS=" . js($promos) . ";\n";
} catch (Throwable $e) {
    echo "window.SITE={showEmptySlots:false,areas:[]};window.ADS={};window.RESTAURANTS=[];window.PROMOTIONS=[];\nconsole.error('Roadha data could not be loaded. Check includes/config.php');\n";
}
