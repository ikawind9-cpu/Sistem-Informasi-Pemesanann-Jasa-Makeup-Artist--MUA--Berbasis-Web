<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function index()
    {
        if ($this->session->userdata('email')) {
            redirect('admin/dashboard');
        }
        $this->load->view('auth/login');
    }

    public function proses()
    {
        $this->load->model('Auth_model');
        $user = $this->Auth_model->get_user($this->input->post('email', TRUE));

        if ($user && password_verify((string) $this->input->post('password'), $user['password'])) {
            if (!$user['is_active']) {
                $this->session->set_flashdata('error', 'Akun Anda sedang dinonaktifkan oleh Administrator');
                redirect('auth');
            }
            $this->session->set_userdata([
                'user_id'  => $user['id'],
                'name'     => $user['name'],
                'email'    => $user['email'],
                'role_id'  => $user['role_id'],
                'id_admin' => $user['id'],
                'nama'     => $user['name']
            ]);
            redirect('admin/dashboard');
        }

        $this->session->set_flashdata('error', 'Email atau password salah!');
        redirect('auth');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }

    public function blocked()
    {
        show_error('Anda tidak memiliki izin akses.', 403, '403 - Akses Ditolak');
    }
}