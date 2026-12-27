<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Beranda extends CI_Controller {

    public function index()
    {
        $data['layanan'] = $this->db
            ->get_where('layanan', ['status' => 'aktif'])
            ->result_array();

        $this->load->view('publik/beranda', $data);
    }
}