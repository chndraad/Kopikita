<?php
class Model_item extends CI_Model {
    
    public function cari_item($query) {
        $this->db->like('nama_brg', $query); // 'nama_brg' adalah nama kolom dalam tabel 'tb_barang'
        $query = $this->db->get('tb_barang'); // 'tb_barang' adalah nama tabel
        return $query->result();
    }
}
?>
