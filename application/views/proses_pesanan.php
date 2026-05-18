<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Proses Pesanan</title>
</head>
<body>

<h1>Selamat, pesanan Anda telah berhasil diproses!</h1>

<h2>Informasi Invoice</h2>
<?php if (!empty($invoice)): ?>
    <p>ID Invoice: <?php echo $invoice->id ?></p>
    <p>Nama Pelanggan: <?php echo $invoice->nama ?></p>
    <p>Keterangan: <?php echo $invoice->keterangan ?></p>
    <p>Tanggal Pesan: <?php echo $invoice->tgl_pesan ?></p>
    <p>Batas Bayar: <?php echo $invoice->batas_bayar ?></p>

    <h2>Daftar Pesanan</h2>
    <?php if (!empty($pesanan)): ?>
        <table border="1">
            <thead>
                <tr>
                    <th>ID Barang</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pesanan as $item): ?>
                    <tr>
                        <td><?php echo $item->id_brg; ?></td>
                        <td><?php echo $item->nama_brg; ?></td>
                        <td><?php echo $item->jumlah; ?></td>
                        <td><?php echo $item->harga; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Belum ada pesanan.</p>
    <?php endif; ?>

    <?php else: ?>
    <p>Data invoice tidak ditemukan.</p>
<?php endif; ?>

</body>
</html>
