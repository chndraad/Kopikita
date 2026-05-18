<?php 

class Dashboard_admin extends CI_Controller{
    public function __construct(){
        parent::__construct();

        if($this->session->userdata('role_id') != '1'){
            $this->session->set_flashdata('pesan','<div
            class="alert alert-danger alert-dismissible fade show" role="alert">
            Anda Belum Login! <button type="button" class="close"
            data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
            </div>');
            redirect('auth/login');
        }
    }
    public function index(){
        $data['invoice'] = $this->model_invoice->tampil_data();
        // Memanggil model model_invoice untuk mendapatkan data invoice.
        $data['penjualan'] = $this->model_laporan->tampil_data_laporan();
        // Memanggil model model_laporan untuk mendapatkan data penjualan.
        $data['jumlah_harga'] = array_sum(array_column($data['penjualan'], 'harga'));
        $data['jumlah_pembeli'] = count($data['invoice']);
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/dashboard', $data);
        $this->load->view('templates_admin/footer');
    }
}