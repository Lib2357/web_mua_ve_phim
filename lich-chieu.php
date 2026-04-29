<?php
$dataPath = __DIR__ . '/data/site.json';
$siteData = is_readable($dataPath) ? json_decode(file_get_contents($dataPath), true) : [];

function h($value){ return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function asset($path){ return './' . ltrim($path, '/'); }

$navItems = $siteData['nav'] ?? [];
$topLinks = $siteData['topLinks'] ?? [];
$footer = $siteData['footer'] ?? [];
$movies = $siteData['movies'] ?? [];
$selectedCinema = 'Beta Thái Nguyên';

$topScheduleDates = $siteData['defaultScheduleDates'] ?? [];
foreach ($movies as $movie) {
    if (!empty($movie['scheduleDates'])) {
        $topScheduleDates = $movie['scheduleDates'];
        break;
    }
}

$scheduleMovies = [];
foreach ($movies as $movie) {
    $scheduleDates = $movie['scheduleDates'] ?? $siteData['defaultScheduleDates'] ?? [];
    $scheduleByDate = $movie['scheduleByDate'] ?? [];
    $selectedDate = '';

    foreach ($scheduleDates as $date) {
        if (!empty($date['active'])) {
            $selectedDate = trim(($date['label'] ?? '') . ($date['suffix'] ?? ''));
            break;
        }
    }
    if ($selectedDate === '' && !empty($scheduleDates)) {
        $selectedDate = trim(($scheduleDates[0]['label'] ?? '') . ($scheduleDates[0]['suffix'] ?? ''));
    }

    $activeGroups = $movie['showtimeGroups'] ?? ($siteData['defaultShowtimeGroups'] ?? []);
    foreach ($scheduleByDate as $date) {
        $key = trim(($date['label'] ?? '') . ($date['suffix'] ?? ''));
        if ($key === $selectedDate) {
            $activeGroups = $date['groups'] ?? $activeGroups;
            break;
        }
    }

    $scheduleMovies[] = [
        'movie' => $movie,
        'activeGroups' => $activeGroups,
    ];
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lịch chiếu - Beta Cinemas</title>
  <link rel="stylesheet" href="<?= h(asset('assets/css/style.css')) ?>">
</head>
<body>
  <div class="page-shell schedule-page-shell">
    <div class="topbar">
      <div class="container topbar-inner">
        <div></div>
        <div class="topbar-links">
          <?php foreach ($topLinks as $i => $link): ?>
            <a href="<?= h($link['href'] ?? '#') ?>"><?= h($link['label'] ?? '') ?></a>
            <?php if ($i < count($topLinks) - 1): ?><span>|</span><?php endif; ?>
          <?php endforeach; ?>
          <span class="flag">GB</span>
        </div>
      </div>
    </div>

    <header class="header">
      <div class="container header-inner">
        <a class="brand" href="index.php"><img class="brand-img" src="<?= h(asset('assets/img/beta-logo.png')) ?>" alt="Beta Cinemas"></a>
        <button class="location-pill" type="button">Beta Thái Nguyên <span class="caret">▾</span></button>
        <nav class="nav">
          <?php foreach ($navItems as $item): ?>
            <a href="<?= h($item['href'] ?? '#') ?>"><?= h($item['label'] ?? '') ?></a>
          <?php endforeach; ?>
        </nav>
      </div>
    </header>

    <main>
      <section class="container schedule-page schedule-page--compact">
        <div class="section-header section-header--phim schedule-datebar schedule-datebar--top">
          <?php foreach ($topScheduleDates as $date): ?>
            <button type="button" class="schedule-date <?= !empty($date['active']) ? 'active' : '' ?>">
              <span class="schedule-date__day"><?= h($date['label'] ?? '') ?></span>
              <span class="schedule-date__suffix"><?= h($date['suffix'] ?? '') ?></span>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="schedule-list">
          <?php foreach ($scheduleMovies as $index => $entry): ?>
            <?php $movie = $entry['movie']; ?>
            <article class="schedule-feature<?= $index === 0 ? ' schedule-feature--hero' : '' ?>">
              <div class="schedule-feature__poster<?= $index === 0 ? ' schedule-feature__poster--hero' : '' ?>">
                <img src="<?= h(asset($movie['poster'] ?? 'assets/img/poster-1.png')) ?>" alt="<?= h($movie['title'] ?? '') ?>">
              </div>
              <div class="schedule-feature__content">
                <h1><?= h($movie['title'] ?? '') ?></h1>
                <div class="schedule-feature__meta">
                  <span><?= h($movie['genre'] ?? '') ?></span>
                  <span><?= h($movie['duration'] ?? '') ?> phút</span>
                </div>
                <div class="schedule-legend">
                  <span class="schedule-legend__box"></span>
                  Suất chiếu muộn từ 22h00
                </div>
                <?php foreach (($entry['activeGroups'] ?? []) as $group): ?>
                  <div class="schedule-group">
                    <div class="schedule-group__title"><?= h($group['format'] ?? '') ?></div>
                    <div class="schedule-slot-grid">
                      <?php foreach (($group['slots'] ?? []) as $slot): ?>
                        <a class="schedule-slot<?= !empty($slot['active']) ? ' active' : '' ?>" href="<?= h($movie['buyUrl'] ?? '#') ?>">
                          <span class="schedule-slot__time"><?= h($slot['time'] ?? '') ?></span>
                          <span class="schedule-slot__seats"><?= h($slot['seats'] ?? '') ?></span>
                        </a>
                      <?php endforeach; ?>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    </main>

    <script>
      (() => {
        const dateButtons = Array.from(document.querySelectorAll('.schedule-date'));
        if (!dateButtons.length) return;

        dateButtons.forEach((button) => {
          button.addEventListener('click', () => {
            dateButtons.forEach((item) => item.classList.remove('active'));
            button.classList.add('active');
          });
        });
      })();
    </script>

    <footer class="footer">
      <div class="container footer-inner">
        <div class="footer-brand">
          <div class="brand brand-footer"><img class="brand-img" src="<?= h(asset('assets/img/beta-logo-white.png')) ?>" alt="Beta Cinemas"></div>
          <ul>
            <?php foreach (($footer['links'] ?? []) as $link): ?>
              <li><a href="<?= h($link['href'] ?? '#') ?>"><?= h($link['label'] ?? '') ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="footer-column">
          <h4><?= h($footer['cinemasTitle'] ?? 'CỤM RẠP BETA') ?></h4>
          <ul>
            <?php foreach (($footer['cinemas'] ?? []) as $item): ?><li><?= h($item) ?></li><?php endforeach; ?>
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
</body>
</html>
