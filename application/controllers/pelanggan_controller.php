<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pelanggan_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('pelanggan_model');
    }

    public function login()
    {
        if ($this->session->has_userdata('pelanggan_login')) {
            redirect(base_url());
        }

        $this->form_validation->set_rules('email', 'Email', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() !== FALSE) {
            $this->_login();
        } else {
            $this->_tampil('ecom/pelanggan_login');
        }
    }

    private function _login()
    {
        $email = $this->input->post('email');
        $password = md5($this->input->post('password'));
        $check = $this->pelanggan_model->check_login($email, $password);

        if ($check) {
            $this->session->set_userdata(array(
                'id' => $check['id_pelanggan'],
                'email' => $check['email'],
                'nama' => $check['nama_pelanggan'],
                'pelanggan_login' => TRUE
            ));
            redirect(base_url());
        }

        $this->session->set_flashdata('message', '<div class="alert alert-danger">Email atau password salah!</div>');
        redirect('login');
    }

    public function register()
    {
        if ($this->session->has_userdata('pelanggan_login')) {
            redirect(base_url());
        }

        $rules = array(
            'nama' => 'Nama Lengkap', 'nopon' => 'No Telpon', 'alamat' => 'Alamat',
            'kota' => 'Kota', 'kodepos' => 'Kode Pos', 'provinsi' => 'Provinsi',
            'email' => 'Alamat Email', 'password' => 'Password'
        );
        foreach ($rules as $field => $label) {
            $this->form_validation->set_rules($field, $label, 'required');
        }

        if ($this->form_validation->run() !== FALSE) {
            $this->_register();
        } else {
            $this->_tampil('ecom/pelanggan_register');
        }
    }

    private function _register()
    {
        $email = $this->input->post('email');

        if ($this->pelanggan_model->get_by_email($email)) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Email sudah terdaftar!</div>');
            redirect('register');
        }

        $simpan = $this->pelanggan_model->tambah(array(
            'email' => $email,
            'password' => md5($this->input->post('password')),
            'nama_pelanggan' => ucwords($this->input->post('nama')),
            'telp_pelanggan' => $this->input->post('nopon'),
            'alamat' => ucwords($this->input->post('alamat')),
            'kota' => ucwords($this->input->post('kota')),
            'kode_pos' => $this->input->post('kodepos'),
            'provinsi' => ucwords($this->input->post('provinsi'))
        ));

        $pesan = $simpan
            ? '<div class="alert alert-success">Berhasil register, silakan <b>LOGIN!</b></div>'
            : '<div class="alert alert-danger">Gagal melakukan registrasi!</div>';

        $this->session->set_flashdata('message', $pesan);
        redirect('register');
    }

    public function profil()
    {
        if (!$this->session->has_userdata('pelanggan_login')) {
            redirect('login');
        }

        $data['pelanggan'] = $this->pelanggan_model->get_by_email($this->session->userdata('email'));
        $this->_tampil('ecom/pelanggan_profil', $data);
    }

    public function logout()
    {
        $this->session->unset_userdata(array('id', 'email', 'nama', 'pelanggan_login'));
        redirect(base_url());
    }

    private function _tampil($view, $data = array())
    {
        $this->load->view('ecom/template/header');
        $this->load->view($view, $data);
        $this->load->view('ecom/template/footer');
    }
}