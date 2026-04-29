<?php
$dataPath = __DIR__ . '/data/site.json';
$siteData = is_readable($dataPath) ? json_decode(file_get_contents($dataPath), true) : [];

function h($value){ return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function asset($path){ return './' . ltrim($path, '/'); }

$navItems = $siteData['nav'] ?? [];
$topLinks = $siteData['topLinks'] ?? [];
$footer = $siteData['footer'] ?? [];
$movies = $siteData['movies'] ?? [];

$movieId = $_GET['f'] ?? '';
$movie = $movies[0] ?? [];
foreach ($movies as $item) {
    if (($item['id'] ?? '') === $movieId) {
        $movie = $item;
        break;
    }
}

$seats = array_filter(array_map('trim', explode(',', (string) ($_GET['seats'] ?? ''))));
$cinema = $_GET['cinema'] ?? 'Beta Thái Nguyên';
$date = $_GET['date'] ?? '30/04/2026';
$time = $_GET['time'] ?? '10:45';
$room = $_GET['room'] ?? '2D Phụ đề';
$pricePerSeat = 85000;
$total = count($seats) * $pricePerSeat;
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Thanh toán - Beta Cinemas</title>
  <link rel="stylesheet" href="<?= h(asset('assets/css/style.css')) ?>">
</head>
<body>
  <div class="page-shell payment-page">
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
        <button class="location-pill" type="button"><?= h($cinema) ?> <span class="caret">▾</span></button>
        <nav class="nav">
          <?php foreach ($navItems as $item): ?>
            <a href="<?= h($item['href'] ?? '#') ?>"><?= h($item['label'] ?? '') ?></a>
          <?php endforeach; ?>
        </nav>
      </div>
    </header>

    <main class="container payment-layout">
      <div class="payment-main">
        <div class="payment-breadcrumb">Trang chủ &gt; Đặt vé &gt; <?= h($movie['title'] ?? '') ?></div>

        <div class="payment-warning">Theo quy định của cục điện ảnh, phim này không dành cho khán giả dưới 13 tuổi.</div>

        <section class="payment-card">
          <h2 class="payment-title">THÔNG TIN THANH TOÁN</h2>
          <div class="payment-user">
            <div>
              <span>Họ Tên:</span>
              <strong>Phạm Hùng</strong>
            </div>
            <div>
              <span>Số điện thoại:</span>
              <strong>Đang cập nhật</strong>
            </div>
            <div>
              <span>Email:</span>
              <strong>hungpham3203@gmail.com</strong>
            </div>
          </div>

          <div class="payment-ticket-row">
            <div class="payment-ticket-name">GHẾ VIP</div>
            <div class="payment-ticket-unit"><?= count($seats) ?> x <?= number_format($pricePerSeat, 0, ',', '.') ?></div>
            <div class="payment-ticket-total">= <?= number_format($total, 0, ',', '.') ?> vnđ</div>
          </div>
        </section>

        <section class="payment-card">
          <h2 class="payment-title">COMBO ƯU ĐÃI</h2>
          <div class="payment-combos">
            <div class="payment-combo-row">
              <div class="payment-combo-thumb thumb-a"></div>
              <div class="payment-combo-name">Combo See Mê - Ice Cream</div>
              <div class="payment-combo-desc">TIẾT KIỆM 56K!!! Sở hữu ngay: 1 Ly Ice Cream kèm nước + 1 Bắp (69oz)</div>
              <div class="payment-combo-qty">0</div>
              <div class="payment-combo-btn">+</div>
              <div class="payment-combo-btn minus">−</div>
            </div>
            <div class="payment-combo-row">
              <div class="payment-combo-thumb thumb-b"></div>
              <div class="payment-combo-name">Beta Combo 69oz</div>
              <div class="payment-combo-desc">TIẾT KIỆM 28K!!! Gồm: 1 Bắp (69oz) + 1 Nước có gas (22oz)</div>
              <div class="payment-combo-qty">0</div>
              <div class="payment-combo-btn">+</div>
              <div class="payment-combo-btn minus">−</div>
            </div>
            <div class="payment-combo-row">
              <div class="payment-combo-thumb thumb-c"></div>
              <div class="payment-combo-name">Combo See Mê - Xương Rồng</div>
              <div class="payment-combo-desc">TIẾT KIỆM 56K!!! Sở hữu ngay: 1 Ly Xương Rồng kèm nước + 1 Bắp (69oz)</div>
              <div class="payment-combo-qty">0</div>
              <div class="payment-combo-btn">+</div>
              <div class="payment-combo-btn minus">−</div>
            </div>
          </div>
        </section>

        <section class="payment-card">
          <h2 class="payment-title">GIẢM GIÁ</h2>
          <div class="payment-link">Beta Voucher <em>(Nhấn vào đây để xem danh sách voucher của bạn)</em></div>
          <div class="payment-link">Điểm Beta <em>(Nhấn vào đây để xem điểm tích lũy của bạn)</em></div>
        </section>

        <section class="payment-card">
          <h2 class="payment-title">CHỌN THẺ THANH TOÁN</h2>
          <div class="payment-methods">
            <label><input type="radio" name="method" checked> Thẻ nội địa</label>
            <label><input type="radio" name="method"> Thẻ quốc tế</label>
            <label><input type="radio" name="method"> Ví ShopeePay</label>
            <label><input type="radio" name="method"> Ví MoMo</label>
            <label><input type="radio" name="method"> Ví ZaloPay</label>
            <label><input type="radio" name="method"> Mã QR</label>
          </div>
          <div class="payment-note-box">
            <div>
              <p>* Bạn vui lòng kiểm tra thông tin đầy đủ trước khi qua bước tiếp theo.</p>
              <p>* Vé đã hoàn thành thanh toán sẽ không được hoàn trả dưới mọi hình thức.</p>
            </div>
            <div class="payment-countdown">
              <span>Thời gian còn lại</span>
              <strong>8:01</strong>
            </div>
          </div>
        </section>
      </div>

      <aside class="payment-sidebar">
        <div class="payment-sidebar__card">
          <div class="payment-poster">
            <img src="<?= h(asset($movie['poster'] ?? 'assets/img/poster-1.png')) ?>" alt="<?= h($movie['title'] ?? '') ?>">
          </div>
          <h3><?= h($movie['title'] ?? '') ?></h3>
          <div class="payment-format"><?= h($room) ?></div>
          <dl class="payment-detail-list">
            <div><dt>Thể loại</dt><dd><?= h($movie['genre'] ?? '') ?></dd></div>
            <div><dt>Thời lượng</dt><dd><?= h($movie['duration'] ?? '') ?> phút</dd></div>
            <div><dt>Rạp chiếu</dt><dd><?= h($cinema) ?></dd></div>
            <div><dt>Ngày chiếu</dt><dd><?= h($date) ?></dd></div>
            <div><dt>Giờ chiếu</dt><dd><?= h($time) ?></dd></div>
            <div><dt>Ghế ngồi</dt><dd><?= $seats ? h(implode(', ', $seats)) : 'Chưa chọn' ?></dd></div>
          </dl>
          <div class="payment-actions">
            <a class="payment-back" href="seat.php?id=<?= h($movie['id'] ?? '') ?>">QUAY LẠI</a>
            <button class="payment-continue" type="button" id="openTerms">TIẾP TỤC</button>
          </div>
        </div>
      </aside>
    </main>

    <div class="terms-modal" id="termsModal" aria-hidden="true">
      <div class="terms-modal__backdrop" data-close-terms></div>
      <div class="terms-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="termsTitle">
        <div class="terms-modal__header">
          <h2 id="termsTitle">ĐIỀU KHOẢN THANH TOÁN</h2>
          <button type="button" class="terms-modal__close" data-close-terms aria-label="Đóng">&times;</button>
        </div>
        <div class="terms-modal__body">
          <p><strong>Chào mừng Quý khách hàng đến với Hệ thống Bán Vé Online của chuỗi Rạp Chiếu Phim BETA CINEMAS!</strong></p>
          <p>Xin cảm ơn và chúc Quý khách hàng có những giây phút xem phim tuyệt vời tại BETA CINEMAS!</p>
          <p><strong>Sau đây là một số lưu ý trước khi thanh toán trực tuyến:</strong></p>
          <ol>
            <li>Thẻ phải được kích hoạt chức năng thanh toán trực tuyến và có đủ hạn mức/số dư. Quý khách cần nhập chính xác thông tin thẻ.</li>
            <li>Vé và hàng hóa đã thanh toán thành công không thể hủy/đổi/trả/hoàn tiền trừ khi hệ thống ghi nhận lỗi giao dịch.</li>
            <li>Trong vòng 30 phút kể từ khi thanh toán thành công, Beta Cinemas sẽ gửi mã xác nhận qua email.</li>
            <li>Beta Cinemas không chịu trách nhiệm nếu thông tin email hoặc số điện thoại nhập không chính xác.</li>
          </ol>
          <label class="terms-modal__agree">
            <input type="checkbox" id="agreeTerms">
            <span>Tôi đồng ý với điều khoản sử dụng và mua vé cho người có độ tuổi phù hợp.</span>
          </label>
        </div>
        <div class="terms-modal__footer">
          <button type="button" class="terms-modal__confirm" id="confirmTerms" disabled>XÁC NHẬN</button>
        </div>
      </div>
    </div>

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
  <script>
    (() => {
      const openBtn = document.getElementById('openTerms');
      const modal = document.getElementById('termsModal');
      const closeTargets = modal?.querySelectorAll('[data-close-terms]');
      const agree = document.getElementById('agreeTerms');
      const confirm = document.getElementById('confirmTerms');

      if (!openBtn || !modal || !agree || !confirm) return;

      const open = () => {
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');
      };

      const close = () => {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
      };

      openBtn.addEventListener('click', open);
      closeTargets.forEach((el) => el.addEventListener('click', close));
      agree.addEventListener('change', () => {
        confirm.disabled = !agree.checked;
      });
      confirm.addEventListener('click', () => {
        if (!agree.checked) return;
        close();
        alert('Đã xác nhận điều khoản thanh toán.');
      });
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') close();
      });
    })();
  </script>
</body>
</html>
