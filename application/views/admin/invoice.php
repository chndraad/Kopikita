<div class="container-fluid">
    <h4>Invoice Pemesanan</h4>

    <?php if (!empty($invoice)) : ?>
        <table class="table table-bordered table-hover table-striped">
            <tr>
                <th>No</th>
                <th>Nama Pemesan</th>
                <th>Keterangan</th>
                <th>Tanggal Pemesanan</th>
                <th>Batas Pembayaran</th>
                <th colspan="2">Aksi</th>
            </tr>

            <?php foreach ($invoice as $key => $inv) : ?>
                <?php $i = $key+1 ?>
                <tr>
                    <td><?php echo $i++ ?></td>
                    <td><?php echo $inv->nama ?></td>
                    <td><?php echo $inv->keterangan ?></td>
                    <td><?php echo $inv->tgl_pesan ?></td>
                    <td><?php echo $inv->batas_bayar ?></td>
                    <td><?php echo anchor('admin/invoice/detail/'.$inv->id, '<div class="btn btn-sm btn-info">Detail</div>') ?></td>
                    <td>
                        <a href="<?php echo site_url('admin/invoice/hapusinvoice/'.$inv->id); ?>" class="btn btn-sm btn-danger">Hapus</a>
                        
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else : ?>
        <p>Data invoice tidak ada.</p>
    <?php endif; ?>
</div>
