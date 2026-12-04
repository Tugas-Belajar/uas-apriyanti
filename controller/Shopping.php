<?php
// Pertemuan 6: antarmuka sisi pengguna (katalog dan detail mobil).
class Shopping extends Controller
{
    public function index()
    {
        $cekdata = $this->load->model('m_master/Mobil_M');
        $dt['dtmobil'] = $cekdata->datamobil();
        $dt['EmPlg'] = $this->session->userdata('EmailPlg');
        $dt['NmPlg'] = $this->session->userdata('NmPlg');
        $dt['psn'] = $this->session->set_flashdata('pesan');
        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('layoutshop/slidershop', $dt);
        $this->load->view('layoutshop/contentshop', $dt);
        $this->load->view('layoutshop/footershop');
    }

    public function detail($no_plat = null)
    {
        $cekdata = $this->load->model('m_master/Mobil_M');
        $dt['mobil'] = $no_plat !== null ? $cekdata->detailmobil($no_plat) : null;
        if (!$dt['mobil']) {
            $this->session->set_flashdata('pesan', 'Data mobil tidak ditemukan.');
            redirect('Shopping/index');
        }
        $dt['EmPlg'] = $this->session->userdata('EmailPlg');
        $dt['NmPlg'] = $this->session->userdata('NmPlg');
        $dt['psn'] = $this->session->set_flashdata('pesan');
        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('layoutshop/detailshop', $dt);
        $this->load->view('layoutshop/footershop');
    }
}
