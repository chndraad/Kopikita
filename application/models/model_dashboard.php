<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_dashboard extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // Function to get total penjualan
    public function get_total_penjualan()
    {
        // Contoh query untuk mengambil total penjualan dari database
        $query = $this->db->query("SELECT SUM(total_harga) AS total_penjualan FROM penjualan");

        if ($query->num_rows() > 0) {
            return $query->row()->total_penjualan;
        } else {
            return 0;
        }
    }

    // Function to get total stok barang
    public function get_total_stok()
    {
        // Contoh query untuk mengambil total stok barang dari database
        $query = $this->db->query("SELECT SUM(stok) AS total_stok FROM barang");

        if ($query->num_rows() > 0) {
            return $query->row()->total_stok;
        } else {
            return 0;
        }
    }

}
?>
