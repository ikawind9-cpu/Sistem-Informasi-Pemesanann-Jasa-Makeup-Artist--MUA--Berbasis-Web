<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        check_access();
    }

    public function index()
    {
        $data['judul'] = 'Data Pelanggan';
        $data['menu']  = 'pelanggan';
        $data['pelanggan'] = $this->db
            ->select('pelanggan.*, COUNT(pemesanan.id_pemesanan) AS jumlah_pesanan')
            ->from('pelanggan')
            ->join('pemesanan', 'pemesanan.id_pelanggan = pelanggan.id_pelanggan', 'left')
            ->group_by('pelanggan.id_pelanggan')
            ->order_by('pelanggan.nama', 'ASC')
            ->get()
            ->result_array();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/pelanggan/index', $data);
        $this->load->view('admin/layout/footer');
    }
}