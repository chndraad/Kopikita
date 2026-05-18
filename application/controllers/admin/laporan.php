<?php 
class Laporan extends CI_Controller{

    public function index()
    {
        $data['laporan'] = $this->model_laporan->tampil_data_laporan();
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/laporan', $data);
        $this->load->view('templates_admin/footer');
    }

    function __construct()
    {
        parent::__construct();
    }

    function exportToPdf()
    {
        $this->load->library('pdfgenerator');
        $data['title'] = "Laporan Penjualan";
        $data['laporan'] = $this->model_laporan->tampil_data_laporan();
        $data['jumlah_harga'] = array_sum(array_column($data['laporan'], 'harga'));
        $file_pdf = $data['title'];
        $paper = 'A4';
        $orientation = "portrait";
        $html = $this->load->view('admin/table_pdf', $data, true);
        $this->pdfgenerator->generate($html, $file_pdf, $paper, $orientation);
    }
}