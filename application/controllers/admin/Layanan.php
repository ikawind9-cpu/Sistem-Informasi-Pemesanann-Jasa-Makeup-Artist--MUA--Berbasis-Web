<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Layanan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        check_access();
    }

    public function index()
    {
        $data['judul']   = 'Kelola Layanan';
        $data['menu']    = 'layanan';
        $data['layanan'] = $this->db->get('layanan')->result_array();
        $this->tampil('admin/layanan/index', $data);
    }

    public function tambah()
    {
        $data['judul']   = 'Tambah Layanan';
        $data['menu']    = 'layanan';
        $data['layanan'] = null;
        $this->tampil('admin/layanan/form', $data);
    }

    public function edit($id)
    {
        $data['judul']   = 'Edit Layanan';
        $data['menu']    = 'layanan';
        $data['layanan'] = $this->db->get_where('layanan', ['id_layanan' => $id])->row_array();
        if (!$data['layanan']) {
            show_404();
        }
        $this->tampil('admin/layanan/form', $data);
    }

    public function simpan()
    {
        if ($this->input->method() !== 'post') {
            redirect('admin/layanan');
        }

        $id = $this->input->post('id_layanan');
        $isi = [
            'nama_layanan' => $this->input->post('nama_layanan', TRUE),
            'deskripsi'    => $this->input->post('deskripsi', TRUE),
            'harga'        => (int) $this->input->post('harga'),
            'durasi_menit' => (int) $this->input->post('durasi_menit'),
            'status'       => $this->input->post('status', TRUE)
        ];

                if (!empty($_FILES['foto']['name'])) {
            $this->load->library('upload', [
                'upload_path'   => './uploads/layanan/',
                'allowed_types' => 'jpg|jpeg|png|webp',
                'max_size'      => 2048,
                'encrypt_name'  => TRUE
            ]);

            if (!$this->upload->do_upload('foto')) {
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
                redirect('admin/layanan');
            }
            $isi['foto'] = $this->upload->data('file_name');
        }

        if ($id) {
            $this->db->where('id_layanan', $id)->update('layanan', $isi);
        } else {
            $this->db->insert('layanan', $isi);
        }

        $this->session->set_flashdata('sukses', 'Layanan berhasil disimpan.');
        redirect('admin/layanan');
    }

    public function hapus($id)
    {
        if ($this->input->method() !== 'post') {
            redirect('admin/layanan');
        }

        $dipakai = $this->db->where('id_layanan', $id)->count_all_results('pemesanan');
        if ($dipakai > 0) {
            $this->session->set_flashdata('error', 'Layanan sudah pernah dipesan. Ubah saja statusnya jadi nonaktif.');
        } else {
            $this->db->delete('layanan', ['id_layanan' => $id]);
            $this->session->set_flashdata('sukses', 'Layanan berhasil dihapus.');
        }
        redirect('admin/layanan');
    }

    private function tampil($view, $data)
    {
        $this->load->view('admin/layout/header', $data);
        $this->load->view($view, $data);
        $this->load->view('admin/layout/footer');
    }
}