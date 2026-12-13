<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/layout.php';
$admin = require_login();
$nR = (int)q('SELECT COUNT(*) FROM restaurants WHERE active = 1')->fetchColumn();
$nP = (int)q('SELECT COUNT(*) FROM promotions WHERE active = 1')->fetchColumn();
$nA = (int)q("SELECT COUNT(*) FROM ads WHERE active = 1 AND ((slot='rotating') OR desktop <> '')")->fetchColumn();
$main = q("SELECT COUNT(*) FROM ads WHERE slot='main' AND active=1 AND desktop <> ''")->fetchColumn() > 0;
admin_header('Dashboard', 'index');
?>
<p class="lead">Welcome, <?= e($admin['username']) ?>. Everything you change here appears on the website straight away.</p>
<div class="stats">
  <a class="stat" href="restaurants.php"><b><?= $nR ?></b><span>Restaurants showing</span></a>
  <a class="stat red" href="promotions.php"><b><?= $nP ?></b><span>Ramadan Promotions showing</span></a>
  <a class="stat dark" href="ads.php"><b><?= $nA ?></b><span>Active ad banners</span></a>
</div>
<div class="card"><h2>What would you like to do?</h2>
<div class="actions">
  <a class="btn" href="restaurants.php?new=1">+ Add a restaurant</a>
  <a class="btn red" href="promotions.php?new=1">+ Add a Ramadan Promotion</a>
  <a class="btn dark" href="ads.php">Manage ad banners</a>
  <a class="btn ghost" href="settings.php">Contact details &amp; settings</a>
</div></div>
<div class="card"><h2>Ad slot status</h2>
<ul class="check">
  <li class="<?= $main ? 'done' : '' ?>">Main Sponsor banner (MVR 20,000): <?= $main ? 'live' : 'empty, showing "Advertise here"' ?></li>
  <li class="<?= $nP ? 'done' : '' ?>">Ramadan Promotions (MVR 500 each): <?= $nP ? $nP . ' showing' : 'none yet' ?></li>
  <li class="<?= $nR ? 'done' : '' ?>">Restaurants listed: <?= $nR ?: 'none yet' ?></li>
</ul></div>
<?php admin_footer();
