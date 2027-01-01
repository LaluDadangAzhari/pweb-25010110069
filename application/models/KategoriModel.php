<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class KategoriModel extends CI_Model {

    // Semua kategori beserta jumlah produknya (LEFT JOIN, COUNT, GROUP BY)
    public function getAll()
    {
        $this->db->select('kategori.*, COUNT(produk.produk_id) AS jumlah_produk');
        $this->db->from('kategori');
        $this->db->join('produk', 'produk.kategori_id = kategori.kategori_id', 'left');
        $this->db->group_by('kategori.kategori_id');
        $this->db->order_by('kategori.kategori_name');
        return $this->db->get()->result_array();
    }

    // Satu kategori berdasarkan id
    public function getDetail($id)
    {
        $this->db->where('kategori_id', $id);
        return $this->db->get('kategori')->row_array();
    }

    // Jumlah produk yang memakai kategori ini
    public function hitungProduk($id)
    {
        $this->db->where('kategori_id', $id);
        return $this->db->count_all_results('produk');
    }

    public function create($data)
    {
        return $this->db->insert('kategori', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('kategori_id', $id);
        return $this->db->update('kategori', $data);
    }

    public function delete($id)
    {
        $this->db->where('kategori_id', $id);
        return $this->db->delete('kategori');
    }

}