<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('KategoriModel');

        // Belum login? Arahkan ke halaman login
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data['title'] = 'Kategori';
        $data['kategori'] = $this->KategoriModel->getAll();

        $this->load->view('layout/header', $data);
        $this->load->view('kategori/index', $data);
        $this->load->view('layout/footer');
    }

    public function create()
    {
        $this->aturan('required|min_length[3]|max_length[50]|is_unique[kategori.kategori_name]');

        // Form dikirim dan lolos validasi: simpan
        if ($this->form_validation->run()) {
            $this->KategoriModel->create($this->formulir());

            $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan.');
            redirect('kategori');
        }

        // Dibuka pertama kali, atau validasi gagal: tampilkan form
        $data['title'] = 'Tambah Kategori';
        $data['action'] = 'kategori/create';
        $data['kategori'] = NULL;

        $this->load->view('layout/header', $data);
        $this->load->view('kategori/form', $data);
        $this->load->view('layout/footer');
    }

    public function edit($kategori_id)
    {
        $kategori = $this->KategoriModel->getDetail($kategori_id);

        if (!$kategori) {
            show_404();
        }

        // Nama hanya dicek kembar kalau namanya diganti
        $aturanNama = 'required|min_length[3]|max_length[50]';
        if ($this->input->post('kategori_name') !== $kategori['kategori_name']) {
            $aturanNama .= '|is_unique[kategori.kategori_name]';
        }
        $this->aturan($aturanNama);

        if ($this->form_validation->run()) {
            $this->KategoriModel->update($kategori_id, $this->formulir());

            $this->session->set_flashdata('success', 'Kategori berhasil diubah.');
            redirect('kategori');
        }

        $data['title'] = 'Ubah Kategori';
        $data['action'] = 'kategori/edit/' . $kategori_id;
        $data['kategori'] = $kategori;

        $this->load->view('layout/header', $data);
        $this->load->view('kategori/form', $data);
        $this->load->view('layout/footer');
    }

    public function delete($kategori_id)
    {
        $kategori = $this->KategoriModel->getDetail($kategori_id);

        // Hapus hanya boleh lewat form (POST), bukan dengan membuka URL
        if ($this->input->method() !== 'post' || !$kategori) {
            show_404();
        }

        // Kategori yang masih punya produk tidak boleh dihapus
        $jumlah = $this->KategoriModel->hitungProduk($kategori_id);
        if ($jumlah > 0) {
            $this->session->set_flashdata('error', 'Kategori masih dipakai ' . $jumlah . ' produk.');
            redirect('kategori');
        }

        $this->KategoriModel->delete($kategori_id);

        $this->session->set_flashdata('success', 'Kategori berhasil dihapus.');
        redirect('kategori');
    }

    // Aturan validasi, dipakai bersama oleh create() dan edit()
    private function aturan($aturanNama)
    {
        $this->form_validation->set_rules('kategori_name', 'Nama', $aturanNama);
        $this->form_validation->set_rules('kategori_keterangan', 'Keterangan', 'max_length[255]');

        // Pesan error dalam bahasa Indonesia (helper validasi_helper.php)
        $this->form_validation->set_message(val_message_id());
    }

    // Ambil isian form yang sudah lolos validasi
    private function formulir()
    {
        return [
            'kategori_name'       => $this->input->post('kategori_name', TRUE),
            'kategori_keterangan' => $this->input->post('kategori_keterangan', TRUE) ?: NULL,
        ];
    }

}