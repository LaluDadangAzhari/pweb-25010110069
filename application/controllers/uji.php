<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Uji extends CI_Controller {

    public function index()
    {
        $data['title'] = 'Uji Navbar';

        $this->load->view('layout/header', $data);
        echo '<div class="card"><div class="card-body">Navbar berjalan.</div></div>';
        $this->load->view('layout/footer');
    }

}