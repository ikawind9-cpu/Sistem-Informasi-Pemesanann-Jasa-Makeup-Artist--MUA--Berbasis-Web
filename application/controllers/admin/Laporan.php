<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        check_access();
    }

    public function index()
    {
        $dari   = $this->input->get('dari', TRUE) ?: date('Y-m-01');
        $sampai = $this->input->get('sampai', TRUE) ?: date('Y-m-t');

        $data['judul']  = 'Laporan';
        $data['menu']   = 'laporan';
        $data['dari']   = $dari;
        $data['sampai'] = $sampai;
        $data['laporan'] = $this->db
            ->select('pemesanan.*, pelanggan.nama, layanan.nama_layanan')
            ->from('pemesanan')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pemesanan.id_pelanggan')
            ->join('layanan', 'layanan.id_layanan = pemesanan.id_layanan')
            ->where('tanggal_acara >=', $dari)
            ->where('tanggal_acara <=', $sampai)
            ->order_by('tanggal_acara', 'ASC')
            ->get()
            ->result_array();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/laporan/index', $data);
        $this->load->view('admin/layout/footer');
    }
}