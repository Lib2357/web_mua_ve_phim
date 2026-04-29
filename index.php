<?php
$dataPath = __DIR__ . '/data/site.json';
$siteData = [];

if (is_readable($dataPath)) {
    $json = file_get_contents($dataPath);
    $decoded = json_decode($json, true);
    if (is_array($decoded)) {
        $siteData = $decoded;
    }
}

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function asset($path)
{
    return './' . ltrim($path, '/');
}

$navItems = $siteData['nav'] ?? [];
$slides = $siteData['hero'] ?? [];
$movieTabs = $siteData['movieTabs'] ?? [];
$movies = $siteData['movies'] ?? [];
$footer = $siteData['footer'] ?? [];
$topLinks = $siteData['topLinks'] ?? [];
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beta Cinemas - Mua vé xem phim</title>
    <link rel="stylesheet" href="<?= h(asset('assets/css/style.css')) ?>">
</head>
<body>
    <div class="page-shell home-page">
        <div class="topbar">
            <div class="container topbar-inner">
                <div class="topbar-spacer"></div>
                <div class="topbar-links">
                    <?php foreach ($topLinks as $i => $link): ?>
                        <a href="<?= h($link['href'] ?? '#') ?>"><?= h($link['label'] ?? '') ?></a>
                        <?php if ($i < count($topLinks) - 1): ?><span>|</span><?php endif; ?>
                    <?php endforeach; ?>
                    <span class="flag">🇬🇧</span>
                </div>
            </div>
        </div>

        <header class="header">
            <div class="container header-inner">
                <a class="brand" href="#">
                    <img class="brand-img" src="<?= h(asset('assets/img/beta-logo.png')) ?>" alt="Beta Cinemas">
                </a>

                <button class="location-pill" type="button">
                    Beta Thái Nguyên <span class="caret">▾</span>
                </button>

                <nav class="nav">
                    <?php foreach ($navItems as $item): ?>
                        <a href="<?= h($item['href'] ?? '#') ?>"><?= h($item['label'] ?? '') ?></a>
                    <?php endforeach; ?>
                </nav>
            </div>
        </header>

        <main>
            <section class="hero">
                <div class="container hero-frame">
                    <button class="carousel-arrow left" type="button" aria-label="Trước">‹</button>
                    <div class="hero-slider" data-slider>
                        <?php foreach ($slides as $i => $slide): ?>
                            <article class="hero-slide<?= $i === 0 ? ' active' : '' ?>">
                                <img src="<?= h(asset($slide['image'])) ?>" alt="<?= h($slide['title'] ?? 'Banner') ?>">
                                <div class="hero-copy">
                                    <h1><?= h($slide['title'] ?? '') ?></h1>
                                    <p><?= h($slide['subtitle'] ?? '') ?></p>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <button class="carousel-arrow right" type="button" aria-label="Sau">›</button>
                </div>
                <div class="hero-meta container">
                    <div class="hero-logo">beta cinemas</div>
                    <div class="hero-dots" aria-hidden="true">
                        <?php foreach ($slides as $i => $_): ?>
                            <span class="<?= $i === 0 ? 'active' : '' ?>"></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="hero-social">
                        <a href="#">betacinemas.vn</a>
                        <a href="#">/betacinemas</a>
                    </div>
                </div>
            </section>

            <section class="movies-section">
                <div class="container">
                    <div class="section-header">
                        <ul class="nav nav-tabs tab-films" role="tablist" aria-label="Danh sách phim">
                            <?php foreach ($movieTabs as $tab): ?>
                                <li class="<?= !empty($tab['active']) ? 'active' : '' ?>">
                                    <button class="tab<?= !empty($tab['active']) ? ' active' : '' ?>" type="button" data-tab="<?= h($tab['id'] ?? '') ?>">
                                        <h1 class="font-20 font-sm-15 font-xs-9"><?= h($tab['label'] ?? '') ?></h1>
                                    </button>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="movie-grid" data-movie-grid>
                        <?php foreach ($movies as $movie): ?>
                            <article class="movie-card" data-section="<?= h($movie['section'] ?? 'now-showing') ?>">
                                <a class="poster-wrap" href="<?= h($movie['buyUrl'] ?? '#') ?>">
                                    <img src="<?= h(asset($movie['poster'])) ?>" alt="<?= h($movie['title'] ?? '') ?>">
                                    <?php if (!empty($movie['tag'])): ?>
                                        <span class="movie-tag"><?= h($movie['tag']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($movie['label'])): ?>
                                        <span class="age-badge"><?= h($movie['label']) ?></span>
                                    <?php endif; ?>
                                </a>
                                <h3><a href="<?= h($movie['buyUrl'] ?? '#') ?>"><?= h($movie['title'] ?? '') ?></a></h3>
                                <p><strong>Thể loại:</strong> <?= h($movie['genre'] ?? '') ?></p>
                                <p><strong>Thời lượng:</strong> <?= h($movie['duration'] ?? '') ?> phút</p>
                                <a class="buy-ticket" href="<?= h($movie['buyUrl'] ?? '#') ?>">
                                    <span class="ticket-icon">✦</span>
                                    MUA VÉ
                                </a>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        </main>

        <footer class="footer">
            <div class="container footer-inner">
                <div class="footer-brand">
                    <div class="brand brand-footer">
                        <div class="brand-mark">beta</div>
                        <div class="brand-text">cinemas</div>
                    </div>
                    <ul>
                        <?php foreach (($footer['links'] ?? []) as $link): ?>
                            <li><a href="<?= h($link['href'] ?? '#') ?>"><?= h($link['label'] ?? '') ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="footer-column">
                    <h4><?= h($footer['cinemasTitle'] ?? 'CỤM RẠP BETA') ?></h4>
                    <ul>
                        <?php foreach (($footer['cinemas'] ?? []) as $item): ?>
                            <li><?= h($item) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="footer-column">
                    <h4><?= h($footer['contactTitle'] ?? 'LIÊN HỆ') ?></h4>
                    <p><strong><?= h($footer['companyName'] ?? '') ?></strong></p>
                    <p><?= h($footer['companyInfo'] ?? '') ?></p>
                    <p><?= h($footer['address'] ?? '') ?></p>
                    <p><strong><?= h($footer['supportLabel'] ?? '') ?></strong></p>
                    <p><?= h($footer['hotline'] ?? '') ?></p>
                    <p><?= h($footer['email'] ?? '') ?></p>
                </div>
            </div>
        </footer>
    </div>

    <script src="<?= h(asset('assets/js/main.js')) ?>"></script>
</body>
</html>
