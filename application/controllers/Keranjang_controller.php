<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Keranjang_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('keranjang_model');
        $this->load->model('keranjang_produk_model');
        $this->load->model('produk_model');
        $this->load->model('produk_gambar_model');
        if (!$this->session->has_userdata('pelanggan_login')) {
            redirect('login');
        }
    }

    public function index()
    {
        $keranjang = $this->keranjang_model->get_by_pelanggan($this->session->userdata('id'));
        $produk = [];
        $total = 0;
        $keranjang_id = 0;

        if ($keranjang) {
            $keranjang_id = $keranjang[0]['id_keranjang'];

            foreach ($this->keranjang_produk_model->get_by_keranjang($keranjang_id) as $item) {
                $data_produk = $this->produk_model->get_by_id($item['produk_id']);
                if ($data_produk) {
                    $data_produk['id_keranjang_produk'] = $item['id_keranjang_produk'];
                    $data_produk['jumlah'] = $item['jumlah'];
                    $data_produk['gambar'] = $this->produk_gambar_model->get_by_produk_id($item['produk_id']);
                    $produk[] = $data_produk;
                    $total += $data_produk['harga'] * $item['jumlah'];
                }
            }
        }

        $data['produk'] = $produk;
        $data['total'] = $total;
        $data['keranjang_id'] = $keranjang_id;

        $this->load->view('ecom/template/header');
        $this->load->view('ecom/keranjang', $data);
        $this->load->view('ecom/template/footer');
    }

    public function tambah()
    {
        $this->form_validation->set_rules('id_produk', 'ID produk', 'required');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|is_natural_no_zero');

        if ($this->form_validation->run() === FALSE) {
            redirect(base_url());
        }

        $id_produk = $this->input->post('id_produk');
        $jumlah = (int) $this->input->post('jumlah');
        $pelanggan_id = $this->session->userdata('id');

        $produk = $this->produk_model->get_by_id($id_produk);
        if (!$produk) {
            $this->_pesan('danger', 'Produk tidak ditemukan!');
        }

        $keranjang = $this->keranjang_model->get_by_pelanggan($pelanggan_id);
        $lama = null;
        if ($keranjang) {
            $lama = $this->keranjang_produk_model->get_by_produk_keranjang($keranjang[0]['id_keranjang'], $id_produk);
        }

        $jumlah_baru = $jumlah + ($lama ? $lama['jumlah'] : 0);
        if ($produk['stok'] < $jumlah_baru) {
            $this->_pesan('danger', 'Stok produk tidak cukup!');
        }

        if ($keranjang) {
            $keranjang_id = $keranjang[0]['id_keranjang'];
        } else {
            $this->keranjang_model->tambah(['pelanggan_id' => $pelanggan_id, 'total' => 0]);
            $keranjang_id = $this->db->insert_id();
        }

        if ($lama) {
            $this->keranjang_produk_model->ubah(['jumlah' => $jumlah_baru], $lama['id_keranjang_produk']);
        } else {
            $this->keranjang_produk_model->tambah([
                'keranjang_id' => $keranjang_id,
                'produk_id' => $id_produk,
                'jumlah' => $jumlah
            ]);
        }

        $this->_hitung_total($keranjang_id);
        $this->_pesan('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function ubah_keranjang()
    {
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|is_natural_no_zero');
        $this->form_validation->set_rules('id_keranjang_produk', 'ID keranjang', 'required');

        if ($this->form_validation->run() === FALSE) {
            redirect('keranjang');
        }

        $item = $this->_item_milik_saya($this->input->post('id_keranjang_produk'));
        $jumlah = (int) $this->input->post('jumlah');
        $produk = $this->produk_model->get_by_id($item['produk_id']);

        if (!$produk || $produk['stok'] < $jumlah) {
            $this->_pesan('danger', 'Stok produk tidak cukup!');
        }

        $this->keranjang_produk_model->ubah(['jumlah' => $jumlah], $item['id_keranjang_produk']);
        $this->_hitung_total($item['keranjang_id']);
        $this->_pesan('success', 'Produk berhasil diubah di keranjang!');
    }

    public function hapus_produk_keranjang()
    {
        $item = $this->_item_milik_saya($this->input->post('id_keranjang_produk'));
        $this->keranjang_produk_model->hapus($item['id_keranjang_produk']);

        if (!$this->keranjang_produk_model->get_by_keranjang($item['keranjang_id'])) {
            $this->keranjang_model->hapus($item['keranjang_id']);
        } else {
            $this->_hitung_total($item['keranjang_id']);
        }

        $this->_pesan('success', 'Produk berhasil dihapus dari keranjang!');
    }

    // pastikan item ada dan milik pelanggan yang sedang login
    private function _item_milik_saya($id)
    {
        $item = $id ? $this->keranjang_produk_model->get_by_id($id) : null;

        if (!$item || !$this->keranjang_model->getKeranjangByIdAndPelanggan($item['keranjang_id'], $this->session->userdata('id'))) {
            $this->_pesan('danger', 'Produk tidak ada di keranjang!');
        }

        return $item;
    }

    private function _hitung_total($keranjang_id)
    {
        $total = 0;
        foreach ($this->keranjang_produk_model->get_by_keranjang($keranjang_id) as $item) {
            $produk = $this->produk_model->get_by_id($item['produk_id']);
            if ($produk) {
                $total += $produk['harga'] * $item['jumlah'];
            }
        }
        $this->keranjang_model->ubah(['total' => $total], $keranjang_id);
    }

    private function _pesan($jenis, $pesan)
    {
        $this->session->set_flashdata('message',
            '<div class="alert alert-' . $jenis . ' alert-dismissible fade show" role="alert">' . $pesan .
            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
        redirect('keranjang');
    }
}