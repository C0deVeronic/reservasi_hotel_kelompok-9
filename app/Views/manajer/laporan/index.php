<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box">
    <div class="box-header">
        <h1>Laporan Reservasi & Keuangan</h1>
        <div class="actions no-print">
            <button type="button" onclick="window.print()" class="btn btn-sm">Cetak</button>
            <a href="<?= site_url('manajer/laporan?' . http_build_query(['start_date' => $startDate, 'end_date' => $endDate, 'export' => 'csv'])) ?>" class="btn btn-sm">Ekspor CSV</a>
        </div>
    </div>

    <form action="<?= site_url('manajer/laporan') ?>" method="get" class="form-inline no-print" style="margin-bottom:16px;">
        <div class="form-group">
            <label for="start_date">Dari Tanggal</label>
            <input type="date" id="start_date" name="start_date" value="<?= esc($startDate) ?>" required>
        </div>
        <div class="form-group">
            <label for="end_date">Sampai Tanggal</label>
            <input type="date" id="end_date" name="end_date" value="<?= esc($endDate) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
    </form>

    <div class="grid-3" style="margin-bottom:16px;">
        <div class="stat-card">
            <div class="stat-label">Total Reservasi</div>
            <div class="stat-value"><?= esc(count($bookings)) ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Pembayaran Berhasil (+Pajak 10%)</div>
            <div class="stat-value"><?= format_rupiah($totalBerhasil) ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Refund</div>
            <div class="stat-value"><?= format_rupiah($totalRefund) ?></div>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tamu</th>
                    <th>Kamar</th>
                    <th>Check-In</th>
                    <th>Check-Out</th>
                    <th class="text-right">Harga Kamar</th>
                    <th class="text-right">Tagihan (+Pajak 10%)</th>
                    <th>Status Booking</th>
                    <th>Status Bayar</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                    <tr><td colspan="9" class="text-center text-muted">Tidak ada data pada periode ini.</td></tr>
                <?php else: ?>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td>#<?= esc($b['id']) ?></td>
                            <td><?= esc($b['guest_name']) ?></td>
                            <td><?= esc($b['room_number']) ?> (<?= esc($b['type_name']) ?>)</td>
                            <td><?= format_tanggal($b['check_in']) ?></td>
                            <td><?= format_tanggal($b['check_out']) ?></td>
                            <td class="text-right"><?= format_rupiah($b['total_price']) ?></td>
                            <td class="text-right"><?= format_rupiah($b['payment_amount'] ?? ($b['total_price'] * 1.1)) ?></td>
                            <td><span class="status-label"><?= esc(label_status($b['status'])) ?></span></td>
                            <td><span class="status-label"><?= esc(label_status($b['payment_status'] ?? 'menunggu')) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
