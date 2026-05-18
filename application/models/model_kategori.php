<?php 

class Model_kategori extends CI_Model{
    public function data_kopi(){
        return $this->db->get_where('tb_barang', array('kategori' => 'kopi'));
    }

    public function data_bukankopi(){
        return $this->db->get_where('tb_barang', array('kategori' => 'bukankopi'));
    }

    public function data_makanan(){
        return $this->db->get_where('tb_barang', array('kategori' => 'makanan'));
    }

    public function data_cemilan(){
        return $this->db->get_where('tb_barang', array('kategori' => 'cemilan'));
    }

    public function data_merchandise(){
        return $this->db->get_where('tb_barang', array('kategori' => 'merchandise'));
    }
}