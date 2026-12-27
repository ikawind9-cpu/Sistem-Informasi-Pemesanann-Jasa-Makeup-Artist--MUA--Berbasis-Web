<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Roles extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        check_access();
        $this->load->model('Role_model');
    }

    public function index($edit_id = NULL)
    {
        $data['title'] = 'Manajemen Role';
        $data['roles'] = $this->Role_model->get_all();
        $data['edit_role'] = $edit_id ? $this->Role_model->get_by_id($edit_id) : NULL;
        $this->tampil('roles/index', $data);
    }

    public function store()
    {
        $nama = trim((string) $this->input->post('role_name', TRUE));
        if ($nama !== '') {
            $this->Role_model->insert(['role_name' => $nama]);
            $this->session->set_flashdata('success', 'Role berhasil ditambahkan.');
        }
        redirect('roles');
    }

    public function update($id)
    {
        $nama = trim((string) $this->input->post('role_name', TRUE));
        if ($nama !== '') {
            $this->Role_model->update($id, ['role_name' => $nama]);
            $this->session->set_flashdata('success', 'Role berhasil diperbarui.');
        }
        redirect('roles');
    }

    public function delete($id)
    {
        $dipakai = $this->db->where('role_id', $id)->count_all_results('users');
        if ($id != 1 && $dipakai == 0) {
            $this->Role_model->delete($id);
            $this->session->set_flashdata('success', 'Role berhasil dihapus.');
        } else {
            $this->session->set_flashdata('success', 'Role tidak bisa dihapus (Administrator atau masih dipakai user).');
        }
        redirect('roles');
    }

    public function access($role_id)
    {
        $data['title'] = 'Atur Hak Akses';
        $data['role'] = $this->Role_model->get_by_id($role_id);
        if (!$data['role']) {
            show_404();
        }
        $data['all_menus'] = $this->Role_model->get_menus();
        $this->tampil('roles/access', $data);
    }

    public function toggle($role_id, $menu_id)
    {
        // Menu Manajemen Role milik Administrator tidak boleh dimatikan
        if (!($role_id == 1 && $menu_id == 6)) {
            $this->Role_model->toggle_access($role_id, $menu_id);
        }
        redirect('roles/access/' . $role_id);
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