<?php
$namaKasir = (string) (session()->get('nama') ?? 'Kasir');

$kasTunai = (float) ($shiftAktif['total_kas_tunai'] ?? 0);
$kasQris  = (float) ($shiftAktif['total_kas_qris'] ?? 0);
$kasTotal = $kasTunai + $kasQris;
$pctTunai = $kasTotal > 0 ? (int) round(($kasTunai / $kasTotal) * 100) : 0;
$pctQris  = $kasTotal > 0 ? 100 - $pctTunai : 0;

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title>Dashboard Kasir - Kantin Merah POS</title>
<link rel="stylesheet" href="<?= base_url('assets/css/kasir-dashboard.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/kasir-sidebar.css') ?>">
<?= view('layout/typography') ?>
<script src="<?= base_url('assets/js/kasir-sidebar.js') ?>" defer></script>
</head>
<body>
<div class="layout kasir-layout">
  <?= view('kasir/_sidebar', ['activeMenu' => 'dashboard']) ?>

  <main class="main">
    <div class="topbar">
      <div class="topbar-heading">
        <button type="button" class="kasir-menu-toggle" aria-label="Buka menu navigasi" aria-controls="kasirSidebar" aria-expanded="false">&#9776;</button>
        <div class="topbar-heading-copy">
          <h1>Dashboard Kasir</h1>
          <p class="topbar-sub">Selamat datang, <?= esc($namaKasir) ?><span class="topbar-date"> &bull; <?= date('d/m/Y') ?></span></p>
        </div>
      </div>

      <div class="topbar-actions">
        <label class="searchbox">
          <svg class="i"><use href="#i-search"/></svg>
          <input id="orderSearch" type="search" placeholder="Cari pesanan, meja, pemesan..." autocomplete="off">
        </label>

        <a class="btn btn-brand" href="<?= site_url('kasir/antrean') ?>">
          <svg class="i"><use href="#i-inbox"/></svg>
          <span>Antrean<span class="antrean-extra"> Customer</span></span>
        </a>

        <div class="user-pill">Role: Kasir</div>

        <span class="online-pill <?= $shiftAktif ? '' : 'off' ?>">
          <span class="online-dot" aria-hidden="true"></span>
          <span><?= $shiftAktif ? 'Shift aktif' : 'Shift tutup' ?></span>
        </span>

        <span class="clock-chip" id="clock">--:--:--</span>

        <button type="button" class="icon-btn" id="themeBtn" aria-label="Ganti tema gelap/terang">
          <svg class="i"><use href="#i-moon"/></svg>
        </button>

        <button type="button" class="icon-btn bell" id="kasirNotificationButton" aria-label="Notifikasi pesanan">
          <svg class="i"><use href="#i-bell"/></svg>
          <span class="bell-dot" id="kasirNotificationDot" aria-hidden="true" hidden></span>
        </button>
      </div>
    </div>

    <div class="content" id="dashboard">
      <!-- Kartu statistik (Sesuai Desain Manajerial) -->
      <div class="stats">
        <article class="stat stat-pending <?= $jumlahMenunggu > 0 ? 'is-attention' : '' ?>" id="statMenungguCard">
          <div class="stat-top">
            <span class="stat-label">
              <span class="stat-label-full">Menunggu pembayaran</span>
              <span class="stat-label-short">Menunggu bayar</span>
            </span>
            <div class="stat-ic ic-pink"><svg class="i"><use href="#i-clock"/></svg></div>
          </div>
          <div class="pending-split">
            <div class="pending-row<?= $jumlahTunai > 0 ? ' has-value' : '' ?>" id="pendingTunaiRow">
              <span class="pending-name"><span class="pending-dot cash"></span>Tunai</span>
              <span class="pending-count" id="statTunaiCount"><?= (int) $jumlahTunai ?></span>
            </div>
            <div class="pending-row<?= $jumlahQris > 0 ? ' has-value' : '' ?>" id="pendingQrisRow">
              <span class="pending-name"><span class="pending-dot qris"></span>QRIS</span>
              <span class="pending-count" id="statQrisCount"><?= (int) $jumlahQris ?></span>
            </div>
          </div>
        </article>

        <article class="stat">
          <div class="stat-top">
            <span class="stat-label">Siap diserahkan</span>
            <div class="stat-ic ic-green"><svg class="i"><use href="#i-bag"/></svg></div>
          </div>
          <div class="stat-val" id="statSiapVal"><?= (int) $jumlahSiap ?></div>
          <div class="stat-bottom">
            <span class="trend <?= $jumlahSiap > 0 ? 'trend-green' : 'trend-gray' ?>" id="statSiapTrend">
              <?= $jumlahSiap > 0 ? 'Siap antar' : 'Belum ada' ?>
            </span>
          </div>
        </article>

        <article class="stat">
          <div class="stat-top">
            <span class="stat-label">Pesanan di dapur</span>
            <div class="stat-ic ic-blue"><svg class="i"><use href="#i-fire"/></svg></div>
          </div>
          <div class="stat-val" id="statDapurVal"><?= (int) $jumlahDapurAktif ?></div>
          <div class="stat-bottom">
            <span class="trend <?= $jumlahDapurAktif > 0 ? 'trend-blue' : 'trend-gray' ?>" id="statDapurTrend">
              <?= $jumlahDapurAktif > 0 ? 'Sedang diproses' : 'Dapur kosong' ?>
            </span>
          </div>
        </article>

        <article class="stat">
          <div class="stat-top">
            <span class="stat-label">Kas shift ini</span>
            <div class="stat-ic ic-purple"><svg class="i"><use href="#i-coins"/></svg></div>
          </div>
          <div class="stat-val" style="color: var(--brand);">Rp <?= number_format($kasTotal, 0, ',', '.') ?></div>
          <div class="stat-bottom">
            <span class="trend <?= $shiftAktif ? 'trend-green' : 'trend-gray' ?>">
              <?= $shiftAktif ? 'Shift berjalan' : 'Belum buka shift' ?>
            </span>
          </div>
        </article>
      </div>

      <!-- Pesanan terbaru + ringkasan shift -->
      <div class="dash-grid">
        <section class="panel" id="pesananPanel">
          <div class="panel-head">
            <div>
              <h2>Pesanan Terbaru</h2>
              <p class="panel-sub">Pesanan QRIS &amp; tunai muncul otomatis di sini</p>
            </div>
            <div class="panel-head-actions">
              <span class="live-chip" title="Diperbarui otomatis setiap 5 detik"><span class="live-dot"></span>Live</span>
              <a class="link" href="<?= site_url('kasir/riwayat') ?>">Lihat Semua <svg class="i"><use href="#i-chev"/></svg></a>
            </div>
          </div>

          <div class="incoming-list" id="pesananTerbaruBody">
            <?= view('kasir/_pesanan_terbaru_rows', ['pesananBaruMasuk' => $pesananBaruMasuk]) ?>
          </div>
        </section>

        <section class="panel">
          <div class="panel-head">
            <div>
              <h2>Ringkasan Shift</h2>
              <p class="panel-sub">Kas masuk pada shift ini</p>
            </div>
            <span class="pill <?= $shiftAktif ? 'st-ready' : 'st-done' ?>"><?= $shiftAktif ? 'Berjalan' : 'Tutup' ?></span>
          </div>

          <div class="shift-total">
            <small>Total kas shift</small>
            <strong>Rp <?= number_format($kasTotal, 0, ',', '.') ?></strong>
            <span>
              <?php if ($shiftAktif): ?>
                Mulai <?= date('H:i', strtotime($shiftAktif['waktu_mulai'])) ?> WIB
              <?php else: ?>
                Buka shift untuk mulai menerima pembayaran tunai.
              <?php endif; ?>
            </span>
          </div>

          <div class="shift-rows">
            <div class="shift-row">
              <span class="dot dot-cash"></span>
              <span>Tunai</span>
              <b>Rp <?= number_format($kasTunai, 0, ',', '.') ?></b>
            </div>
            <div class="shift-row">
              <span class="dot dot-qris"></span>
              <span>QRIS</span>
              <b>Rp <?= number_format($kasQris, 0, ',', '.') ?></b>
            </div>
          </div>

          <div class="split-bar" aria-hidden="true">
            <span class="split-cash" style="width:<?= $pctTunai ?>%"></span>
            <span class="split-qris" style="width:<?= $pctQris ?>%"></span>
          </div>
          <div class="split-legend">
            <span>Tunai <?= $pctTunai ?>%</span>
            <span>QRIS <?= $pctQris ?>%</span>
          </div>

          <?php if ($shiftAktif): ?>
            <button type="button" class="btn btn-dark btn-block" onclick="tutupShift(<?= esc($shiftAktif['id_shift']) ?>, this)">
              Tutup shift
            </button>
          <?php else: ?>
            <button type="button" class="btn btn-brand btn-block" onclick="bukaShift(this)">
              Buka shift sekarang
            </button>
          <?php endif; ?>

          <a class="shift-manage" href="<?= site_url('kasir/shift') ?>">
            Kelola shift kasir <svg class="i"><use href="#i-chev"/></svg>
          </a>
        </section>
      </div>

    </div>

    <footer class="app-footer">
      Kantin Merah POS &middot; Point of Sale &amp; Kitchen Display System
    </footer>
  </main>
