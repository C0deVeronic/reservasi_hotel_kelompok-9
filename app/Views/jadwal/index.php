<?= $this->extend($layout) ?>

<?= $this->section('content') ?>
<div class="box">
    <div class="box-header">
        <h1>Jadwal Ketersediaan Kamar</h1>
        <form action="<?= site_url('jadwal') ?>" method="get" class="form-inline no-print">
            <div class="form-group">
                <label for="bulan">Bulan</label>
                <input type="month" id="bulan" name="bulan" value="<?= esc($monthValue) ?>">
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
        </form>
    </div>

    <p class="text-muted">Sel berwarna menandakan kamar terisi (status Dikonfirmasi atau Check-In). Sel bertanda P/T menandakan kamar Perawatan atau Tidak Aktif.</p>

    <div class="table-wrap">
        <table class="schedule-table">
            <thead>
                <tr>
                    <th class="room-col">Kamar</th>
                    <?php for ($d = 1; $d <= $grid['daysInMonth']; $d++): ?>
                        <th><?= $d ?></th>
                    <?php endfor; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($grid['rooms'] as $r): ?>
                    <tr>
                        <td class="room-col">
                            <strong><?= esc($r['room_number']) ?></strong>
                            <span class="text-muted">(<?= esc($r['type_name']) ?>)</span>
                        </td>
                        <?php for ($d = 1; $d <= $grid['daysInMonth']; $d++): ?>
                            <?php $occ = $grid['occupied'][(int) $r['id']][$d] ?? null; ?>
                            <?php if ($occ): ?>
                                <td class="cell-occupied" title="Booking #<?= esc($occ['booking_id']) ?> (<?= esc(label_status($occ['status'])) ?>)">
                                    <?= $occ['status'] === 'check_in' ? 'IN' : 'OK' ?>
                                </td>
                            <?php elseif ($r['status'] !== 'tersedia'): ?>
                                <td class="cell-maint" title="<?= esc(label_status($r['status'])) ?>">
                                    <?= $r['status'] === 'perawatan' ? 'P' : 'T' ?>
                                </td>
                            <?php else: ?>
                                <td></td>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
