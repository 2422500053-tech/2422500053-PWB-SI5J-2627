<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_pesanan_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_admin_logged_in();

        $this->load->model('Pesanan_model', 'pesanan_model');
        $this->load->model('Pesanan_produk_model', 'pesanan_produk_model');
        $this->load->model('Pembayaran_model', 'pembayaran_model');
        $this->load->model('Pengiriman_model', 'pengiriman_model');
    }

    public function index()
    {
        $list_pesanan = $this->pesanan_model->get_all_psnpel();

        foreach ($list_pesanan as &$pesanan) {
            $id_pesanan = $pesanan['id_pesanan'];
            $pesanan['items'] = $this->pesanan_produk_model->get_detailpesanan($id_pesanan);

            $pembayaran = $this->pembayaran_model->get_by_pesanan($id_pesanan);
            $pesanan['status_pembayaran'] = $pembayaran ? $pembayaran['status'] : 'Menunggu Pembayaran';
            $pesanan['bukti_bayar'] = $pembayaran ? $pembayaran['bukti_bayar'] : null;

            $pesanan['pengiriman'] = $this->pengiriman_model->get_by_pesanan($id_pesanan);
        }
        unset($pesanan);

        $data['title'] = 'Daftar Pesanan';
        $data['list_pesanan'] = $list_pesanan;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('administrator/pesanan/index', $data);
        $this->load->view('templates/footer');
    }

    public function cetak_struk($id_pesanan = null)
    {
        if (empty($id_pesanan) || !ctype_digit((string) $id_pesanan)) {
            show_404();
            return;
        }

        $pesanan = $this->pesanan_model->get_by_id($id_pesanan);
        if (!$pesanan) {
            show_404();
            return;
        }

        $detail_pesanan = $this->_pesanan_lengkap($id_pesanan);

        $data['title'] = 'Struk Pesanan #' . $id_pesanan;
        $data['pesanan'] = $detail_pesanan;
        $data['items'] = $this->pesanan_produk_model->get_detailpesanan($id_pesanan);
        $data['pembayaran'] = $this->pembayaran_model->get_by_pesanan($id_pesanan);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('administrator/pesanan/cetak_struk', $data);
        $this->load->view('templates/footer');
    }

    // ---------- PENGIRIMAN ----------

    // Mengambil pesanan + data pelanggan (dipakai struk, data kirim, cetak kirim)
    private function _pesanan_lengkap($id_pesanan)
    {
        return $this->db
            ->select('pesanan.*, pelanggan.nama_pelanggan, pelanggan.alamat, pelanggan.kota')
            ->from('pesanan')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pesanan.pelanggan_id', 'left')
            ->where('pesanan.id_pesanan', $id_pesanan)
            ->get()
            ->row_array();
    }

    public function input_pengiriman($id_pesanan = null)
    {
        if (empty($id_pesanan) || !ctype_digit((string) $id_pesanan)) {
            show_404();
            return;
        }

        $pesanan = $this->pesanan_model->get_by_id($id_pesanan);
        if (!$pesanan) {
            show_404();
            return;
        }

        // Pengiriman baru boleh diinput setelah dibayar
        $pembayaran = $this->pembayaran_model->get_by_pesanan($id_pesanan);
        if (!$pembayaran || $pembayaran['status'] !== 'Bayar') {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-warning">Pesanan belum dibayar, pengiriman belum bisa diinput.</div>'
            );
            redirect('admin/pesanan');
            return;
        }

        $this->form_validation->set_rules('tanggal_kirim', 'Tanggal Kirim', 'trim|required');
        $this->form_validation->set_rules('ekspedisi', 'Ekspedisi', 'trim|required');
        $this->form_validation->set_rules('no_resi', 'No Resi', 'trim|required');

        if ($this->form_validation->run() === FALSE) {
            $data['title'] = 'Input Pengiriman Pesanan #' . $id_pesanan;
            $data['pesanan'] = $pesanan;
            $data['pengiriman'] = $this->pengiriman_model->get_by_pesanan($id_pesanan);

            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('administrator/pesanan/input_pengiriman', $data);
            $this->load->view('templates/footer');
        } else {
            $this->_simpan_pengiriman($id_pesanan);
        }
    }

    private function _simpan_pengiriman($id_pesanan)
    {
        $data = [
            'pesanan_id'    => $id_pesanan,
            'tanggal_kirim' => $this->input->post('tanggal_kirim', TRUE),
            'ekspedisi'     => $this->input->post('ekspedisi', TRUE),
            'no_resi'       => $this->input->post('no_resi', TRUE)
        ];

        // insert-or-update: kalau sudah ada, ubah; kalau belum, tambah
        $lama = $this->pengiriman_model->get_by_pesanan($id_pesanan);
        if ($lama) {
            $simpan = $this->pengiriman_model->update($lama['id_pengiriman'], $data);
        } else {
            $simpan = $this->pengiriman_model->insert($data);
        }

        if ($simpan) {
            $this->session->set_flashdata('message', '<div class="alert alert-success">Data pengiriman berhasil disimpan.</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Gagal menyimpan data pengiriman.</div>');
        }
        redirect('admin/pesanan');
    }

    public function data_kirim($id_pesanan = null)
    {
        if (empty($id_pesanan) || !ctype_digit((string) $id_pesanan)) {
            show_404();
            return;
        }

        $pesanan = $this->_pesanan_lengkap($id_pesanan);
        if (!$pesanan) {
            show_404();
            return;
        }

        $data['title'] = 'Data Pengiriman Pesanan #' . $id_pesanan;
        $data['pesanan'] = $pesanan;
        $data['pengiriman'] = $this->pengiriman_model->get_by_pesanan($id_pesanan);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('administrator/pesanan/data_kirim', $data);
        $this->load->view('templates/footer');
    }

    public function cetak_kirim($id_pesanan = null)
    {
        if (empty($id_pesanan) || !ctype_digit((string) $id_pesanan)) {
            show_404();
            return;
        }

        $pesanan = $this->_pesanan_lengkap($id_pesanan);
        if (!$pesanan) {
            show_404();
            return;
        }

        $data['title'] = 'Surat Jalan Pesanan #' . $id_pesanan;
        $data['pesanan'] = $pesanan;
        $data['items'] = $this->pesanan_produk_model->get_detailpesanan($id_pesanan);
        $data['pengiriman'] = $this->pengiriman_model->get_by_pesanan($id_pesanan);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('administrator/pesanan/cetak_kirim', $data);
        $this->load->view('templates/footer');
    }
}