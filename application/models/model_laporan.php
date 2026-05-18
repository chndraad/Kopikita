<?php 

class Model_laporan extends CI_Model{
    // public function index()
    // {
    //     date_default_timezone_set('Asia/Jakarta');
    //     $nama           = $this->input->post('nama');
    //     $keterangan     = $this->input->post('keterangan');

    //     $invoice = array (
    //         'nama'          => $nama,
    //         'keterangan'    => $keterangan,
    //         'tgl_pesan'     => date('Y-m-d H:i:s'), 
    //         'batas_bayar'   => date('Y-m-d H:i:s', mktime(date('H') + 1, date('i'), date('s'), date('m'), date('d'), date('Y'))),
    //     );

    //     $this->db->insert('tb_invoice', $invoice);
    //     $id_invoice = $this->db->insert_id();

    //     foreach ($this->cart->contents() as $item){
    //         $data = array (
    //             'id_invoice'        => $id_invoice,
    //             'id_brg'            => $item['id'],
    //             'nama_brg'          => $item['name'],
    //             'jumlah'            => $item['qty'],
    //             'harga'             => $item['price'],
    //         );

    //         $this->db->insert('tb_pesanan', $data);
    //     }

    //     return TRUE;
    // }

    public function tampil_data_laporan()
    {
        $result = $this->db->get('tb_pesanan');

        if ($result->num_rows() > 0){
            return $result->result();
        } else{
            return false;
        }
    }
}
    