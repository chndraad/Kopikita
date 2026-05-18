<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Search extends CI_Controller {
    
    public function index() {
        $query = $this->input->get('query'); // Mengambil nilai kueri dari input GET
        
        // Memuat model yang berinteraksi dengan database
        $this->load->model('model_item');
        
        // Mengambil barang yang sesuai dengan kueri
        $data['tb_barang'] = $this->model_item->cari_item($query);
        
        // Memuat view dan meneruskan data
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('hasil_pencarian', $data);
        $this->load->view('templates/footer');
    }
}
?>
