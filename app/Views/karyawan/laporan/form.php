<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box" style="max-width:780px;">
    <div class="box-header">
        <h1><?= esc($title) ?></h1>
        <a href="<?= site_url('karyawan/laporan-harian') ?>" class="btn btn-sm">Kembali</a>
    </div>

    <?php if (! $report): ?>
        <form action="<?= site_url('karyawan/laporan-harian/create') ?>" method="get" class="form-inline" style="margin-bottom:16px;">
            <div class="form-group">
                <label for="pick_date">Pilih Tanggal Laporan</label>
                <input type="date" id="pick_date" name="report_date" value="<?= esc($reportDate) ?>" required>
            </div>
            <button type="submit" class="btn btn-sm">Muat Data Sistem</button>
        </form>
    <?php elseif (! empty($report['review_note'])): ?>
        <div class="alert alert-warn">
            <strong>Catatan Revisi Manajer:</strong> <?= esc($report['review_note']) ?>
        </div>
    <?php endif; ?>

    <form action="<?= $report ? site_url('karyawan/laporan-harian/' . $report['id'] . '/update') : site_url('karyawan/laporan-harian/store') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="report_date" value="<?= esc($reportDate) ?>">

        <div class="grid-3">
            <div class="form-group">
                <label>Tanggal Laporan</label>
                <input type="text" value="<?= format_tanggal($reportDate) ?>" readonly>
            </div>
            <div class="form-group">
                <label>Total Check-In (Otomatis)</label>
                <input type="number" value="<?= esc($recap['total_checkin']) ?>" readonly>
            </div>
            <div class="form-group">
                <label>Total Check-Out (Otomatis)</label>
                <input type="number" value="<?= esc($recap['total_checkout']) ?>" readonly>
            </div>
        </div>

        <div class="form-group">
            <label>Total Pemasukan Diterima Sistem (Otomatis, tidak dapat diedit)</label>
            <input type="text" value="<?= format_rupiah($recap['total_payment_received']) ?>" readonly>
        </div>

        <div class="form-group">
            <label for="summary">Ringkasan / Catatan Operasional</label>
            <textarea id="summary" name="summary" rows="3" required><?= old('summary', $report['summary'] ?? '') ?></textarea>
        </div>

        <div class="box-header" style="margin-top:16px;">
            <h2>Pengeluaran Operasional</h2>
            <button type="button" id="add-expense-row" class="btn btn-sm">+ Tambah Baris</button>
        </div>
        <div class="table-wrap" style="margin-bottom:14px;">
            <table>
                <thead>
                    <tr>
                        <th style="width:180px;">Kategori</th>
                        <th>Keterangan</th>
                        <th style="width:150px;">Jumlah (Rp)</th>
                        <th style="width:80px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="expense-rows">
                    <?php if (empty($expenses)): ?>
                        <tr>
                            <td><input type="text" name="exp_category[]" placeholder="Contoh: Kebersihan" maxlength="50"></td>
                            <td><input type="text" name="exp_description[]" placeholder="Keterangan pengeluaran" maxlength="150"></td>
                            <td><input type="number" name="exp_amount[]" min="0" step="100" value="0"></td>
                            <td><button type="button" class="btn btn-sm btn-danger remove-expense-row">Hapus</button></td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($expenses as $exp): ?>
                            <tr>
                                <td><input type="text" name="exp_category[]" value="<?= esc($exp['category']) ?>" maxlength="50" required></td>
                                <td><input type="text" name="exp_description[]" value="<?= esc($exp['description']) ?>" maxlength="150" required></td>
                                <td><input type="number" name="exp_amount[]" min="0" step="100" value="<?= esc($exp['amount']) ?>" required></td>
                                <td><button type="button" class="btn btn-sm btn-danger remove-expense-row">Hapus</button></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <button type="submit" class="btn btn-primary"><?= $report ? 'Simpan & Ajukan Ulang' : 'Kirim Laporan Harian' ?></button>
    </form>
</div>
<?= $this->endSection() ?>
