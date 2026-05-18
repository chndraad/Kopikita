<div class="container-fluid">
    <div id="carouselExampleIndicators" class="carousel slide">
        
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="<?php echo base_url('assets/img/slider_a.jpg') ?>" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="<?php echo base_url('assets/img/slider_b.jpg') ?>" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="<?php echo base_url('assets/img/slider_c.jpg') ?>" class="d-block w-100" alt="...">
            </div>
        </div>
        <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
            </button>
            <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>   
    </div>


    <div class="row text-center mt-4">

        <?php foreach ($bukankopi as $brg) : ?>

            <div class="card ml-2 mb-3" style="width: 15rem;">
                <img src="<?php echo base_url().'/uploads/'.$brg->gambar ?>" 
                class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title mb-1"><?php echo $brg->nama_brg ?></h5>
                    <small><?php echo $brg->keterangan ?></small>
                    <br>
                    <span class="badge badge-pill badge-dark mb-2">Rp. <?php echo number_format($brg->harga, 0,',','.') ?></span>
                    <br>
                    <?php echo anchor('dashboard/tambah_ke_keranjang/'.$brg->id_brg, '<div class="btn btn-sm btn-warning mb-2">Tambah Ke Troli</div>') ?>
                    
                    <?php echo anchor('dashboard/detail/'.$brg->id_brg, '<div class="btn btn-sm btn-info mb-2">Lihat</div>') ?>
                </div>
            </div>

        <?php endforeach; ?>
    </div>
</div>