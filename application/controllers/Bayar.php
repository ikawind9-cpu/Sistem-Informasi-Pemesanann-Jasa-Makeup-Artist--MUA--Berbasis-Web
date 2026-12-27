<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bayar extends CI_Controller {

    public function index($kode = '')
    {
        $data['pesanan'] = $this->ambil($kode);
        $this->load->view('publik/bayar', $data);
    }

    public function simpan($kode = '')
    {
        $pesanan = $this->ambil($kode);

        if ($this->input->method() !== 'post' || $pesanan['status'] !== 'dikonfirmasi') {
            redirect('bayar/index/' . $pesanan['kode_booking']);
        }

        $this->load->library('upload', [
            'upload_path'   => './uploads/bukti/',
            'allowed_types' => 'jpg|jpeg|png',
            'max_size'      => 2048,
            'encrypt_name'  => TRUE
        ]);

        if (!$this->upload->do_upload('bukti')) {
            $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
        } else {
            $this->db->where('id_pemesanan', $pesanan['id_pemesanan'])
                     ->update('pemesanan', ['bukti_bayar' => $this->upload->data('file_name')]);
            $this->session->set_flashdata('sukses', 'Bukti bayar terkirim. Tunggu konfirmasi admin.');
        }
        redirect('bayar/index/' . $pesanan['kode_booking']);
    }

    private function ambil($kode)
    {
        $pesanan = $this->db->get_where('pemesanan', ['kode_booking' => $kode])->row_array();
        if (!$pesanan) {
            show_404();
        }
        return $pesanan;
    }
}