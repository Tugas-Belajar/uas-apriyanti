<?php
class Login_C extends Controller
{
    // Login admin
    public function index()
    {
        $this->session->unset_userdata('userplg');
        $isipsn['psn'] = $this->session->set_flashdata('pesan');
        $this->load->view('login', $isipsn);
    }

    // Pertemuan 6: login pelanggan (penyewa)
    public function penyewa()
    {
        $this->session->set_userdata('userplg', 'penyewa');
        $isipsn['psn'] = $this->session->set_flashdata('pesan');
        $isipsn['mode'] = 'penyewa';
        $this->load->view('login', $isipsn);
    }

    public function CekLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('Login_C/index');
        }

        if (!empty($this->session->userdata('userplg'))) {
            $email = trim((string) $this->load->post('email'));
            $password = (string) $this->load->post('pass');
            $cekdata = $this->load->model('LoginPlg_M');
            $datauser = $cekdata->DataPlg($email);
            if ($datauser && password_verify($password, $datauser['Sandi123'])) {
                session_regenerate_id(true);
                $this->session->unset_userdata('userplg');
                $this->session->set_userdata('EmailPlg', $email);
                $this->session->set_userdata('NmPlg', $datauser['nm_lngkp123']);
                $this->session->set_flashdata('pesan', 'Login berhasil...');
                redirect('Shopping/index');
            } else {
                $this->session->set_flashdata('pesan', 'Gagal: Silahkan cek user, password Anda...');
                redirect('Login_C/penyewa');
            }
            exit();
        }

        $email = trim((string) $this->load->post('email'));
        $password = (string) $this->load->post('pass');
        $cekdata = $this->load->model('Login_M');
        $datauser = $cekdata->ambildata($email);
        if ($datauser && password_verify($password, $datauser['password'])) {
            session_regenerate_id(true);
            $this->session->set_userdata('emailuser', $email);
            $this->session->set_flashdata('pesan', 'Login berhasil sebagai ' . $this->session->userdata('emailuser'));
            redirect('Admin_C/index');
        } else {
            $this->session->set_flashdata('pesan', 'Gagal: Silahkan cek email, password, atau status akun Anda...');
            redirect('Login_C/index');
        }
    }

    // Logout admin (Pertemuan 5)
    public function keluar()
    {
        $this->session->unset_userdata('emailuser');
        $this->session->set_flashdata('pesan', 'Berhasil Logout');
        redirect('Login_C/index');
    }

    // Logout pelanggan (Pertemuan 6)
    public function keluarplg()
    {
        $this->session->unset_userdata('userplg');
        $this->session->unset_userdata('EmailPlg');
        $this->session->unset_userdata('NmPlg');
        $this->session->set_flashdata('pesan', 'Berhasil Logout');
        redirect('Shopping/index');
    }
}