</div>

<dialog id="dlg">
  <h4 id="dlgTitle"></h4>
  <p id="dlgMsg"></p>
  <div class="row">
    <button type="button" class="btn btn-plain" id="dlgNo">Batal</button>
    <button type="button" class="btn btn-brand" id="dlgYes">Ya</button>
  </div>
</dialog>
<div id="toasts" aria-live="polite"></div>

<script>
/* ---------- UI helpers ---------- */
const rp = n => 'Rp ' + Number(n).toLocaleString('id-ID');

function toast(msg, err) {
    const t = document.createElement('div');
    t.className = 'toast' + (err ? ' err' : '');
    t.textContent = msg;
    document.getElementById('toasts').appendChild(t);
    setTimeout(() => t.remove(), 4000);
}

const pendingOrderNotifications = [];
const kasirNotificationDot = document.getElementById('kasirNotificationDot');

function showPendingOrderNotifications() {
    if (pendingOrderNotifications.length === 0) {
        toast('Belum ada pesanan baru.');
        return;
    }

    const messages = pendingOrderNotifications.splice(0);
    kasirNotificationDot.hidden = true;
    messages.forEach(message => toast(message));
}

document.getElementById('kasirNotificationButton')
    .addEventListener('click', showPendingOrderNotifications);

function konfirmasi(judul, pesan, label) {
    return new Promise(resolve => {
        const d = document.getElementById('dlg');
        document.getElementById('dlgTitle').textContent = judul;
        document.getElementById('dlgMsg').textContent = pesan;
        document.getElementById('dlgYes').textContent = label || 'Ya';
        const done = v => { d.close(); resolve(v); };
        document.getElementById('dlgYes').onclick = () => done(true);
        document.getElementById('dlgNo').onclick = () => done(false);
        d.oncancel = () => resolve(false);
        d.showModal();
    });
}

