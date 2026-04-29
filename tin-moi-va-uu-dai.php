<?php
$dataPath = __DIR__ . '/data/site.json';
$siteData = is_readable($dataPath) ? json_decode(file_get_contents($dataPath), true) : [];
function h($value){ return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function asset($path){ return './' . ltrim($path, '/'); }
$navItems = $siteData['nav'] ?? [];
$topLinks = $siteData['topLinks'] ?? [];
$footer = $siteData['footer'] ?? [];
?>
<!doctype html>
<html lang="vi">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Tin mới và ưu đãi - Beta Cinemas</title><link rel="stylesheet" href="<?= h(asset('assets/css/style.css')) ?>"></head>
<body>
<div class="page-shell">
  <div class="topbar"><div class="container topbar-inner"><div></div><div class="topbar-links"><?php foreach ($topLinks as $i => $link): ?><a href="<?= h($link['href'] ?? '#') ?>"><?= h($link['label'] ?? '') ?></a><?php if ($i < count($topLinks) - 1): ?><span>|</span><?php endif; ?><?php endforeach; ?><span class="flag">🇬🇧</span></div></div></div>
  <header class="header"><div class="container header-inner"><a class="brand" href="index.php"><img class="brand-img" src="<?= h(asset('assets/img/beta-logo.png')) ?>" alt="Beta Cinemas"></a><button class="location-pill" type="button">Beta Thái Nguyên <span class="caret">▾</span></button><nav class="nav"><?php foreach ($navItems as $item): ?><a href="<?= h($item['href'] ?? '#') ?>"><?= h($item['label'] ?? '') ?></a><?php endforeach; ?></nav></div></header>
  <main class="container info-page"><h1>TIN MỚI VÀ ƯU ĐÃI</h1><div class="info-card"><p>Các bài viết khuyến mãi và tin tức được đồng bộ từ mirror Beta Cinemas.</p><div class="movie-grid phim-grid"><?php foreach (array_slice(($siteData['hero'] ?? []), 0, 4) as $slide): ?><article class="movie-card movie-card--phim"><a class="poster-wrap" href="#"><img src="<?= h(asset($slide['image'] ?? 'assets/img/banner-1.jpg')) ?>" alt="<?= h($slide['title'] ?? '') ?>"></a><h3><?= h($slide['title'] ?? '') ?></h3><p><?= h($slide['subtitle'] ?? '') ?></p></article><?php endforeach; ?></div></div></main>
  <footer class="footer"><div class="container footer-inner"><div class="footer-brand"><div class="brand brand-footer"><div class="brand-mark">beta</div><div class="brand-text">cinemas</div></div></div><div class="footer-column"><h4><?= h($footer['cinemasTitle'] ?? 'CỤM RẠP BETA') ?></h4></div><div class="footer-column"><h4><?= h($footer['contactTitle'] ?? 'LIÊN HỆ') ?></h4></div></div></footer>
</div>
</body>
</html>
