<head>
    <title><?= $title; ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<!-- Begin Page Content -->
<div class="container-fluid">

<!-- DataTales Example -->
<div class="container">
        <h2 class="text-center">Laporan Kopi Kita</h2>
        <?php if (!empty($laporan)) : ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($laporan as $value) : ?>
                <tr>
                    <td><?php echo $value->id ?></td>
                    <td><?php echo $value->nama_brg ?></td>
                    <td><?php echo $value->jumlah ?></td>
                    <td><?php echo $value->harga * $value->jumlah ?></td>
                </tr>
                 <?php endforeach; ?>
            </table>
            <?php else : ?>
            <p>Data invoice tidak ada.</p>
        <?php endif; ?>
        <p>Total Penjualan: <?php echo $jumlah_harga ?></p>
    </div>
</div>


<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

</div>
<!-- End of Content Wrapper -->