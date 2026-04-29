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

$movies = $siteData['movies'] ?? [];
$topLinks = $siteData['topLinks'] ?? [];
$navItems = $siteData['nav'] ?? [];
$footer = $siteData['footer'] ?? [];
$movieId = $_GET['f'] ?? ($_GET['id'] ?? '');
$movie = $movies[0] ?? [];

foreach ($movies as $item) {
    if (($item['id'] ?? '') === $movieId) {
        $movie = $item;
        break;
    }
}

$showtime = [
    'cinema' => 'Beta Thái Nguyên',
    'date' => '30/04/2026',
    'time' => '08:45',
    'room' => '2D Phụ đề',
];

if (!empty($movie['showtimes'][0])) {
    $showtime['date'] = preg_replace('/\s.+$/', '', (string) ($movie['showtimes'][0]['date'] ?? $showtime['date']));
    $showtime['time'] = $movie['showtimes'][0]['time'] ?? $showtime['time'];
    $showtime['room'] = $movie['showtimes'][0]['format'] ?? $showtime['room'];
}

$rows = ['J', 'I', 'H', 'G', 'F', 'E', 'D'];
$cols = [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16];
$taken = ['G9', 'G10', 'J1', 'J2', 'I1', 'I2', 'H1', 'H2', 'F15', 'F16', 'E15', 'E16', 'D15', 'D16'];
$selectedSeatsSeed = ['G9', 'G10'];
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chọn ghế - <?= h($movie['title'] ?? 'Beta Cinemas') ?></title>
    <link rel="stylesheet" href="<?= h(asset('assets/css/style.css')) ?>">
</head>
<body>
    <div class="seat-page">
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

        <main class="container seat-layout">
            <div class="seat-breadcrumb">Trang chủ &gt; Đặt vé &gt; <?= h($movie['title'] ?? '') ?></div>

            <section class="seat-panel seat-panel--left">
                <div class="seat-warning">Theo quy định của cục điện ảnh, phim này không dành cho khán giả dưới 16 tuổi.</div>

                <div class="seat-legend seat-legend--top">
                    <span><i class="seat-box is-available"></i> Ghế trống</span>
                    <span><i class="seat-box is-selected"></i> Ghế đang chọn</span>
                    <span><i class="seat-box is-hold"></i> Ghế đang giữ</span>
                    <span><i class="seat-box is-unavailable"></i> Ghế đã bán</span>
                    <span><i class="seat-box is-booked"></i> Ghế đặt trước</span>
                </div>

                <div class="seat-summary">
                    <div class="seat-summary__poster">
                        <img src="<?= h(asset($movie['poster'] ?? 'assets/img/poster-1.png')) ?>" alt="<?= h($movie['title'] ?? '') ?>">
                    </div>
                    <div class="seat-summary__info">
                        <h1><?= h($movie['title'] ?? '') ?></h1>
                        <p class="seat-summary__format"><?= h($showtime['room']) ?></p>
                        <p><strong>Thể loại:</strong> <?= h($movie['genre'] ?? '') ?></p>
                        <p><strong>Thời lượng:</strong> <?= h($movie['duration'] ?? '') ?> phút</p>
                    </div>
                </div>

                <div class="screen">MÀN HÌNH CHIẾU</div>

                <div class="seat-map" id="seatMap">
                    <?php foreach ($rows as $row): ?>
                        <div class="seat-row">
                            <div class="row-label"><?= h($row) ?></div>
                            <div class="seat-grid">
                                <?php foreach ($cols as $col):
                                    $code = $row . $col;
                                    $status = in_array($code, $taken, true) ? 'taken' : 'available';
                                ?>
                                    <button
                                        type="button"
                                        class="seat <?= $status === 'taken' ? 'is-taken' : 'is-available' ?>"
                                        data-seat="<?= h($code) ?>"
                                        data-status="<?= h($status) ?>"
                                        aria-pressed="false"
                                        <?= $status === 'taken' ? 'disabled' : '' ?>>
                                        <?= h($col) ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <aside class="seat-panel seat-panel--right">
                <div class="order-card">
                    <div class="order-card__top">
                        <div class="order-card__poster">
                            <img src="<?= h(asset($movie['poster'] ?? 'assets/img/poster-1.png')) ?>" alt="<?= h($movie['title'] ?? '') ?>">
                        </div>
                        <div class="order-card__head">
                            <h2><?= h($movie['title'] ?? '') ?></h2>
                            <div class="order-card__room"><?= h($showtime['room']) ?></div>
                        </div>
                    </div>

                    <div class="order-info-list">
                        <div><span>Thể loại</span><strong><?= h($movie['genre'] ?? '') ?></strong></div>
                        <div><span>Thời lượng</span><strong><?= h($movie['duration'] ?? '') ?> phút</strong></div>
                        <div><span>Rạp chiếu</span><strong><?= h($showtime['cinema']) ?></strong></div>
                        <div><span>Ngày chiếu</span><strong><?= h($showtime['date']) ?></strong></div>
                        <div><span>Giờ chiếu</span><strong><?= h($showtime['time']) ?></strong></div>
                        <div><span>Ghế ngồi</span><strong id="selectedSeatsSummary">Chưa chọn ghế</strong></div>
                    </div>

                    <div class="order-selected">
                        <div>Ghế đã chọn</div>
                        <strong id="selectedSeats">Chưa chọn ghế</strong>
                    </div>

                    <div class="order-total">
                        <span>Tổng tiền</span>
                        <strong id="seatTotal">0 đ</strong>
                    </div>

                    <button
                        class="order-btn"
                        type="button"
                        id="continueToPayment"
                        data-payment-url="gia-ve.php"
                        data-movie-id="<?= h($movie['id'] ?? '') ?>"
                        data-movie-title="<?= h($movie['title'] ?? '') ?>"
                        data-cinema="<?= h($showtime['cinema']) ?>"
                        data-date="<?= h($showtime['date']) ?>"
                        data-time="<?= h($showtime['time']) ?>"
                        data-room="<?= h($showtime['room']) ?>">
                        TIẾP TỤC
                    </button>
                </div>
            </aside>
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

    <script src="<?= h(asset('assets/js/seat.js')) ?>"></script>
</body>
</html>

