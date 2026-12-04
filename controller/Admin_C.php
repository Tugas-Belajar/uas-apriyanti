<?php
class Admin_C extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->cek_login();
    }

    public function index()
    {
        $info['nm_user'] = $this->nama_user();
        $info['info_psn'] = $this->session->set_flashdata('pesan');
        $info['judul'] = 'Dashboard';
        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('layout/starter', $info);
        $this->load->view('layout/footer');
    }
}
