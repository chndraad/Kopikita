<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>

</div>

<!-- Content Row -->
<div class="row">

  <!-- Persentase Penjualan -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-primary shadow h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Persentase Penjualan</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">
              <?php 
                // Hitung persentase penjualan berdasarkan data dari database
                // $total_penjualan = 40000; // Contoh nilai total penjualan dari database
                $target_penjualan = 10000000; // Contoh nilai target penjualan
                $persentase_penjualan = ($jumlah_harga / $target_penjualan) * 100;
                echo number_format($persentase_penjualan, 2) . '%';
              ?>
            </div>
          </div>
          <div class="col-auto">
            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Jumlah Pembeli -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-info shadow h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Jumlah Pembeli</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $jumlah_pembeli ?></div>
          </div>
          <div class="col-auto">
            <i class="fas fa-user fa-2x text-gray-300"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="card shadow mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-danger">Misi Perusahaan</h6>
                </div>
                <div class="card-body">
                  <div class="text-center">
                    <img class="img-fluid px-3 px-sm-4 mt-3 mb-4" style="width: 25rem;" src="img/undraw_posting_photo.svg" alt="">
                  </div>
                  <p>Menjadi penggerak utama dalam memperkenalkan kebudayaan kopi yang berkualitas, memberikan pengalaman unik, dan mendukung keberlanjutan industri kopi di Indonesia.</p>
                </div>
              </div>
              
              <div class="card shadow mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-danger">Visi Perusahaan</h6>
                </div>
                <div class="card-body">
                  <div class="text-center">
                    <img class="img-fluid px-3 px-sm-4 mt-3 mb-4" style="width: 25rem;" src="img/undraw_posting_photo.svg" alt="">
                  </div>
                  <p> 1. Memberikan Pengalaman Kopi Terbaik: Menyajikan kopi berkualitas tinggi dengan rasa yang khas dan pengalaman pelanggan yang memuaskan.<br>

                      2. Pendidikan dan Pelatihan: Mengedukasi masyarakat tentang proses dan nilai-nilai kopi yang berkualitas serta melatih barista yang profesional.<br>

                      3. Dukungan pada Petani Kopi Lokal: Mendorong keberlanjutan industri kopi dengan membeli langsung dari petani lokal, memberikan harga yang adil, dan   
                        mempromosikan praktik pertanian yang berkelanjutan.<br>

                      4. Inovasi Produk: Terus mengembangkan produk kopi dan minuman inovatif untuk memenuhi kebutuhan pasar yang beragam.<br>

                      5. Komitmen terhadap Kualitas: Mengutamakan kualitas dalam setiap langkah produksi, dari pemilihan biji kopi hingga penyajian kepada pelanggan.</p>
              
                </div>
              </div>


        </div>
      </div>
    </div>
  </div>
</div>

<!-- Content Row -->
  <!-- Illustrations -->

</div>
<!-- /.container-fluid -->
