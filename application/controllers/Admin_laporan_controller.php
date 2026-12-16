<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_laporan_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_admin_logged_in();
        $this->load->model('Pesanan_model', 'pesanan_model');
    }

    public function index()
    {
        $data['title'] = 'Laporan Penjualan';
        $data['tgl_mulai'] = $this->input->post('tgl_mulai');
        $data['tgl_akhir'] = $this->input->post('tgl_akhir');
        $data['list_laporan'] = [];

        if (!empty($data['tgl_mulai']) && !empty($data['tgl_akhir'])) {
            $data['list_laporan'] = $this->pesanan_model->get_laporan_between(
                $data['tgl_mulai'],
                $data['tgl_akhir']
            );
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('administrator/laporan/index', $data);
        $this->load->view('templates/footer');
    }
}