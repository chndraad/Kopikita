<?php 

class Kategori extends CI_Controller{
    public function kopi()
    {
        $data['kopi'] = $this->model_kategori->data_kopi()->result();
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('kopi', $data);
        $this->load->view('templates/footer');
    }

    public function bukankopi()
    {
        $data['bukankopi'] = $this->model_kategori->data_bukankopi()->result();
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('bukankopi', $data);
        $this->load->view('templates/footer');
    }

    public function makanan()
    {
        $data['makanan'] = $this->model_kategori->data_makanan()->result();
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('makanan', $data);
        $this->load->view('templates/footer');
    }

    public function cemilan()
    {
        $data['cemilan'] = $this->model_kategori->data_cemilan()->result();
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('cemilan', $data);
        $this->load->view('templates/footer');
    }

    public function merchandise()
    {
        $data['merchandise'] = $this->model_kategori->data_merchandise()->result();
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('merchandise', $data);
        $this->load->view('templates/footer');
    }
}