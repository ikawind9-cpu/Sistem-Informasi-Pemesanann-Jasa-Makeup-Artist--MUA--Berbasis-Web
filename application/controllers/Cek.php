<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cek extends CI_Controller {

    public function index()
    {
        $kode = trim((string) $this->input->get('kode', TRUE));
        $data['kode'] = $kode;
        $data['pesanan'] = null;

        if ($kode !== '') {
            $data['pesanan'] = $this->db
                ->select('pemesanan.*, layanan.nama_layanan')
                ->from('pemesanan')
                ->join('layanan', 'layanan.id_layanan = pemesanan.id_layanan')
                ->where('kode_booking', $kode)
                ->get()
                ->row_array();
        }

        $this->load->view('publik/cek', $data);
    }
}