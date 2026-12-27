<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        check_access();
    }

    public function index()
    {
        $data['title'] = 'Profil Saya';
        $data['user'] = $this->db->select('u.*, r.role_name')->from('users u')
            ->join('roles r', 'u.role_id = r.id')
            ->where('u.id', $this->session->userdata('user_id'))
            ->get()->row_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('profile/index');
        $this->load->view('templates/footer');
    }

    public function password()
    {
        $id = $this->session->userdata('user_id');
        $user = $this->db->get_where('users', ['id' => $id])->row_array();
        $lama = (string) $this->input->post('lama');
        $baru = (string) $this->input->post('baru');

        if (!$user || !password_verify($lama, $user['password'])) {
            $pesan = 'Password lama salah.';
        } elseif (strlen($baru) < 6) {
            $pesan = 'Password baru minimal 6 karakter.';
        } else {
            $this->db->where('id', $id)->update('users', ['password' => password_hash($baru, PASSWORD_BCRYPT)]);
            $pesan = 'Password berhasil diganti.';
        }
        $this->session->set_flashdata('success', $pesan);
        redirect('profile');
    }
}