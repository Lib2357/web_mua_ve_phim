<?php
$dataPath = __DIR__ . '/data/site.json';
$siteData = [];

if (is_readable($dataPath)) {
    $decoded = json_decode(file_get_contents($dataPath), true);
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

function youtube_video_id($url)
{
    if (!$url) return '';
    if (preg_match('~youtu\.be/([^?&/]+)~', $url, $m)) return $m[1];
    if (preg_match('~v=([^?&/]+)~', $url, $m)) return $m[1];
    if (preg_match('~embed/([^?&/]+)~', $url, $m)) return $m[1];
    return '';
}

$movies = $siteData['movies'] ?? [];
$topLinks = $siteData['topLinks'] ?? [];
$navItems = $siteData['nav'] ?? [];
$movieId = $_GET['id'] ?? '';
$movie = null;

foreach ($movies as $item) {
    if (($item['id'] ?? '') === $movieId) {
        $movie = $item;
        break;
    }
}

if (!$movie) {
    $movie = $movies[0] ?? [];
}

$description = $movie['description'] ?? 'Nội dung phim đang được cập nhật.';
$showtimes = $movie['showtimes'] ?? [];
$scheduleDates = $movie['scheduleDates'] ?? [];
$showtimeGroups = $movie['showtimeGroups'] ?? [];
$scheduleByDate = $movie['scheduleByDate'] ?? [];
$defaultScheduleDates = $siteData['defaultScheduleDates'] ?? [];
$defaultShowtimeGroups = $siteData['defaultShowtimeGroups'] ?? [];
$scheduleDates = $scheduleDates ?: $defaultScheduleDates;
$showtimeGroups = $showtimeGroups ?: $defaultShowtimeGroups;
$activeDateIndex = 0;
foreach ($scheduleDates as $index => $date) {
    if (!empty($date['active'])) {
        $activeDateIndex = $index;
        break;
    }
}
$activeDateGroups = $scheduleByDate[$activeDateIndex]['groups'] ?? $showtimeGroups;
$scheduleByDate = $scheduleByDate ?: [
    [
        'label' => $scheduleDates[0]['label'] ?? '',
        'suffix' => $scheduleDates[0]['suffix'] ?? '',
        'active' => true,
        'groups' => $showtimeGroups,
    ],
];
$firstScheduleGroup = $activeDateGroups[0] ?? [];
$firstScheduleSlot = $firstScheduleGroup['slots'][0] ?? [];
$trailerUrl = $movie['trailer'] ?? 'https://www.youtube.com/embed/dQw4w9WgXcQ';
$trailerId = youtube_video_id($trailerUrl);
$trailerThumb = $trailerId ? "https://img.youtube.com/vi/{$trailerId}/hqdefault.jpg" : '';
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($movie['title'] ?? 'Chi tiết phim') ?> - Beta Cinemas</title>
    <link rel="stylesheet" href="<?= h(asset('assets/css/style.css')) ?>">
</head>
<body class="detail-shell">
    <div class="page-shell detail-page-shell">
        <div class="topbar">
            <div class="container topbar-inner">
                <div></div>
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
                <a class="brand" href="index.php">
                    <img class="brand-img" src="<?= h(asset('assets/img/beta-logo.png')) ?>" alt="Beta Cinemas">
                </a>
                <button class="location-pill" type="button">Beta Thái Nguyên <span class="caret">▾</span></button>
                <nav class="nav">
                    <?php foreach ($navItems as $item): ?>
                        <a href="<?= h($item['href'] ?? '#') ?>"><?= h($item['label'] ?? '') ?></a>
                    <?php endforeach; ?>
                </nav>
            </div>
        </header>

        <main class="detail-page">
            <div class="container detail-breadcrumb">Trang chủ &gt; <?= h($movie['title'] ?? '') ?></div>

            <section class="container detail-hero">
                <div class="detail-poster">
                    <img src="<?= h(asset($movie['poster'] ?? 'assets/img/poster-1.png')) ?>" alt="<?= h($movie['title'] ?? '') ?>">
                </div>

                <div class="detail-content">
                    <div class="detail-badge"><?= h($movie['label'] ?? '') ?></div>
                    <h1><?= h($movie['title'] ?? '') ?></h1>
                    <p class="detail-description"><?= h($description) ?></p>

                    <div class="detail-info">
                        <?php
                        $detailRows = $movie['details'] ?? [
                            ['label' => 'Đạo diễn', 'value' => $movie['director'] ?? 'Đang cập nhật'],
                            ['label' => 'Diễn viên', 'value' => $movie['cast'] ?? 'Đang cập nhật'],
                            ['label' => 'Thể loại', 'value' => $movie['genre'] ?? ''],
                            ['label' => 'Thời lượng', 'value' => (($movie['duration'] ?? '') !== '' ? ($movie['duration'] . ' phút') : 'Đang cập nhật')],
                            ['label' => 'Ngôn ngữ', 'value' => $movie['language'] ?? 'Tiếng Việt'],
                            ['label' => 'Ngày khởi chiếu', 'value' => $movie['releaseDate'] ?? '']
                        ];
                        ?>
                        <?php foreach ($detailRows as $row): ?>
                            <div><span><?= h($row['label'] ?? '') ?>:</span> <?= h($row['value'] ?? '') ?></div>
                        <?php endforeach; ?>
                    </div>

                    <div class="detail-actions">
                        <a class="buy-ticket" href="<?= h($movie['buyUrl'] ?? '#') ?>">
                            <span class="ticket-icon">✦</span>
                            MUA VÉ NGAY
                        </a>
                    </div>

                    <?php if ($scheduleDates || $showtimeGroups): ?>
                        <section class="detail-schedule">
                            <?php if ($scheduleDates): ?>
                                <ul class="nav nav-tabs tab-films schedule-dates" data-schedule-dates>
                                    <?php foreach ($scheduleDates as $date): ?>
                                        <li class="<?= !empty($date['active']) ? 'active' : '' ?>">
                                            <button
                                                type="button"
                                                class="schedule-date<?= !empty($date['active']) ? ' active' : '' ?>"
                                                data-schedule-date="<?= h(($date['label'] ?? '') . ($date['suffix'] ?? '')) ?>">
                                                <span class="schedule-date__day"><?= h($date['label'] ?? '') ?></span>
                                                <span class="schedule-date__suffix"><?= h($date['suffix'] ?? '') ?></span>
                                            </button>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>

                            <div class="schedule-panels" data-schedule-panels>
                                <?php foreach ($scheduleByDate as $dateIndex => $date): ?>
                                    <div class="schedule-panel<?= $dateIndex === $activeDateIndex ? ' active' : '' ?>" data-schedule-panel="<?= h(($date['label'] ?? '') . ($date['suffix'] ?? '')) ?>">
                                        <?php foreach (($date['groups'] ?? []) as $groupIndex => $group): ?>
                                            <div class="schedule-group">
                                                <h2><?= h($group['format'] ?? '') ?></h2>
                                                <div class="schedule-slots">
                                                    <?php foreach (($group['slots'] ?? []) as $slot): ?>
                                                        <button type="button" class="schedule-slot<?= !empty($slot['active']) ? ' active' : '' ?>" data-showtime
                                                            data-cinema="Beta Thái Nguyên"
                                                            data-date="<?= h(($date['label'] ?? '') . ($date['suffix'] ?? '')) ?>"
                                                            data-time="<?= h($slot['time'] ?? '') ?>">
                                                            <span class="schedule-slot__time"><?= h($slot['time'] ?? '') ?></span>
                                                            <span class="schedule-slot__seats"><?= h($slot['seats'] ?? '') ?></span>
                                                        </button>
                                                    <?php endforeach; ?>
                                                </div>
                                                <?php if (!empty($group['legend'])): ?>
                                                    <div class="schedule-legend"><?= h($group['legend']) ?></div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    <?php endif; ?>
                </div>
            </section>

            <section class="detail-trailer-section">
                <div class="container">
                    <div class="section-header section-header--trailer">
                        <ul class="nav nav-tabs tab-films">
                            <li class="active"><a class="tab active" href="javascript:void(0)"><h1 class="font-20 font-sm-15 font-xs-9">TRAILER</h1></a></li>
                        </ul>
                    </div>
                    <div class="trailer-frame trailer-frame--hero">
                        <?php if ($trailerThumb): ?>
                            <img class="trailer-frame__thumb" src="<?= h($trailerThumb) ?>" alt="Trailer thumbnail">
                        <?php endif; ?>
                        <iframe
                            src="<?= h($trailerUrl) ?>"
                            title="Trailer phim"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                        <div class="trailer-frame__overlay">
                            <div class="trailer-frame__play">▶</div>
                            <div class="trailer-frame__title"><?= h($movie['title'] ?? '') ?> Official Trailer</div>
                            <a class="trailer-frame__youtube" href="<?= h($movie['trailer'] ?? '#') ?>" target="_blank" rel="noreferrer">Xem trên YouTube</a>
                        </div>
                    </div>
                </div>
            </section>

            <?php if ($showtimes): ?>
                <section class="container detail-showtimes">
                    <h2>LỊCH CHIẾU</h2>
                    <div class="showtime-list">
                        <?php foreach ($showtimes as $slot): ?>
                            <article class="showtime-card" data-showtime
                                data-cinema="Beta Thái Nguyên"
                                data-date="<?= h($slot['date'] ?? '') ?>"
                                data-time="<?= h($slot['time'] ?? '') ?>">
                                <div class="showtime-date"><?= h($slot['date'] ?? '') ?></div>
                                <div class="showtime-format"><?= h($slot['format'] ?? '') ?></div>
                                <div class="showtime-time"><?= h($slot['time'] ?? '') ?></div>
                                <button type="button" class="showtime-seats showtime-seats-btn"><?= h($slot['seats'] ?? '') ?></button>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>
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

        <div class="booking-modal" id="bookingModal" aria-hidden="true">
            <div class="booking-modal__backdrop" data-close-modal></div>
            <div class="booking-modal__panel" role="dialog" aria-modal="true" aria-labelledby="bookingTitle">
                <button type="button" class="booking-modal__close" aria-label="Đóng" data-close-modal>&times;</button>
                <div class="booking-modal__header">
                    <h3 id="bookingTitle">BẠN ĐANG ĐẶT VÉ XEM PHIM</h3>
                </div>
                <div class="booking-modal__movie">
                    <?= h($movie['title'] ?? '') ?>
                </div>
                <div class="booking-modal__table">
                    <div class="booking-modal__row booking-modal__row--head">
                        <div>Rạp chiếu</div>
                        <div>Ngày chiếu</div>
                        <div>Giờ chiếu</div>
                    </div>
                        <div class="booking-modal__row">
                            <div data-modal-cinema>Beta Thái Nguyên</div>
                            <div data-modal-date><?= h(($scheduleDates[0]['label'] ?? '') . ($scheduleDates[0]['suffix'] ?? '')) ?></div>
                            <div data-modal-time><?= h($firstScheduleSlot['time'] ?? ($showtimes[0]['time'] ?? '')) ?></div>
                        </div>
                    </div>
                <div class="booking-modal__footer">
                    <a class="booking-modal__confirm" href="seat.php?id=<?= h($movie['id'] ?? '') ?>">ĐỒNG Ý</a>
                </div>
            </div>
        </div>
    </div>
    <script src="<?= h(asset('assets/js/detail.js')) ?>"></script>
</body>
</html>
