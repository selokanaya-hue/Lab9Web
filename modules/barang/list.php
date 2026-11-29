<?php
$hasil = $conn->query('SELECT * FROM data_barang ORDER BY id_barang DESC');
?>
<section class="content">
    <h2>Data Barang</h2>
    <p><a class="btn" href="<?= e(url('barang/add')) ?>">+ Tambah Barang</a></p>
    <div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>No</th><th>Gambar</th><th>Nama</th><th>Kategori</th>
                <th>Harga Beli</th><th>Harga Jual</th><th>Diskon 10%</th><th>Stok</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($hasil->num_rows === 0): ?>
            <tr><td colspan="9">Belum ada data barang.</td></tr>
        <?php endif; ?>
        <?php $no = 1; while ($row = $hasil->fetch_assoc()): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>
                    <?php if (!empty($row['gambar'])): ?>
                        <img src="<?= e(base_url() . '/' . $row['gambar']) ?>" alt="<?= e($row['nama']) ?>" width="60">
                    <?php else: ?>-<?php endif; ?>
                </td>
                <td><?= e(ringkasTeks($row['nama'], 30)) ?></td>
                <td><?= e($row['kategori']) ?></td>
                <td><?= e(formatRupiah((float) $row['harga_beli'])) ?></td>
                <td><?= e(formatRupiah((float) $row['harga_jual'])) ?></td>
                <td><?= e(formatRupiah(hitungDiskon((float) $row['harga_jual']))) ?></td>
                <td><?= (int) $row['stok'] ?></td>
                <td class="aksi">
                    <a class="btn btn-small" href="<?= e(url('barang/edit', ['id' => $row['id_barang']])) ?>">Ubah</a>
                    <form method="post" action="<?= e(url('barang/delete')) ?>" onsubmit="return confirm('Hapus barang ini?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $row['id_barang'] ?>">
                        <button type="submit" class="btn btn-small btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>
</section>
