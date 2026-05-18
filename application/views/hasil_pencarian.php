<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian</title>
    <link href="<?php echo base_url('assets/css/style.css'); ?>" rel="stylesheet">
</head>
<body>
    
        <div class="container-fluid">
        <div class="card">
        <h5 class="card-header">Hasil Pencarian Barang</h5>
        <div class="card-body">
        <?php if (!empty($tb_barang)) { ?>
        
            <?php foreach ($tb_barang as $tb_brg) { ?>
                
                    <h2><?php echo $tb_brg->nama_brg; ?></h2>
                    <div class="col-md-8">
                    <table class="table">
                    <tr>
                    <td><strong>ID:</strong></td>
                    <td><?php echo $tb_brg->id_brg; ?></td>
                    </tr>

                    <tr>
                    <td><strong>Keterangan:</strong></td> 
                    <td><?php echo $tb_brg->keterangan; ?></td>
                    </tr>

                    <tr>
                    <td><strong>Kategori:</strong></td> 
                    <td><?php echo $tb_brg->kategori; ?></td>
                    </tr>

                    <tr>
                    <td><strong>Harga:</strong></td> 
                    <td><?php echo $tb_brg->harga; ?></td>
                    </tr>

                    <tr>
                    <td><strong>Stok:</strong></td> 
                    <td><?php echo $tb_brg->stok; ?></td>
                    </tr>

                    <tr>
                    <td><strong>Gambar:</strong></td> 
                    <td><img src="<?php echo base_url('uploads/' . $tb_brg->gambar); ?>" alt="<?php echo $tb_brg->nama_brg; ?>"></td>
                    </tr>
                    </table>
                    <?php echo anchor('dashboard/kembali/', '<div class="btn btn-sm btn-danger mb-2">Kembali</div>') ?>
               
                    <?php } ?>
                    <?php } else { ?>
                        <p>Tidak ada barang yang sesuai dengan pencarian anda atau stok tidak tersedia.</p>
                        <?php echo anchor('dashboard/kembali/', '<div class="btn btn-sm btn-danger mb-2">Kembali</div>') ?>
                    <?php } ?>
</div>
</div>
</div>

</body>
</html>
