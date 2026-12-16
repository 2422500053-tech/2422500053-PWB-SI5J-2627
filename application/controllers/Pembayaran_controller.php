
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Pembayaran_model', 'pembayaran_model');
        $this->load->model('Pesanan_model', 'pesanan_model');
        $this->load->model('Pesanan_produk_model', 'pesanan_produk_model');
    }

    public function index($pesanan_id = null)
    {
        $pelanggan_id = $this->session->userdata('id');

        if (!$this->session->userdata('pelanggan_login') || !$pelanggan_id) {
            redirect('login');
            return;
        }

        if (!$pesanan_id || !ctype_digit((string) $pesanan_id)) {
            show_404();
            return;
        }

        $pesanan = $this->pesanan_model->get_by_id($pesanan_id);
        if (!$pesanan || (string) $pesanan['pelanggan_id'] !== (string) $pelanggan_id) {
            show_404();
            return;
        }

        $pembayaran = $this->pembayaran_model->get_by_pesanan($pesanan_id);
        $detail = $this->pesanan_produk_model->get_by_id_pesanan($pesanan_id);
        $total = 0;

        foreach ($detail as $item) {
            $produk = $this->db
                ->select('harga')
                ->where('id_produk', $item['produk_id'])
                ->get('produk')
                ->row_array();

            if ($produk) {
                $total += (int) $produk['harga'] * (int) $item['jumlah'];
            }
        }

        $data = array(
            'pesanan' => $pesanan,
            'pembayaran' => $pembayaran,
            'total' => $total,
            'error_upload' => ''
        );

        if (strtolower($this->input->method()) === 'post') {
            if ($pembayaran && $pembayaran['status'] === 'Bayar') {
                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-info">Pesanan ini sudah dibayar.</div>'
                );
                redirect('pembayaran/' . $pesanan_id);
                return;
            }

            $upload_path = FCPATH . 'uploads/pembayaran/';
            if (!is_dir($upload_path) && !mkdir($upload_path, 0755, true)) {
                $data['error_upload'] = '<div class="alert alert-danger">Folder upload tidak dapat dibuat.</div>';
            } else {
                $config = array(
                    'upload_path'   => $upload_path,
                    'allowed_types' => 'jpg|jpeg|png|pdf',
                    'max_size'      => 2048,
                    'file_name'     => 'bayar-' . $pesanan_id,
                    'encrypt_name'  => false,
                    'overwrite'     => true
                );

                $this->load->library('upload');
                $this->upload->initialize($config);

                if (!$this->upload->do_upload('bukti_bayar')) {
                    $data['error_upload'] = $this->upload->display_errors(
                        '<div class="alert alert-danger">',
                        '</div>'
                    );
                } else {
                    $upload = $this->upload->data();
                    $data_pembayaran = array(
                        'pesanan_id' => $pesanan_id,
                        'total_bayar' => $total,
                        'bukti_bayar' => $upload['file_name'],
                        'status' => 'Bayar'
                    );

                    if ($pembayaran) {
                        $this->pembayaran_model->update(
                            $pembayaran['id_pembayaran'],
                            $data_pembayaran
                        );
                    } else {
                        $this->pembayaran_model->insert($data_pembayaran);
                    }

                    $this->session->set_flashdata(
                        'message',
                        '<div class="alert alert-success">Bukti pembayaran berhasil diunggah. Silakan menunggu verifikasi admin.</div>'
                    );
                    redirect('pembayaran/' . $pesanan_id);
                    return;
                }
            }
        }

        $this->load->view('ecom/template/header');
        $this->load->view('ecom/pembayaran', $data);
        $this->load->view('ecom/template/footer');
    }
}
