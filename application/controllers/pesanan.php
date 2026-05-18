<?php
// File: application/controllers/Pesanan.php

class Pesanan extends CI_Controller {
    
    public function berhasil()
    {
        // Ambil ID invoice terakhir yang berhasil
        $id_invoice = $this->session->userdata('id_invoice');

        // Load model Invoice_model
        $this->load->model('model_invoice');

        // Ambil data invoice dari database berdasarkan ID invoice
        $data['invoice'] = $this->model_invoice->ambil_id_invoice($id_invoice);

        // Ambil data pesanan dari database berdasarkan ID invoice
        $data['pesanan'] = $this->model_invoice->ambil_id_pesanan($id_invoice);
        
        // Load view dengan data invoice dan pesanan
        $this->load->view('templates/header');
        $this->load->view('proses_pesanan', $data);
        $this->load->view('templates/footer');
    }
}
