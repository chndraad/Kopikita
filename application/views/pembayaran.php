<div class="container-fluid">
    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
      
            <div class="btn btn-sm btn-warning">
                <?php 
                $grand_total = 0;
                if ($keranjang = $this->cart->contents())
                
                {
                    foreach ($keranjang as $item)
                    {
                        $grand_total = $grand_total + $item['subtotal'];
                    }
                
                echo "<h8>Total Pesanan Anda: Rp. ".number_format($grand_total,0,',','.');

                 ?>
            </div><br><br>
            <h3>Input Keterangan Pemesanan dan Pembayaran</h3>

            <form method="post" action="<?php echo base_url('dashboard/proses_pesanan') ?>">

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Nama Lengkap Pemesan" class="form-control">
            </div>

            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="no_telp" placeholder="Nomor Telepon Anda" class="form-control"> 
            </div>

            <div class="form-group">
                <label>Nomor Meja</label>
                <input type="text" name="no_meja" placeholder="Masukkan Nomor Meja Anda" class="form-control"> 
            </div>

                <div class="form-group">
                <label>Pemesanan</label>
                <select class="form-control">
                    <option>Makan Di Tempat</option>
                    <option>Dibawa Pulang</option>
                </select>
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <input type="text" name="keterangan" placeholder="Keterangan Terkait Pemesanan" class="form-control">
            </div>

            <div class="form-group">
                <label>Pilih Pembayaran</label>
                <select class="form-control">
                    <option>Tunai</option>
                    <option>BCA</option>
                    <option>MANDIRI</option>
                    <option>Shopeepay</option>
                </select>
            </div>

            <button type="submit" class="btn btn-sm btn-info mb-3">Pesan</button>
            
            <a href="<?php echo base_url('dashboard/detail_keranjang') ?>">
            <div class="btn btn-sm btn-danger mb-3">Kembali</div></a>
            </form>

            <?php 
            }else 
            {
                echo " <h8>Troli Belanja Anda Masih Kosong, Mohon Memesan Terlebih Dahulu!";
            }
            ?>
        </div>
        
        <div class="col-md-2"></div>
    </div>
</div>