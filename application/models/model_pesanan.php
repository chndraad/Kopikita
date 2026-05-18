<?php
class Model_pesanan extends CI_Model {
    public function get_pesanan($id_invoice) {
        $this->db->where('id_invoice', $id_invoice);
        return $this->db->get('tb_pesanan')->result();
    }

    public function get_invoice($id_invoice) {
        $this->db->where('id', $id_invoice);
        return $this->db->get('tb_invoice')->row();
    }
}
?>
