<div class="box">
    <div class="box-header">
        <h1>Pemasukan dan Pengeluaran</h1>
        <div class="actions no-print">
            <button type="button" onclick="window.print()" class="btn btn-sm">Cetak</button>
            <a href="<?= esc($baseUrl . '?' . http_build_query([
                'period'     => $period,
                'start_date' => $startDate,
                'end_date'   => $endDate,
                'export'     => 'csv',
            ])) ?>" class="btn btn-sm">Ekspor CSV</a>
        </div>
    </div>

    <form action="<?= esc($baseUrl) ?>" method="get" class="form-inline no-print" style="margin-bottom:14px;">
        <div class="form-group">
            <label for="period">Periode</label>
            <select id="period" name="period">
                <option value="7d" <?= $period === '7d' ? 'selected' : '' ?>>7 Hari Terakhir</option>
                <option value="month" <?= $period === 'month' ? 'selected' : '' ?>>Bulan Ini</option>
                <option value="custom" <?= $period === 'custom' ? 'selected' : '' ?>>Rentang Tanggal (Maks 31 Hari)</option>
            </select>
        </div>
        <div class="form-group">
            <label for="start_date">Dari</label>
            <input type="date" id="start_date" name="start_date" value="<?= esc($startDate) ?>">
        </div>
        <div class="form-group">
            <label for="end_date">Sampai</label>
            <input type="date" id="end_date" name="end_date" value="<?= esc($endDate) ?>">
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
    </form>

    <?php if (! empty($errorMsg)): ?>
        <div class="alert alert-error"><?= esc($errorMsg) ?></div>
    <?php endif; ?>

    <?php if (! $cashflow['has_data']): ?>
        <div class="alert">Tidak ada data pada periode ini.</div>
    <?php else: ?>
        <div class="chart-box" style="margin-bottom:16px;">
            <div class="chart-legend">
                <span class="legend-item"><span class="legend-swatch" style="background:#1e4d6b;"></span> Pemasukan</span>
                <span class="legend-item"><span class="legend-swatch" style="background:#4a515d;"></span> Pengeluaran</span>
            </div>
            <div id="cashflow-chart-container" data-series="<?= esc(json_encode($cashflow['rows']), 'attr') ?>" style="position:relative;">
                <div id="chart-tooltip" class="chart-tooltip"></div>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th class="text-right">Pemasukan</th>
                        <th class="text-right">Pengeluaran</th>
                        <th class="text-right">Selisih</th>
                        <th>Status Laporan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cashflow['rows'] as $row): ?>
                        <tr>
                            <td>
                                <a href="<?= esc($baseUrl . '?' . http_build_query([
                                    'period'      => $period,
                                    'start_date'  => $startDate,
                                    'end_date'    => $endDate,
                                    'detail_date' => $row['date'],
                                ])) ?>"><?= esc($row['label']) ?></a>
                            </td>
                            <td class="text-right"><?= format_rupiah($row['income']) ?></td>
                            <td class="text-right"><?= format_rupiah($row['expense']) ?></td>
                            <td class="text-right"><?= format_rupiah($row['net']) ?></td>
                            <td>
                                <?php if ($row['report_status']): ?>
                                    <span class="status-label"><?= esc(label_status($row['report_status'])) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">Belum Ada</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td>Total</td>
                        <td class="text-right"><?= format_rupiah($cashflow['total_income']) ?></td>
                        <td class="text-right"><?= format_rupiah($cashflow['total_expense']) ?></td>
                        <td class="text-right"><?= format_rupiah($cashflow['total_net']) ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php if (! empty($detail)): ?>
<div class="box">
    <div class="box-header">
        <h2>Detail Tanggal <?= format_tanggal($detail['date']) ?></h2>
        <span class="text-muted">Check-In: <?= esc($detail['checkinCount']) ?> | Check-Out: <?= esc($detail['checkoutCount']) ?></span>
    </div>

    <div class="grid-2">
        <div>
            <h3>Pembayaran Diterima</h3>
            <table>
                <thead>
                    <tr><th>Booking</th><th>Tamu</th><th>Kamar</th><th class="text-right">Jumlah</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($detail['payments'])): ?>
                        <tr><td colspan="4" class="text-muted">Tidak ada pembayaran berhasil pada tanggal ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($detail['payments'] as $p): ?>
                            <tr>
                                <td>#<?= esc($p['booking_id']) ?></td>
                                <td><?= esc($p['guest_name']) ?></td>
                                <td><?= esc($p['room_number']) ?></td>
                                <td class="text-right"><?= format_rupiah($p['amount']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div>
            <h3>Pengeluaran & Refund</h3>
            <table>
                <thead>
                    <tr><th>Jenis / Kategori</th><th>Keterangan</th><th class="text-right">Jumlah</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($detail['refunds']) && empty($detail['expenses'])): ?>
                        <tr><td colspan="3" class="text-muted">Tidak ada pengeluaran atau refund pada tanggal ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($detail['refunds'] as $rf): ?>
                            <tr>
                                <td>Refund</td>
                                <td>Booking #<?= esc($rf['booking_id']) ?> (<?= esc($rf['guest_name']) ?>)</td>
                                <td class="text-right"><?= format_rupiah($rf['amount']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php foreach ($detail['expenses'] as $ex): ?>
                            <tr>
                                <td><?= esc($ex['category']) ?></td>
                                <td><?= esc($ex['description']) ?></td>
                                <td class="text-right"><?= format_rupiah($ex['amount']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if (! empty($detail['reports'])): ?>
        <div style="margin-top:12px;">
            <h3>Laporan Karyawan</h3>
            <?php foreach ($detail['reports'] as $rep): ?>
                <div style="margin-bottom:6px;">
                    <strong><?= esc($rep['creator_name']) ?></strong>
                    (<span class="status-label"><?= esc(label_status($rep['status'])) ?></span>):
                    <?= esc($rep['summary']) ?>
                    <?php if (! empty($isManager)): ?>
                        <a href="<?= site_url('manajer/laporan-harian/' . $rep['id']) ?>" class="btn btn-sm">Verifikasi</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>
