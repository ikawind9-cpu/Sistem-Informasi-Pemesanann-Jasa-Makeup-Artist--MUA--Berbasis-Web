<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Booking extends CI_Controller {

    public function index($id = 0)
    {
        $data['layanan'] = $this->db
            ->get_where('layanan', ['id_layanan' => $id, 'status' => 'aktif'])
            ->row_array();
        if (!$data['layanan']) {
            show_404();
        }
        $this->load->view('publik/booking', $data);
    }

    public function simpan()
    {
        if ($this->input->method() !== 'post') {
            redirect('');
        }

        $id = (int) $this->input->post('id_layanan');
        $layanan = $this->db
            ->get_where('layanan', ['id_layanan' => $id, 'status' => 'aktif'])
            ->row_array();
        if (!$layanan) {
            show_404();
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('nama', 'Nama', 'required|max_length[100]');
        $this->form_validation->set_rules('no_hp', 'No HP', 'required|numeric|max_length[20]');
        $this->form_validation->set_rules('email', 'Email', 'valid_email|max_length[100]');
        $this->form_validation->set_rules('tanggal_acara', 'Tanggal', 'required');
        $this->form_validation->set_rules('jam_acara', 'Jam', 'required');
        $this->form_validation->set_rules('lokasi', 'Lokasi', 'required');

        $tanggal = $this->input->post('tanggal_acara', TRUE);

        if (!$this->form_validation->run() || $tanggal < date('Y-m-d')) {
            $this->session->set_flashdata('error', 'Data belum benar. Cek No HP (angka saja), email, dan tanggal.');
            redirect('booking/index/' . $id);
        }

        $kode = 'MKV-' . strtoupper(substr(md5(uniqid('', TRUE)), 0, 8));

        $this->db->trans_start();
        $this->db->insert('pelanggan', [
            'nama'   => $this->input->post('nama', TRUE),
            'no_hp'  => $this->input->post('no_hp', TRUE),
            'email'  => $this->input->post('email', TRUE),
            'alamat' => $this->input->post('lokasi', TRUE)
        ]);
        $this->db->insert('pemesanan', [
            'kode_booking'  => $kode,
            'id_pelanggan'  => $this->db->insert_id(),
            'id_layanan'    => $id,
            'tanggal_acara' => $tanggal,
            'jam_acara'     => $this->input->post('jam_acara', TRUE),
            'lokasi'        => $this->input->post('lokasi', TRUE),
            'catatan'       => $this->input->post('catatan', TRUE),
            'total_harga'   => $layanan['harga']
        ]);
        $this->db->trans_complete();

        $this->session->set_flashdata('kode', $kode);
        redirect('booking/sukses');
    }

    public function sukses()
    {
        if (!$this->session->flashdata('kode')) {
            redirect('');
        }
        $this->load->view('publik/sukses');
    }
}