<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        check_access();
    }

    public function index()
    {
        $data['judul']      = 'Dashboard';
        $data['menu']       = 'dashboard';
        $data['total']      = $this->db->count_all('pemesanan');
        $data['menunggu']   = $this->db->where('status', 'menunggu')->count_all_results('pemesanan');
        $data['konfirmasi'] = $this->db->where('status', 'dikonfirmasi')->count_all_results('pemesanan');
        $data['selesai']    = $this->db->where('status', 'selesai')->count_all_results('pemesanan');
        $data['layanan']    = $this->db->count_all('layanan');

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('admin/layout/footer');
    }
}