<?php
// Pertemuan 2-3: latihan Controller -> Model -> View dan uji coba session.
// Akses: base_url('Latihan1Controller/index')
class Latihan1Controller extends Controller
{
    public function index()
    {
        $data['datamhs'] = $this->load->model('Latihan1Model')->getAllMhs();
        $this->session->set_userdata('nmuser', 'Apriyanti');
        $data['nama_user'] = $this->session->userdata('nmuser');
        $this->load->view('latihan1view', $data);
    }
}
