<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pemesanan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        check_access();
    }

    public function index()
    {
        $data['judul'] = 'Kelola Pemesanan';
        $data['menu']  = 'pemesanan';
        $data['pemesanan'] = $this->db
            ->select('pemesanan.*, pelanggan.nama, pelanggan.no_hp, layanan.nama_layanan')
            ->from('pemesanan')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pemesanan.id_pelanggan')
            ->join('layanan', 'layanan.id_layanan = pemesanan.id_layanan')
            ->order_by('tanggal_acara', 'DESC')
            ->get()
            ->result_array();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/pemesanan/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function status($id)
    {
        $status = $this->input->post('status', TRUE);
        $boleh  = ['menunggu', 'dikonfirmasi', 'selesai', 'dibatalkan'];

        if (in_array($status, $boleh)) {
            $this->db->where('id_pemesanan', $id)->update('pemesanan', ['status' => $status]);
            $this->session->set_flashdata('sukses', 'Status pemesanan diperbarui.');
        }
        redirect('admin/pemesanan');
    }
}