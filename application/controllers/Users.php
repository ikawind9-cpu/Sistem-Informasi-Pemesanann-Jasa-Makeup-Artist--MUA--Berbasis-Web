<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        check_access();
        $this->load->model(['User_model', 'Role_model']);
    }

    public function index()
    {
        $data['title'] = 'Manajemen User';
        $data['users'] = $this->User_model->get_all();
        $this->tampil('users/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah User';
        $data['roles'] = $this->Role_model->get_all();
        $data['user']  = NULL;
        $this->tampil('users/form', $data);
    }

    public function store()
    {
        $this->form_validation->set_rules('name', 'Nama', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        if (!$this->form_validation->run()) {
            return $this->create();
        }
        $data = $this->isian();
        $data['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
        $this->User_model->insert($data);
        $this->session->set_flashdata('success', 'User berhasil ditambahkan.');
        redirect('users');
    }

    public function edit($id)
    {
        $data['title'] = 'Edit User';
        $data['roles'] = $this->Role_model->get_all();
        $data['user']  = $this->User_model->get_by_id($id);
        if (!$data['user']) {
            show_404();
        }
        $this->tampil('users/form', $data);
    }

    public function update($id)
    {
        $this->form_validation->set_rules('name', 'Nama', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'min_length[6]');
        $sama = $this->db->where('email', $this->input->post('email'))->where('id !=', $id)->count_all_results('users');
        if (!$this->form_validation->run() || $sama > 0) {
            $this->session->set_flashdata('success', 'Gagal: cek nama, email (tidak boleh kembar), dan password minimal 6 karakter.');
            redirect('users');
        }
        $data = $this->isian();
        if ($id == $this->session->userdata('user_id')) {
            unset($data['role_id'], $data['is_active']); // cegah mengunci akun sendiri
        }
        if ($this->input->post('password')) {
            $data['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
        }
        $this->User_model->update($id, $data);
        $this->session->set_flashdata('success', 'User berhasil diperbarui.');
        redirect('users');
    }

    public function delete($id)
    {
        if ($id != $this->session->userdata('user_id')) {
            $this->User_model->delete($id);
            $this->session->set_flashdata('success', 'User berhasil dihapus.');
        }
        redirect('users');
    }

    private function isian()
    {
        return [
            'name'      => $this->input->post('name', TRUE),
            'email'     => $this->input->post('email', TRUE),
            'role_id'   => $this->input->post('role_id', TRUE),
            'is_active' => $this->input->post('is_active', TRUE)
        ];
    }

    private function tampil($view, $data)
    {
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view($view);
        $this->load->view('templates/footer');
    }
}