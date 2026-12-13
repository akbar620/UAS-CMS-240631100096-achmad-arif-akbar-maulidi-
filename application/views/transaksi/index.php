<?php function rp($n) { return ($n < 0 ? '-' : '') . 'Rp ' . number_format(abs($n), 0, ',', '.'); } ?>

<?php if ($this->session->flashdata('pesan')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('pesan') ?></div>
<?php endif; ?>

<div class="row g-3 mb-4">
<?php $i = 0; foreach (array('pemasukan', 'pengeluaran') as $jenis): foreach ($kartu as $periode => $k): ?>
    <div class="col-sm-6 col-xl-3">
        <div class="kartu w<?= $i++ ?>">
            <div><?= $periode == 'Seluruh' ? 'Seluruh '.ucfirst($jenis) : ucfirst($jenis).' '.$periode ?></div>
            <h4><?= rp($k[$jenis]) ?></h4>
        </div>
    </div>
<?php endforeach; endforeach; ?>
</div>

<div class="alert alert-light shadow-sm">Saldo saat ini: <strong><?= rp($pemasukan - $pengeluaran) ?></strong></div>

<div class="row g-3 mb-4">
    <div class="col-lg-6"><div class="card"><div class="card-body">
        <h6>Grafik keuangan per bulan tahun ini</h6><canvas id="bulanan"></canvas>
    </div></div></div>
    <div class="col-lg-6"><div class="card"><div class="card-body">
        <h6>Grafik keuangan per tahun</h6><canvas id="tahunan"></canvas>
    </div></div></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
function grafik(id, label, data) {
    new Chart(document.getElementById(id), {
        type: 'bar',
        data: { labels: label, datasets: [
            { label: 'Pemasukan', data: data.map(d => d.pemasukan), backgroundColor: '#86efac' },
            { label: 'Pengeluaran', data: data.map(d => d.pengeluaran), backgroundColor: '#f87171' }
        ]}
    });
}
grafik('bulanan', ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'], <?= json_encode(array_values($bulanan)) ?>);
grafik('tahunan', <?= json_encode(array_keys($tahunan)) ?>, <?= json_encode(array_values($tahunan)) ?>);
</script>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h5 class="mb-0" id="transaksi">Data transaksi</h5>
    <a href="<?= site_url('transaksi/tambah') ?>" class="btn btn-primary">Catat transaksi</a>
</div>

<div class="table-responsive">
<table class="table table-hover mb-0">
    <tr><th>No</th><th>Tanggal</th><th>Jenis</th><th>Kategori</th><th>Keterangan</th><th>Nominal</th><th>Aksi</th></tr>
    <?php if (!$transaksi): ?>
        <tr><td colspan="7" class="text-center">Belum ada data. Klik "Catat transaksi".</td></tr>
    <?php endif; ?>
    <?php $no = 1; foreach ($transaksi as $t): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= date('d/m/Y', strtotime($t->tanggal)) ?></td>
        <td><span class="badge bg-<?= $t->jenis == 'pemasukan' ? 'success' : 'danger' ?>"><?= ucfirst($t->jenis) ?></span></td>
        <td><?= html_escape($t->kategori) ?></td>
        <td><?= html_escape($t->keterangan) ?></td>
        <td class="text-nowrap"><?= rp($t->nominal) ?></td>
        <td class="text-nowrap">
            <a href="<?= site_url('transaksi/edit/'.$t->id) ?>" class="btn btn-warning btn-sm">Ubah</a>
            <?= form_open('transaksi/hapus/'.$t->id, array('class' => 'd-inline', 'onsubmit' => "return confirm('Yakin ingin menghapus data ini?')")) ?>
                <button class="btn btn-danger btn-sm">Hapus</button>
            <?= form_close() ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
