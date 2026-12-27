<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function check_access()
{
    $ci = get_instance();
    if (!$ci->session->userdata('email')) {
        redirect('auth');
    }

    $url = strtolower((string) $ci->uri->segment(1));
    if ($url == 'admin') {
        $url .= '/' . strtolower((string) $ci->uri->segment(2));
    }

    $menu = $ci->db->get_where('menus', ['url' => $url])->row_array();
    if ($menu && !has_access($ci->session->userdata('role_id'), $menu['id'])) {
        redirect('auth/blocked');
    }
}

function get_user_menus()
{
    $ci = get_instance();
    return $ci->db->select('m.*')
        ->from('menus m')
        ->join('role_access_menu ram', 'm.id = ram.menu_id')
        ->where(['ram.role_id' => $ci->session->userdata('role_id'), 'm.is_active' => 1])
        ->order_by('m.id', 'ASC')
        ->get()
        ->result_array();
}

function has_access($role_id, $menu_id)
{
    $ci = get_instance();
    return $ci->db->get_where('role_access_menu', [
        'role_id' => $role_id,
        'menu_id' => $menu_id
    ])->num_rows() > 0;
}