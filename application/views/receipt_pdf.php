<!-- application/views/receipt_pdf.php -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pesanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            width: 100%;
            margin: 0 auto;
            padding: 20px;
        }
        h2 {
            text-align: center;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .table, .table th, .table td {
            border: 1px solid black;
        }
        .table th, .table td {
            padding: 10px;
            text-align: left;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Struk Pesanan</h2>
    <p><strong>ID Invoice:</strong> <?php echo $invoice->id; ?></p>
    <p><strong>Nama Pelanggan:</strong> <?php echo $invoice->nama; ?></p>
    <p><strong>Keterangan:</strong> <?php echo $invoice->keterangan; ?></p>
    <p><strong>Tanggal Pesan:</strong> <?php echo $invoice->tgl_pesan; ?></p>
    <p><strong>Batas Bayar:</strong> <?php echo $invoice->batas_bayar; ?></p>
    <table class="table">
        <thead>
            <tr>
                <th>ID Barang</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pesanan as $item) { ?>
                <tr>
                    <td><?php echo $item->id; ?></td>
                    <td><?php echo $item->nama_brg; ?></td>
                    <td><?php echo $item->jumlah; ?></td>
                    <td><?php echo $item->harga; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>
