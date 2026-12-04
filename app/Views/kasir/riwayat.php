<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Kantin Merah POS</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: var(--font-primary); background: #f3f4f6; color: #1f2937; }
        .layout { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #8f1726; color: white; padding: 24px 18px; flex-shrink: 0; display: flex; flex-direction: column; }
        .brand { font-size: 20px; font-weight: 800; letter-spacing: 0.5px; }
        .brand-subtitle { font-size: 11px; color: #fecaca; margin-bottom: 28px; }
        .nav-label { font-size: 11px; color: #fca5a5; text-transform: uppercase; letter-spacing: 1px; margin: 18px 8px 8px; }
        .nav-link { display: block; color: #fef2f2; text-decoration: none; padding: 11px 12px; border-radius: 8px; font-size: 14px; font-weight: 500; margin-bottom: 4px; transition: 0.15s; }
        .nav-link:hover, .nav-link.active { background: #b91c1c; color: white; }
        .sidebar-bottom { margin-top: auto; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.15); }
        .main { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .topbar { background: white; padding: 18px 28px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e5e7eb; }
        .topbar h1 { font-size: 20px; font-weight: 700; }
        .user-pill { background: #fee2e2; color: #991b1b; padding: 6px 14px; border-radius: 9999px; font-size: 13px; font-weight: 600; }
        .content { padding: 24px 28px; }
        .intro { background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 18px 20px; margin-bottom: 18px; display: flex; justify-content: space-between; gap: 18px; align-items: center; flex-wrap: wrap; }
        .intro h2 { font-size: 17px; margin-bottom: 4px; }
        .intro p { font-size: 13px; color: #6b7280; }
        .live-box { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; border-radius: 10px; padding: 9px 13px; font-size: 12px; font-weight: 700; }
        .panel { background: white; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.03); }
        .panel-head { padding: 14px 18px; border-bottom: 1px solid #f3f4f6; display: flex; justify-content: space-between; gap: 12px; align-items: center; flex-wrap: wrap; font-size: 12px; color: #6b7280; }
        .panel-head strong { color: #374151; font-size: 13px; }
        .table-wrap { overflow-x: auto; }
        .kitchen-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .kitchen-table th { background: #f9fafb; color: #6b7280; text-align: left; padding: 12px 16px; font-size: 10px; text-transform: uppercase; letter-spacing: 0.4px; border-bottom: 1px solid #e5e7eb; white-space: nowrap; }
        .kitchen-table td { padding: 13px 16px; border-bottom: 1px solid #f3f4f6; vertical-align: top; }
        .kitchen-table tbody tr:last-child td { border-bottom: none; }
        .queue-number { display: inline-block; min-width: 52px; text-align: center; background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; border-radius: 8px; padding: 6px 9px; font-size: 15px; font-weight: 900; }
        .order-code { color: #991b1b; font-weight: 800; }
        .payment-method { display: inline-block; padding: 3px 8px; border-radius: 6px; background: #eff6ff; color: #1d4ed8; font-size: 10px; font-weight: 800; white-space: nowrap; }
        .sub-text { color: #6b7280; font-size: 11px; margin-top: 3px; }
        .status-pill { display: inline-block; padding: 4px 9px; border-radius: 9999px; font-size: 10px; font-weight: 800; white-space: nowrap; }
        .status-menunggu-pembayaran { background: #ffedd5; color: #9a3412; }
        .status-dibayar { background: #fef3c7; color: #92400e; }
        .status-diproses { background: #dbeafe; color: #1e40af; }
        .status-siap-diambil { background: #dcfce7; color: #166534; }
        .status-selesai { background: #f3f4f6; color: #374151; }
        .status-dibatalkan { background: #fee2e2; color: #991b1b; }
        .status-kadaluarsa { background: #e5e7eb; color: #6b7280; }
        .status-menunggu { background: #fef3c7; color: #92400e; }
        .status-berhasil { background: #dcfce7; color: #166534; }
        .status-gagal { background: #fee2e2; color: #991b1b; }
        .empty-row { text-align: center; color: #9ca3af; padding: 28px !important; }
        .pager { padding: 14px 18px; border-top: 1px solid #f3f4f6; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        .pager-meta { font-size: 12px; color: #6b7280; }
        .pager-controls { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
        .pager-btn { border: 1px solid #d1d5db; background: white; color: #374151; border-radius: 7px; padding: 8px 12px; font-size: 12px; font-weight: 700; cursor: pointer; }
        .pager-btn:hover:not(:disabled) { background: #f9fafb; }
        .pager-btn:disabled { opacity: 0.45; cursor: not-allowed; }
        .pager-page { font-size: 12px; color: #4b5563; margin: 0 4px; white-space: nowrap; }
        .go-input { width: 58px; border: 1px solid #d1d5db; border-radius: 7px; padding: 8px; font-size: 12px; text-align: center; }
        .go-btn { background: #8f1726; border-color: #8f1726; color: white; }
        .go-btn:hover:not(:disabled) { background: #6f111d; }
        .refresh-note { font-size: 11px; color: #9ca3af; }
        .detail-btn { border: 1px solid #fecaca; background: #fff5f5; color: #991b1b; border-radius: 8px; padding: 8px 12px; font-size: 11px; font-weight: 800; cursor: pointer; white-space: nowrap; transition: background 0.15s, border-color 0.15s; }
        .detail-btn:hover { background: #fee2e2; border-color: #fca5a5; }

        body:has(.detail-dialog[open]) { overflow: hidden; }

        .detail-dialog {
            position: fixed;
            top: 50%;
            left: 50%;
            right: auto;
            bottom: auto;
            transform: translate(-50%, -50%);
            width: min(720px, calc(100vw - 24px));
            max-height: min(88vh, 820px);
            height: auto;
            margin: 0;
            padding: 0;
            border: 0;
            border-radius: 18px;
            background: #fff;
            color: #0f172a;
            box-shadow: 0 30px 80px rgba(15, 23, 42, 0.35);
            overflow: hidden;
        }
        .detail-dialog::backdrop { background: rgba(15, 23, 42, 0.62); backdrop-filter: blur(4px); }
        .detail-dialog[open] { display: flex; flex-direction: column; animation: detailIn 0.18s ease-out; }
        @keyframes detailIn {
            from { opacity: 0; transform: translate(-50%, calc(-50% + 14px)) scale(0.97); }
            to { opacity: 1; transform: translate(-50%, -50%) scale(1); }
        }

        .detail-head {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            flex: 0 0 auto;
            padding: 22px 24px;
            color: #fff;
            background: linear-gradient(135deg, #7f1421 0%, #a11428 55%, #c01b31 100%);
        }
        .detail-head-main { display: flex; align-items: center; gap: 14px; min-width: 0; }
        .detail-head-icon {
            display: grid;
            width: 46px;
            height: 46px;
            flex: 0 0 auto;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.16);
        }
        .detail-head-icon svg { width: 23px; height: 23px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .detail-kicker { margin-bottom: 4px; font-size: 10px; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase; color: #fecaca; }
        .detail-head h2 { margin: 0 0 4px; font-size: 20px; line-height: 1.2; color: #fff; word-break: break-word; }
        .detail-head p { margin: 0; font-size: 12px; color: #fecaca; }
        .detail-close {
            display: grid;
            width: 36px;
            height: 36px;
            flex: 0 0 auto;
            align-self: flex-start;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            font-size: 21px;
            line-height: 1;
            cursor: pointer;
            transition: background 0.15s;
        }
        .detail-close:hover { background: rgba(255, 255, 255, 0.24); }

        .detail-body { flex: 1 1 auto; min-height: 0; padding: 20px 22px 24px; overflow-y: auto; background: #f8fafc; }
        .detail-loading { padding: 40px 20px; text-align: center; color: #64748b; font-size: 13px; }
        .detail-error { padding: 14px 16px; border: 1px solid #fecaca; border-radius: 12px; background: #fef2f2; color: #991b1b; font-size: 13px; }

        .detail-meta { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; margin-bottom: 14px; }
        .detail-meta-item { min-width: 0; padding: 11px 13px; border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; }
        .detail-meta-item .meta-label { display: block; margin-bottom: 4px; font-size: 10px; font-weight: 800; letter-spacing: 0.05em; text-transform: uppercase; color: #94a3b8; }
        .detail-meta-item strong { display: block; font-size: 13px; color: #1e293b; overflow-wrap: anywhere; }

        .detail-section { margin-bottom: 14px; padding: 15px 16px; border: 1px solid #e2e8f0; border-radius: 14px; background: #fff; }
        .detail-section-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 11px; }
        .detail-section-title { margin: 0; font-size: 11px; font-weight: 800; letter-spacing: 0.06em; text-transform: uppercase; color: #64748b; }
        .detail-count { padding: 3px 9px; border: 1px solid #fecaca; border-radius: 999px; background: #fef2f2; color: #991b1b; font-size: 10px; font-weight: 800; white-space: nowrap; }

        .detail-items { list-style: none; margin: 0; padding: 0; }
        .detail-items li { display: flex; align-items: flex-start; gap: 12px; padding: 11px 0; border-bottom: 1px dashed #e2e8f0; font-size: 13px; }
        .detail-items li:first-child { padding-top: 0; }
        .detail-items li:last-child { padding-bottom: 0; border-bottom: 0; }
        .detail-items .item-qty { display: inline-grid; min-width: 38px; height: 30px; flex: 0 0 auto; place-items: center; padding: 0 8px; border: 1px solid #fecaca; border-radius: 8px; background: #fef2f2; color: #991b1b; font-size: 12px; font-weight: 900; }
        .detail-items .item-main { flex: 1 1 auto; min-width: 0; }
        .detail-items .item-name { display: block; padding-top: 4px; font-weight: 700; color: #1e293b; }
        .detail-items .item-note { display: block; width: fit-content; margin-top: 4px; padding: 3px 7px; border: 1px dashed #fde68a; border-radius: 6px; background: #fefce8; color: #a16207; font-size: 11px; }
        .detail-items .item-price { padding-top: 4px; color: #0f172a; font-weight: 800; white-space: nowrap; }
        .detail-items .item-empty { justify-content: center; padding: 18px 0; color: #94a3b8; }

        .detail-summary { margin-top: 2px; }
        .detail-summary div { display: flex; justify-content: space-between; gap: 12px; padding: 6px 0; color: #64748b; font-size: 13px; }
        .detail-summary .grand { margin-top: 6px; padding-top: 12px; border-top: 1px dashed #cbd5e1; color: #8f1726; font-size: 17px; font-weight: 900; }

        .detail-payment { padding: 13px 16px; border: 1px solid #e2e8f0; border-radius: 14px; background: #fff; }
        .detail-payment .pay-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 5px 0; color: #64748b; font-size: 12.5px; }
        .detail-payment .pay-row .pay-value { text-align: right; color: #1e293b; font-weight: 700; }

        @media (max-width: 860px) {
            .layout { flex-direction: column; }
            .sidebar {
                width: 100%;
                padding: 14px;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 4px;
            }
            .brand, .brand-subtitle, .nav-label, .sidebar-bottom { grid-column: 1 / -1; }
            .brand-subtitle { margin-bottom: 8px; }
            .nav-label { margin: 8px 4px 4px; }
            .nav-link { min-width: 0; min-height: 44px; margin: 0; }
            .sidebar-bottom { margin-top: 8px; padding-top: 10px; }
            .main { width: 100%; }
            .topbar { padding: 14px 16px; gap: 10px; flex-wrap: wrap; }
            .topbar h1 { font-size: 18px; }
            .content { padding: 18px 16px; }
            .table-wrap { overscroll-behavior-x: contain; }
            .kitchen-table { min-width: 760px; }
            .pager-controls { gap: 6px; }
            .pager-btn { min-height: 44px; }
        }

        @media (max-width: 620px) {
            .detail-meta { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 480px) {
            .content { padding: 14px 12px; }
            .intro { padding: 14px; gap: 12px; }
            .live-box { max-width: 100%; overflow-wrap: anywhere; }
            .panel-head { padding: 12px; }
            .pager { padding: 12px; align-items: flex-start; }
            .pager-controls { width: 100%; }
            .pager-meta { overflow-wrap: anywhere; }
            .detail-dialog { width: calc(100vw - 16px); max-height: 90vh; }
            .detail-head { padding: 18px 16px; gap: 10px; }
            .detail-head h2 { font-size: 17px; }
            .detail-head-icon { width: 40px; height: 40px; }
            .detail-body { padding: 16px 14px 18px; }
            .detail-meta { grid-template-columns: 1fr 1fr; gap: 8px; }
            .detail-meta-item { padding: 9px 10px; }
            .detail-items li { gap: 9px; }
            .detail-items .item-qty { min-width: 34px; height: 28px; }
            .detail-summary .grand { font-size: 16px; }
        }
    </style>
    <link rel="stylesheet" href="<?= base_url('assets/css/formal-ui.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/kasir-sidebar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/kasir-ui.css') ?>">
    <?= view('layout/typography') ?>
    <script src="<?= base_url('assets/js/kasir-sidebar.js') ?>" defer></script>
</head>
<body>
<div class="layout kasir-layout">
    <?= view('kasir/_sidebar', ['activeMenu' => 'riwayat']) ?>
    <main class="main">
        <header class="topbar">
            <button type="button" class="kasir-menu-toggle" aria-label="Buka menu" aria-controls="kasirSidebar" aria-expanded="false">☰</button>
            <h1>Riwayat Transaksi</h1>
            <div class="user-pill">Role: Kasir</div>
        </header>

        <div class="content">
            <div class="intro">
                <div>
                    <p>Seluruh transaksi ditampilkan dari yang paling baru. 5 baris per halaman.</p>
                </div>
                <div class="live-box" id="liveStatus">● Riwayat — diperbarui otomatis</div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <strong>Daftar Riwayat Transaksi</strong>
                    <span class="refresh-note" id="riwayatUpdatedAt">Diperbarui: <?= date('H:i:s') ?> WIB</span>
                </div>

                <div class="table-wrap">
                    <table class="kitchen-table">
                        <thead>
                            <tr>
                                <th>No. Antrian</th>
                                <th>Kode Pesanan</th>
                                <th>ID Customer / Pemesan</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Waktu Pesan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="riwayatBody">
                            <?php if (empty($riwayatTransaksi)): ?>
                                <tr>
                                    <td colspan="7" class="empty-row">Belum ada transaksi.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($riwayatTransaksi as $p): ?>
                                    <?php
                                        $statusSlug = strtolower(str_replace(' ', '-', $p['status']));
                                        $idCustomer = trim((string) ($p['id_customer'] ?? ''));
                                        $metodeBayar = trim((string) ($p['metode_bayar'] ?? ''));

                                        if ($idCustomer === '') {
                                            $mejaPemesan = trim((string) ($p['nomor_meja'] ?? ''));
                                            $namaPemesan = trim((string) ($p['nama_customer'] ?? ''));

                                            if ($mejaPemesan !== '' && $namaPemesan !== '') {
                                                $idCustomer = $mejaPemesan . ' - ' . $namaPemesan;
                                            } elseif ($mejaPemesan !== '') {
                                                $idCustomer = $mejaPemesan;
                                            } elseif ($namaPemesan !== '') {
                                                $idCustomer = $namaPemesan;
                                            } else {
                                                $idCustomer = 'Pelanggan';
                                            }
                                        }
                                    ?>
                                    <tr>
                                        <td>
                                            <span class="queue-number"><?= format_no_antrian($p['no_antrian'] ?? null) ?></span>
                                        </td>
                                        <td>
                                            <div class="order-code"><?= esc($p['kode_pesanan']) ?></div>
                                            <div class="sub-text">Rp <?= number_format($p['total_bayar'], 0, ',', '.') ?></div>
                                        </td>
                                        <td>
                                            <strong><?= esc($idCustomer) ?></strong>
                                            <div class="sub-text">
                                                <?= esc(!empty($p['nama_customer']) ? $p['nama_customer'] : 'Pelanggan') ?>
                                                &middot; <?= esc(!empty($p['nomor_meja']) ? $p['nomor_meja'] : 'Meja -') ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="payment-method"><?= esc($metodeBayar !== '' ? $metodeBayar : '-') ?></span>
                                        </td>
                                        <td>
                                            <span class="status-pill status-<?= esc($statusSlug) ?>"><?= esc($p['status']) ?></span>
                                        </td>
                                        <td style="white-space: nowrap; color: #4b5563;">
                                            <?= esc(date('d/m/Y H:i', strtotime($p['waktu_pesan']))) ?> WIB
                                        </td>
                                        <td>
                                            <button type="button" class="detail-btn" data-id="<?= (int) $p['id_pesanan'] ?>">Detail</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="pager">
                    <div class="pager-meta" id="riwayatMeta">
                        <?php if ($total > 0): ?>
                            Menampilkan <?= esc($from) ?>&ndash;<?= esc($to) ?> dari <?= esc($total) ?> transaksi
                        <?php else: ?>
                            Tidak ada transaksi
                        <?php endif; ?>
                    </div>

                    <div class="pager-controls">
                        <button class="pager-btn" id="prevPage" type="button" <?= $page <= 1 ? 'disabled' : '' ?>>← Previous</button>
                        <span class="pager-page">Halaman <strong id="riwayatPageInfo"><?= esc($page) ?> / <?= esc($totalPages) ?></strong></span>
                        <input class="go-input" id="goPageInput" type="number" min="1" max="<?= esc($totalPages) ?>" value="<?= esc($page) ?>" aria-label="Nomor halaman">
                        <button class="pager-btn go-btn" id="goPageBtn" type="button">Go</button>
                        <button class="pager-btn" id="nextPage" type="button" <?= $page >= $totalPages ? 'disabled' : '' ?>>Next →</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<dialog id="detailDialog" class="detail-dialog" aria-labelledby="detailTitle">
    <div class="detail-head">
        <div class="detail-head-main">
            <span class="detail-head-icon" aria-hidden="true">
                <svg><use href="#i-receipt"/></svg>
            </span>
            <div>
                <div class="detail-kicker">Detail Transaksi</div>
                <h2 id="detailTitle">Memuat&hellip;</h2>
                <p id="detailSub">&nbsp;</p>
            </div>
        </div>
        <button type="button" class="detail-close" id="detailClose" aria-label="Tutup detail">&times;</button>
    </div>
    <div class="detail-body" id="detailBody">
        <div class="detail-loading">Memuat detail pesanan&hellip;</div>
    </div>
</dialog>

<script>
const RIWAYAT_API = '<?= site_url('kasir/riwayat/data') ?>';
const RIWAYAT_DETAIL_API = '<?= site_url('kasir/riwayat') ?>';

let riwayatPage = <?= (int) $page ?>;
let riwayatTotalPages = <?= (int) $totalPages ?>;
let riwayatLoading = false;
let detailRequest = null;

function escapeHtml(value) {
    return String(value === null || value === undefined ? '' : value).replace(/[&<>"']/g, function (char) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[char];
    });
}

function formatQueue(value) {
    const nomor = parseInt(value, 10);

    if (!nomor || nomor < 1) {
        return '#-';
    }

    return '#' + String(nomor).padStart(2, '0');
}

function formatIdCustomer(pesanan) {
    let idCustomer = String(pesanan.id_customer || '').trim();

    if (idCustomer !== '') {
        return idCustomer;
    }

    const meja = String(pesanan.nomor_meja || '').trim();
    const nama = String(pesanan.nama_customer || '').trim();

    if (meja !== '' && nama !== '') {
        return meja + ' - ' + nama;
    }

    if (meja !== '') {
        return meja;
    }

    if (nama !== '') {
        return nama;
    }

    return 'Pelanggan';
}

function formatTanggalPesan(value) {
    const raw = String(value || '');

    if (raw.length < 16) {
        return '-';
    }

    return raw.substring(8, 10) + '/' + raw.substring(5, 7) + '/' + raw.substring(0, 4) + ' ' + raw.substring(11, 16);
}

function rupiah(value) {
    return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
}

function detailStatusPill(status) {
    const slug = String(status || '-').toLowerCase().replace(/\s+/g, '-');

    return '<span class="status-pill status-' + escapeHtml(slug) + '">' + escapeHtml(status || '-') + '</span>';
}

function detailMetaItem(label, value, isHtml) {
    return '<div class="detail-meta-item">' +
        '<span class="meta-label">' + escapeHtml(label) + '</span>' +
        '<strong>' + (isHtml ? value : escapeHtml(value)) + '</strong>' +
        '</div>';
}

function renderDetail(data) {
    const pesanan = data.pesanan || {};
    const items = Array.isArray(data.items) ? data.items : [];
    const pembayaran = data.pembayaran || null;
    const total = Number(pesanan.total_bayar || 0);
    let totalItem = 0;

    const itemRows = items.length
        ? items.map(function (item) {
            const qty = parseInt(item.jumlah, 10) || 0;
            totalItem += qty;

            const note = item.catatan_khusus
                ? '<span class="item-note">Catatan: ' + escapeHtml(item.catatan_khusus) + '</span>'
                : '';

            return '<li>' +
                '<span class="item-qty">' + qty + 'x</span>' +
                '<div class="item-main">' +
                    '<span class="item-name">' + escapeHtml(item.nama_menu || 'Menu') + '</span>' +
                    note +
                '</div>' +
                '<span class="item-price">' + rupiah(item.subtotal) + '</span>' +
                '</li>';
        }).join('')
        : '<li class="item-empty">Tidak ada item pada pesanan ini.</li>';

    const paymentRows = [];

    if (pembayaran) {
        paymentRows.push(['Status bayar', detailStatusPill(pembayaran.status_bayar || '-'), true]);

        if (pembayaran.jumlah_diterima !== null && Number(pembayaran.jumlah_diterima) > 0) {
            paymentRows.push(['Uang diterima', rupiah(pembayaran.jumlah_diterima)]);
        }

        if (pembayaran.kembalian !== null && Number(pembayaran.kembalian) > 0) {
            paymentRows.push(['Kembalian', rupiah(pembayaran.kembalian)]);
        }

        if (pembayaran.waktu_bayar) {
            paymentRows.push(['Waktu bayar', escapeHtml(formatTanggalPesan(pembayaran.waktu_bayar)) + ' WIB']);
        }
    } else {
        paymentRows.push(['Status bayar', 'Belum ada data pembayaran']);
    }

    document.getElementById('detailTitle').textContent = pesanan.kode_pesanan || '-';
    document.getElementById('detailSub').textContent =
        'Antrian ' + formatQueue(pesanan.no_antrian) + ' \u00b7 ' + formatTanggalPesan(pesanan.waktu_pesan) + ' WIB';

    document.getElementById('detailBody').innerHTML =
        '<div class="detail-meta">' +
            detailMetaItem('Pemesan', pesanan.nama_customer || 'Pelanggan') +
            detailMetaItem('Meja', pesanan.nomor_meja || '-') +
            detailMetaItem('ID Customer', pesanan.id_customer || '-') +
            detailMetaItem('Metode', pesanan.metode_bayar || '-') +
            detailMetaItem('Status', detailStatusPill(pesanan.status || '-'), true) +
            detailMetaItem('Waktu Pesan', formatTanggalPesan(pesanan.waktu_pesan) + ' WIB') +
        '</div>' +
        '<div class="detail-section">' +
            '<div class="detail-section-head">' +
                '<h3 class="detail-section-title">Item Pesanan</h3>' +
                '<span class="detail-count">' + totalItem + ' item</span>' +
            '</div>' +
            '<ul class="detail-items">' + itemRows + '</ul>' +
            '<div class="detail-summary">' +
                '<div class="grand"><span>Total Bayar</span><span>' + rupiah(total) + '</span></div>' +
            '</div>' +
        '</div>' +
        '<div class="detail-payment">' +
            paymentRows.map(function (row) {
                const value = row[2]
                    ? row[1]
                    : '<span class="pay-value">' + escapeHtml(row[1]) + '</span>';

                return '<div class="pay-row"><span>' + escapeHtml(row[0]) + '</span>' + value + '</div>';
            }).join('') +
        '</div>';
}

function openDetail(id) {
    const dialog = document.getElementById('detailDialog');
    const body = document.getElementById('detailBody');

    if (!dialog || !body) {
        return;
    }

    document.getElementById('detailTitle').textContent = 'Memuat\u2026';
    document.getElementById('detailSub').textContent = '';
    body.innerHTML = '<div class="detail-loading">Memuat detail pesanan\u2026</div>';

    if (typeof dialog.showModal === 'function') {
        if (!dialog.open) {
            dialog.showModal();
        }
    } else {
        dialog.setAttribute('open', '');
    }

    if (detailRequest) {
        detailRequest.abort();
    }

    const controller = new AbortController();
    detailRequest = controller;

    fetch(RIWAYAT_DETAIL_API + '/' + encodeURIComponent(id), {
        headers: {
            'Accept': 'application/json'
        },
        signal: controller.signal
    })
        .then(function (response) {
            return response.json().then(function (payload) {
                return { ok: response.ok, payload: payload };
            });
        })
        .then(function (result) {
            if (!result.ok || !result.payload.status) {
                throw new Error(result.payload.message || 'Gagal memuat detail pesanan.');
            }

            renderDetail(result.payload.data || {});
        })
        .catch(function (error) {
            if (error.name === 'AbortError') {
                return;
            }

            body.innerHTML = '<div class="detail-error">' + escapeHtml(error.message || 'Gagal memuat detail pesanan.') + '</div>';
        })
        .finally(function () {
            if (detailRequest === controller) {
                detailRequest = null;
            }
        });
}

function renderRiwayatRows(rows) {
    const tbody = document.getElementById('riwayatBody');

    if (!tbody) {
        return;
    }

    if (!Array.isArray(rows) || rows.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="empty-row">Belum ada transaksi.</td></tr>';
        return;
    }

    tbody.innerHTML = rows.map(function (pesanan) {
        const status = pesanan.status || '-';
        const statusSlug = status.toLowerCase().replace(/\s+/g, '-');
        const total = Number(pesanan.total_bayar || 0).toLocaleString('id-ID');
        const metode = pesanan.metode_bayar || '-';
        const waktu = formatTanggalPesan(pesanan.waktu_pesan);

        return '<tr>' +
            '<td><span class="queue-number">' + escapeHtml(formatQueue(pesanan.no_antrian)) + '</span></td>' +
            '<td><div class="order-code">' + escapeHtml(pesanan.kode_pesanan || '-') + '</div>' +
            '<div class="sub-text">Rp ' + total + '</div></td>' +
            '<td><strong>' + escapeHtml(formatIdCustomer(pesanan)) + '</strong>' +
            '<div class="sub-text">' + escapeHtml(pesanan.nama_customer || 'Pelanggan') + ' &middot; ' +
            escapeHtml(pesanan.nomor_meja || 'Meja -') + '</div></td>' +
            '<td><span class="payment-method">' + escapeHtml(metode) + '</span></td>' +
            '<td><span class="status-pill status-' + escapeHtml(statusSlug) + '">' + escapeHtml(status) + '</span></td>' +
            '<td style="white-space:nowrap;color:#4b5563;">' + escapeHtml(waktu) + ' WIB</td>' +
            '<td><button type="button" class="detail-btn" data-id="' + escapeHtml(pesanan.id_pesanan) + '">Detail</button></td>' +
            '</tr>';
    }).join('');
}

function updateRiwayatPager(data) {
    riwayatPage = parseInt(data.page, 10) || 1;
    riwayatTotalPages = Math.max(1, parseInt(data.total_pages, 10) || 1);

    const meta = document.getElementById('riwayatMeta');
    const pageInfo = document.getElementById('riwayatPageInfo');
    const prev = document.getElementById('prevPage');
    const next = document.getElementById('nextPage');
    const goInput = document.getElementById('goPageInput');
    const updated = document.getElementById('riwayatUpdatedAt');

    if (meta) {
        meta.innerHTML = Number(data.total) > 0
            ? 'Menampilkan ' + escapeHtml(data.from) + '&ndash;' + escapeHtml(data.to) + ' dari ' + escapeHtml(data.total) + ' transaksi'
            : 'Tidak ada transaksi';
    }

    if (pageInfo) {
        pageInfo.textContent = riwayatPage + ' / ' + riwayatTotalPages;
    }

    if (prev) {
        prev.disabled = riwayatPage <= 1;
    }

    if (next) {
        next.disabled = riwayatPage >= riwayatTotalPages;
    }

    if (goInput) {
        goInput.max = riwayatTotalPages;

        if (document.activeElement !== goInput) {
            goInput.value = riwayatPage;
        }
    }

    if (updated) {
        updated.textContent = 'Diperbarui: ' +
            new Date().toLocaleTimeString('id-ID', { hour12: false }) +
            ' WIB';
    }
}

async function loadRiwayatPage(page, updateUrl) {
    if (riwayatLoading) {
        return;
    }

    riwayatLoading = true;

    try {
        const target = Math.max(1, Math.min(
            riwayatTotalPages,
            parseInt(page, 10) || 1
        ));

        const response = await fetch(
            RIWAYAT_API + '?page=' + encodeURIComponent(target),
            {
                headers: {
                    'Accept': 'application/json'
                }
            }
        );

        const data = await response.json();

        if (!response.ok || !data.status) {
            throw new Error(data.message || 'Gagal memuat riwayat transaksi.');
        }

        renderRiwayatRows(data.data || []);
        updateRiwayatPager(data);

        const liveStatus = document.getElementById('liveStatus');

        if (liveStatus) {
            liveStatus.textContent = '● Riwayat — diperbarui otomatis';
        }

        if (updateUrl !== false) {
            window.history.replaceState(
                null,
                '',
                '?page=' + encodeURIComponent(riwayatPage)
            );
        }
    } catch (error) {
        const liveStatus = document.getElementById('liveStatus');

        if (liveStatus) {
            liveStatus.textContent = '● Gagal memperbarui — mencoba lagi';
        }
    } finally {
        riwayatLoading = false;
    }
}

function goToRiwayatPage(page) {
    if (riwayatLoading) {
        return;
    }

    loadRiwayatPage(page, true);
}

document.getElementById('prevPage').addEventListener('click', function () {
    if (riwayatPage > 1) {
        goToRiwayatPage(riwayatPage - 1);
    }
});

document.getElementById('nextPage').addEventListener('click', function () {
    if (riwayatPage < riwayatTotalPages) {
        goToRiwayatPage(riwayatPage + 1);
    }
});

document.getElementById('goPageBtn').addEventListener('click', function () {
    const input = document.getElementById('goPageInput');
    goToRiwayatPage(input ? input.value : 1);
});

document.getElementById('goPageInput').addEventListener('keydown', function (event) {
    if (event.key === 'Enter') {
        event.preventDefault();
        goToRiwayatPage(event.target.value);
    }
});

document.getElementById('riwayatBody').addEventListener('click', function (event) {
    const button = event.target.closest('.detail-btn');

    if (button) {
        openDetail(button.getAttribute('data-id'));
    }
});

(function initDetailDialog() {
    const dialog = document.getElementById('detailDialog');

    if (!dialog) {
        return;
    }

    document.getElementById('detailClose').addEventListener('click', function () {
        dialog.close();
    });

    dialog.addEventListener('click', function (event) {
        if (event.target === dialog) {
            dialog.close();
        }
    });
})();

setInterval(function () {
    loadRiwayatPage(riwayatPage, false);
}, 30000);
</script>
</body>
</html>
