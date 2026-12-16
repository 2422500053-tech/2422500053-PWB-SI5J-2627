<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Keranjang_produk_model extends CI_Model
{
    private $_table = "keranjang_produk";

    public function get_all()
    {
        return $this->db->get($this->_table)->result_array();
    }

    public function get_by_produk_keranjang($keranjang_id, $produk_id)
    {
        return $this->db->get_where($this->_table, [
            'keranjang_id' => $keranjang_id,
            'produk_id' => $produk_id
        ])->row_array();
    }

    public function tambah($data)
    {
        $this->db->insert($this->_table, $data);
        return ($this->db->affected_rows() != 1) ? false : true;
    }

    public function get_by_id($id)
    {
        $this->db->where('id_keranjang_produk', $id);
        return $this->db->get($this->_table)->row_array();
    }

    public function get_by_keranjang($keranjang_id)
    {
        $this->db->where('keranjang_id', $keranjang_id);
        return $this->db->get($this->_table)->result_array();
    }

    public function ubah($data, $id_keranjang_produk)
    {
        $this->db->where('id_keranjang_produk', $id_keranjang_produk);
        $this->db->update($this->_table, $data);
        return ($this->db->affected_rows() != 1) ? false : true;
    }

    public function hapus($id)
    {
        $this->db->delete($this->_table, array('id_keranjang_produk' => $id));
        return ($this->db->affected_rows() != 1) ? false : true;
    }
}