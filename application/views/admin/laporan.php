<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Laporan Kopi Kita</h1>
<p class="mb-4">Dibawah Ini Merupakan Data Laporan Dari Kopi Kita!!</a></p>
<a href="<?php echo base_url() . 'admin/laporan/exportToPdf'; ?>" class="d-none d-sm-inline-block btn btn-sm btn-danger shadow-sm mb-4"><i class="fas fa-download fa-sm text-white-50"></i> Download Laporan</a>


<!-- DataTales Example -->
<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-danger">Laporan</h6>
    
  </div>
  <div class="card-body">
    <div class="table-responsive">
    <?php if (!empty($laporan)) : ?>
      <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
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
        </tbody>
      </table>
      <?php else : ?>
        <p>Data invoice tidak ada.</p>
    <?php endif; ?>
    </div>
  </div>
</div>

</div>


<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

</div>
<!-- End of Content Wrapper -->