function muatUlang() { setTimeout(() => location.reload(), 900); }

/* Jam, tema, menu */
setInterval(() => { document.getElementById('clock').textContent = new Date().toLocaleTimeString('id-ID', {hour12: false}); }, 1000);
(function () {
    let tema = null;
    try { tema = localStorage.getItem('tema'); } catch (e) {}
    if (!tema) tema = 'light';
    document.documentElement.dataset.theme = tema;
    document.getElementById('themeBtn').onclick = () => {
        const baru = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        document.documentElement.dataset.theme = baru;
        try { localStorage.setItem('tema', baru); } catch (e) {}
    };
})();

/* ---------- Logika aksi kasir ---------- */
async function bacaJson(res) {
    let data = null;
    try { data = await res.json(); } catch (e) { data = null; }
    if (!res.ok) throw new Error((data && data.message) ? data.message : 'Server mengembalikan HTTP ' + res.status + '.');
    if (!data) throw new Error('Respons server tidak valid. Pastikan sesi login Anda masih aktif.');
    return data;
}

async function kirim(btn, fn) {
    if (btn) btn.disabled = true;
    try { await fn(); } catch (e) { toast(e.message, true); if (btn) btn.disabled = false; }
}

async function bukaShift(btn) {
    kirim(btn, async () => {
        const data = await bacaJson(await fetch('<?= site_url('shift/buka') ?>', {method: 'POST'}));
        if (!data.status) throw new Error(data.message);
        toast('Shift dibuka. Anda bisa mulai melayani transaksi.');
        muatUlang();
    });
}

async function tutupShift(idShift, btn) {
    if (!await konfirmasi('Tutup shift ini?', 'Total kas shift akan dihitung dan shift berakhir.', 'Tutup shift')) return;
    kirim(btn, async () => {
        const fd = new FormData();
        fd.append('id_shift', idShift);
        const data = await bacaJson(await fetch('<?= site_url('shift/tutup') ?>', {method: 'POST', body: fd}));
        if (!data.status) throw new Error(data.message);
        toast('Shift ditutup. Total tunai: ' + rp(data.data.total_kas_tunai));
        muatUlang();
    });
}

/* ---------- Pencarian tampilan ---------- */
function applyOrderSearch() {
    const input = document.getElementById('orderSearch');
    if (!input) return;

    const q = input.value.toLowerCase().trim();

    document.querySelectorAll('[data-search]').forEach(function (el) {
        const hay = (el.getAttribute('data-search') || '').toLowerCase();
        el.style.display = (!q || hay.includes(q)) ? '' : 'none';
    });
}

(function () {
    const input = document.getElementById('orderSearch');
    if (!input) return;

    input.addEventListener('input', applyOrderSearch);
    applyOrderSearch();
})();

/* ---------- Polling pesanan terbaru ---------- */
const LATEST_ORDERS_API = '<?= site_url('kasir/pesanan-terbaru/data') ?>';
let latestOrdersHtml = null;
let latestOrdersBusy = false;
let knownOrderIds = new Set(
    Array.from(document.querySelectorAll('#pesananTerbaruBody [data-order-id]'))
        .map(row => row.dataset.orderId)
);
let knownOrderStatuses = new Map(
    Array.from(document.querySelectorAll('#pesananTerbaruBody [data-order-id]'))
        .map(row => [row.dataset.orderId, row.dataset.orderStatus])
);

