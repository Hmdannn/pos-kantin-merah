<?php
/** @var array $pesananBaruMasuk */

$mejaShort = static function ($value): string {
    $value = trim((string) $value);
    if ($value === '') {
        return '—';
    }

    return preg_replace('/^meja\s+/i', '', $value) ?: $value;
};

$statusClass = static function (?string $status): string {
    return match ($status) {
        'Menunggu Pembayaran' => 'st-wait',
        'Dibayar'             => 'st-paid',
        'Diproses'            => 'st-proc',
        'Siap Diambil'        => 'st-ready',
        'Selesai'             => 'st-done',
        'Dibatalkan', 'Kadaluarsa' => 'st-cancel',
        default               => 'st-done',
    };
};

$searchText = static function (array $p): string {
    $parts = [
        (string) ($p['kode_pesanan'] ?? ''),
        (string) ($p['nama_customer'] ?? ''),
        (string) ($p['nomor_meja'] ?? ''),
        (string) ($p['id_customer'] ?? ''),
        (string) ($p['metode_bayar'] ?? ''),
        (string) ($p['status'] ?? ''),
        (string) ($p['total_bayar'] ?? ''),
    ];

    foreach (($p['items'] ?? []) as $item) {
        $parts[] = (string) ($item['nama_menu'] ?? '');
        $parts[] = (string) ($item['catatan_khusus'] ?? '');
    }

    return mb_strtolower(implode(' ', $parts));
};
?>
<?php if (empty($pesananBaruMasuk)): ?>
  <div class="incoming-empty">
    <svg class="i"><use href="#i-inbox"/></svg>
    Belum ada pesanan terbaru.
  </div>
<?php else: ?>
  <?php foreach ($pesananBaruMasuk as $p): ?>
    <?php
      $status = (string) ($p['status'] ?? '');
      $isPending = $status === 'Menunggu Pembayaran';

      $metodeRaw = trim((string) ($p['metode_bayar'] ?? ''));
      $metodeKey = strtolower($metodeRaw);
      $isTunai = $metodeKey === 'tunai';
      $isQris = $metodeKey === 'qris';
      $metodeLabel = $metodeRaw !== '' ? ($isQris ? 'QRIS' : ($isTunai ? 'Tunai' : $metodeRaw)) : '—';
      $metodeClass = $isQris ? 'method-qris' : ($isTunai ? 'method-cash' : 'method-other');
      $metodeIcon = $isQris ? 'i-qr' : 'i-wallet';

      $namaCustomer = !empty($p['nama_customer']) ? (string) $p['nama_customer'] : 'Pelanggan';
      $waktuPesan = strtotime((string) ($p['waktu_pesan'] ?? ''));
      $isNew = $waktuPesan !== false && $waktuPesan >= time() - 600;
    ?>
    <article class="incoming-card<?= $isNew ? ' is-new' : '' ?>"
        data-order-id="<?= (int) $p['id_pesanan'] ?>"
        data-order-code="<?= esc($p['kode_pesanan'], 'attr') ?>"
        data-order-status="<?= esc($status, 'attr') ?>"
        data-order-queue="<?= esc(format_no_antrian($p['no_antrian'] ?? null), 'attr') ?>"
        data-order-method="<?= esc($metodeLabel, 'attr') ?>"
        data-order-customer="<?= esc($namaCustomer, 'attr') ?>"
        data-search="<?= esc($searchText($p)) ?>">

      <div class="incoming-row">
        <span class="qbadge"><?= format_no_antrian($p['no_antrian'] ?? null) ?></span>

        <div class="incoming-main">
          <div class="incoming-title">
            <span class="incoming-code"><?= esc($p['kode_pesanan']) ?></span>
            <?php if ($isNew && $isPending): ?><span class="new-chip">Baru</span><?php endif; ?>
          </div>
          <div class="incoming-sub">
            <span><?= esc($namaCustomer) ?></span>
            <span class="incoming-sep">·</span>
            <span>Meja <?= esc($mejaShort($p['nomor_meja'] ?? '')) ?></span>
          </div>
        </div>

        <div class="incoming-price">Rp <?= number_format((float) $p['total_bayar'], 0, ',', '.') ?></div>
      </div>

      <div class="incoming-foot">
        <span class="method <?= $metodeClass ?>">
          <?php if ($metodeRaw !== ''): ?><svg class="i"><use href="#<?= $metodeIcon ?>"/></svg><?php endif; ?>
          <?= esc($metodeLabel) ?>
        </span>

        <span class="pill <?= $statusClass($p['status'] ?? null) ?>"><?= esc($p['status']) ?></span>

        <?php if ($isPending && $isTunai): ?>
          <span class="method-note warn">Perlu konfirmasi</span>
        <?php elseif ($isPending && $isQris): ?>
          <span class="method-note info">Menunggu customer</span>
        <?php elseif ($status === 'Kadaluarsa'): ?>
          <span class="method-note warn">Pesanan ID <?= (int) $p['id_pesanan'] ?> kadaluarsa</span>
        <?php endif; ?>

        <span class="incoming-time">
          <svg class="i"><use href="#i-clock"/></svg>
          <?= date('H:i', strtotime($p['waktu_pesan'])) ?>
        </span>

        <?php if ($isPending && $isTunai): ?>
          <a class="mini-link" href="<?= site_url('kasir/antrean') ?>">Konfirmasi <svg class="i"><use href="#i-chev"/></svg></a>
        <?php endif; ?>
      </div>
    </article>
  <?php endforeach; ?>
<?php endif; ?>
