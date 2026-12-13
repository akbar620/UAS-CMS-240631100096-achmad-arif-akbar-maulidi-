<div class="card mx-auto" style="max-width: 560px">
<div class="card-body">
    <h4><?= $judul ?></h4>
    <?= validation_errors('<div class="alert alert-danger py-2">', '</div>') ?>

    <?= form_open() ?>
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control mb-3"
               value="<?= set_value('tanggal', $t ? $t->tanggal : date('Y-m-d')) ?>">

        <label class="form-label">Jenis</label>
        <select name="jenis" class="form-select mb-3">
            <?php foreach (array('pengeluaran', 'pemasukan') as $j): ?>
                <option value="<?= $j ?>" <?= set_select('jenis', $j, $t && $t->jenis == $j) ?>><?= ucfirst($j) ?></option>
            <?php endforeach; ?>
        </select>

        <label class="form-label">Kategori</label>
        <input type="text" name="kategori" class="form-control mb-3" placeholder="Makan, Transport, Kiriman"
               value="<?= set_value('kategori', $t ? $t->kategori : '') ?>">

        <label class="form-label">Keterangan</label>
        <input type="text" name="keterangan" class="form-control mb-3"
               value="<?= set_value('keterangan', $t ? $t->keterangan : '') ?>">

        <label class="form-label">Nominal (Rp)</label>
        <input type="number" name="nominal" class="form-control mb-3"
               value="<?= set_value('nominal', $t ? $t->nominal : '') ?>">

        <button class="btn btn-primary">Simpan</button>
        <a href="<?= site_url() ?>" class="btn btn-secondary">Batal</a>
    <?= form_close() ?>
</div>
</div>