function notifyNewOrder(row) {
    const orderId = row.dataset.orderId;
    const orderCode = row.dataset.orderCode;
    const queue = row.dataset.orderQueue;
    const method = row.dataset.orderMethod;
    const customer = row.dataset.orderCustomer;
    const message = 'Pesanan baru ' + (queue || orderCode || ('#' + orderId))
        + (customer ? ' · ' + customer : '')
        + (method ? ' · ' + method : '');

    pendingOrderNotifications.push(message);
    if (kasirNotificationDot) kasirNotificationDot.hidden = false;
    toast(message);

    const panel = document.getElementById('pesananPanel');
    if (panel) {
        panel.classList.add('flash');
        setTimeout(() => panel.classList.remove('flash'), 1200);
    }
}

function notifyExpiredOrder(row) {
    const orderId = row.dataset.orderId;
    const orderCode = row.dataset.orderCode;
    const message = 'Pesanan ID ' + orderId
        + (orderCode ? ' (' + orderCode + ')' : '')
        + ' kadaluarsa karena tidak dibayar dalam 5 menit.';

    pendingOrderNotifications.push(message);
    if (kasirNotificationDot) kasirNotificationDot.hidden = false;
    toast(message, true);
}

function updateStat(prefix, value, activeText, idleText, activeClass) {
    const val = document.getElementById(prefix + 'Val');
    const trend = document.getElementById(prefix + 'Trend');

    if (val) val.textContent = String(value);

    if (trend) {
        trend.textContent = value > 0 ? activeText : idleText;
        trend.className = 'trend ' + (value > 0 ? activeClass : 'trend-gray');
    }
}

async function refreshLatestOrders() {
    if (latestOrdersBusy || document.hidden) return;

    latestOrdersBusy = true;

    try {
        const response = await fetch(LATEST_ORDERS_API, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            cache: 'no-store'
        });

        if (!response.ok) return;

        const data = await response.json();
        if (!data || !data.status) return;

        if (typeof data.html === 'string') {
            const parsedHtml = new DOMParser().parseFromString(data.html, 'text/html');
            const orderRows = Array.from(parsedHtml.querySelectorAll('[data-order-id]'));
            const newOrderRows = orderRows.filter(row => !knownOrderIds.has(row.dataset.orderId));
            const expiredOrderRows = orderRows.filter(row =>
                knownOrderStatuses.get(row.dataset.orderId) === 'Menunggu Pembayaran'
                && row.dataset.orderStatus === 'Kadaluarsa'
            );
            knownOrderIds = new Set(orderRows.map(row => row.dataset.orderId));
            knownOrderStatuses = new Map(
                orderRows.map(row => [row.dataset.orderId, row.dataset.orderStatus])
            );
            newOrderRows.forEach(notifyNewOrder);
            expiredOrderRows.forEach(notifyExpiredOrder);
        }

        if (typeof data.html === 'string' && data.html !== latestOrdersHtml) {
            latestOrdersHtml = data.html;
            const body = document.getElementById('pesananTerbaruBody');
            if (body) {
                body.innerHTML = data.html;
                applyOrderSearch();
            }
        }

        if (data.counts) {
            const menunggu = Number(data.counts.menunggu || 0);
            const tunai = Number(data.counts.tunai || 0);
            const qris = Number(data.counts.qris || 0);

            const tunaiCount = document.getElementById('statTunaiCount');
            const qrisCount = document.getElementById('statQrisCount');
            const tunaiRow = document.getElementById('pendingTunaiRow');
            const qrisRow = document.getElementById('pendingQrisRow');
            const menungguCard = document.getElementById('statMenungguCard');

            if (tunaiCount) tunaiCount.textContent = String(tunai);
            if (qrisCount) qrisCount.textContent = String(qris);
            if (tunaiRow) tunaiRow.classList.toggle('has-value', tunai > 0);
            if (qrisRow) qrisRow.classList.toggle('has-value', qris > 0);
            if (menungguCard) menungguCard.classList.toggle('is-attention', menunggu > 0);

            updateStat('statSiap', Number(data.counts.siap || 0), 'Siap antar', 'Belum ada', 'trend-green');
            updateStat('statDapur', Number(data.counts.dapur || 0), 'Sedang diproses', 'Dapur kosong', 'trend-blue');
        }
    } catch (e) {
        /* Abaikan error sementara; coba lagi pada interval berikutnya. */
    } finally {
        latestOrdersBusy = false;
    }
}

refreshLatestOrders();
setInterval(refreshLatestOrders, 5000);
document.addEventListener('visibilitychange', function () {
    if (!document.hidden) refreshLatestOrders();
});
</script>
</body>
</html>
