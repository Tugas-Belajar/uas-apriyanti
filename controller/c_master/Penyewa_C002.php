<?php
class Penyewa_C002 extends Controller
{
    private $dokumen_ditolak = [];

    public function __construct()
    {
        parent::__construct();
        $this->cek_login();
    }

    public function index()
    {
        $info['nm_user'] = $this->nama_user();
        $info['info_psn'] = $this->session->set_flashdata('pesan');
        $info['judul'] = 'Data Penyewa';
        $penyewa = $this->load->model('m_master/Penyewa_M002');
        $dt['dtpenyewa'] = $penyewa->datapenyewa();
        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/penyewaview002', $dt);
        $this->load->view('layout/footer');
    }

    public function create_penyewa()
    {
        $info['nm_user'] = $this->nama_user();
        $info['info_psn'] = $this->session->set_flashdata('pesan');
        $info['judul'] = 'Entri Data Penyewa';
        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/create_penyewaview002');
        $this->load->view('layout/footer');
    }

    public function simpan()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('Penyewa_C002/index');
        }
        $penyewa = $this->load->model('m_master/Penyewa_M002');
        $data = $this->data_form();

        $error = $this->validasi($data, true);
        if ($error === null && $penyewa->cekuser($data['user_plg123'])) {
            $error = 'Username sudah terdaftar!';
        }
        if ($error !== null) {
            $this->session->set_flashdata('pesan', $error);
            redirect('Penyewa_C002/create_penyewa');
        }

        $data['ft_ktp']   = $this->upload_dokumen('ft_ktp');
        $data['ft_sim_a'] = $this->upload_dokumen('ft_sim_a');
        $data['Sandi123'] = password_hash($data['Sandi123'], PASSWORD_DEFAULT);

        try {
            $simpan = $penyewa->simpan($data);
        } catch (mysqli_sql_exception $e) {
            $simpan = false; // misalnya NIK sudah terdaftar
        }

        if ($simpan) {
            $this->session->set_flashdata('pesan', 'Data penyewa berhasil disimpan!' . $this->info_dokumen());
            redirect('Penyewa_C002/index');
        }
        $this->hapus_file($data['ft_ktp']);
        $this->hapus_file($data['ft_sim_a']);
        $this->session->set_flashdata('pesan', 'Data penyewa gagal disimpan! Pastikan NIK belum terdaftar.');
        redirect('Penyewa_C002/create_penyewa');
    }

    public function edit($user_plg = null)
    {
        $info['nm_user'] = $this->nama_user();
        $info['info_psn'] = $this->session->set_flashdata('pesan');
        $info['judul'] = 'Ubah Data Penyewa';
        $penyewa = $this->load->model('m_master/Penyewa_M002');
        $dt['penyewa'] = $user_plg !== null ? $penyewa->detailpenyewa($user_plg) : null;
        if (!$dt['penyewa']) {
            $this->session->set_flashdata('pesan', 'Data penyewa tidak ditemukan!');
            redirect('Penyewa_C002/index');
        }
        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/update_penyewaview002', $dt);
        $this->load->view('layout/footer');
    }

    public function UpdatePenyewa()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('Penyewa_C002/index');
        }
        $penyewa = $this->load->model('m_master/Penyewa_M002');
        $data = $this->data_form();
        $lama = $penyewa->detailpenyewa($data['user_plg123']);
        if (!$lama) {
            $this->session->set_flashdata('pesan', 'Data penyewa tidak ditemukan!');
            redirect('Penyewa_C002/index');
        }
        $error = $this->validasi($data, false);
        if ($error !== null) {
            $this->session->set_flashdata('pesan', $error);
            redirect('Penyewa_C002/edit/' . rawurlencode($data['user_plg123']));
        }

        $baru = [];
        foreach (['ft_ktp', 'ft_sim_a'] as $field) {
            $baru[$field] = $this->upload_dokumen($field);
            $data[$field] = $baru[$field] ?? $lama[$field];
        }
        $data['Sandi123'] = $data['Sandi123'] !== '' ? password_hash($data['Sandi123'], PASSWORD_DEFAULT) : '';

        try {
            $simpan = $penyewa->UbahDtPenyewa($data);
        } catch (mysqli_sql_exception $e) {
            $simpan = false;
        }

        if ($simpan) {
            foreach ($baru as $field => $file) {
                if ($file !== null) {
                    $this->hapus_file($lama[$field]);
                }
            }
            $this->session->set_flashdata('pesan', 'Data penyewa berhasil diubah!' . $this->info_dokumen());
            redirect('Penyewa_C002/index');
        }
        foreach ($baru as $file) {
            $this->hapus_file($file);
        }
        $this->session->set_flashdata('pesan', 'Data penyewa gagal diubah! Pastikan NIK belum dipakai penyewa lain.');
        redirect('Penyewa_C002/edit/' . rawurlencode($data['user_plg123']));
    }

    public function hapus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('Penyewa_C002/index');
        }
        $penyewa = $this->load->model('m_master/Penyewa_M002');
        $user_plg = (string) $this->load->post('user_plg123');
        $row = $penyewa->detailpenyewa($user_plg);
        try {
            $hapus = $row ? $penyewa->HapusDtPenyewa($user_plg) : false;
        } catch (mysqli_sql_exception $e) {
            $hapus = false; // misalnya penyewa masih punya data sewa
        }
        if ($hapus) {
            $this->hapus_file($row['ft_ktp']);
            $this->hapus_file($row['ft_sim_a']);
            $this->session->set_flashdata('pesan', 'Data penyewa berhasil dihapus!');
        } else {
            $this->session->set_flashdata('pesan', 'Data penyewa gagal dihapus!');
        }
        redirect('Penyewa_C002/index');
    }

    private function data_form()
    {
        return [
            'user_plg123'   => trim((string) $this->load->post('user_plg123')),
            'Sandi123'      => (string) $this->load->post('Sandi123'),
            'Nik123'        => trim((string) $this->load->post('Nik123')),
            'nm_lngkp123'   => trim((string) $this->load->post('nm_lngkp123')),
            'no_hp123'      => trim((string) $this->load->post('no_hp123')),
            'almt_lngkp123' => trim((string) $this->load->post('almt_lngkp123')),
        ];
    }

    private function validasi($data, $baru)
    {
        foreach (['user_plg123', 'Nik123', 'nm_lngkp123', 'no_hp123', 'almt_lngkp123'] as $field) {
            if ($data[$field] === '') return 'Semua kolom wajib diisi.';
        }
        if ($baru && strlen($data['Sandi123']) < 8) return 'Kata sandi minimal 8 karakter.';
        if (!$baru && $data['Sandi123'] !== '' && strlen($data['Sandi123']) < 8) return 'Kata sandi minimal 8 karakter.';
        if (!preg_match('/^[0-9]{16}$/', $data['Nik123'])) return 'NIK harus terdiri dari 16 angka.';
        if (!preg_match('/^[A-Za-z0-9._-]{1,50}$/', $data['user_plg123'])) return 'Username hanya boleh huruf, angka, titik, garis bawah, atau tanda minus (maksimal 50 karakter).';
        if (mb_strlen($data['nm_lngkp123']) > 100) return 'Nama lengkap maksimal 100 karakter.';
        if (mb_strlen($data['no_hp123']) > 20) return 'Nomor HP maksimal 20 karakter.';
        if (mb_strlen($data['almt_lngkp123']) > 20) return 'Alamat maksimal 20 karakter.';
        return null;
    }

    // Foto KTP / SIM A disimpan di folder uploads/ (JPG/PNG, maksimal 3 MB).
    private function upload_dokumen($field)
    {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $file = $_FILES[$field];
        $label = $field === 'ft_ktp' ? 'foto KTP' : 'foto SIM A';
        $types = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
        $mime = $file['error'] === UPLOAD_ERR_OK ? (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) : '';
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 3 * 1024 * 1024 || !isset($types[$mime])) {
            $this->dokumen_ditolak[] = $label;
            return null;
        }
        $nama = bin2hex(random_bytes(12)) . '.' . $types[$mime];
        $target = dirname(__DIR__, 2) . '/uploads/' . $nama;
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            $this->dokumen_ditolak[] = $label;
            return null;
        }
        return $nama;
    }

    private function info_dokumen()
    {
        if (!$this->dokumen_ditolak) {
            return '';
        }
        return ' Namun ' . implode(', ', $this->dokumen_ditolak)
            . ' gagal disimpan (format JPG atau PNG, maksimal 3 MB).';
    }

    private function hapus_file($nama)
    {
        $folder = dirname(__DIR__, 2) . '/uploads/';
        if (!empty($nama) && is_file($folder . basename($nama))) {
            unlink($folder . basename($nama));
        }
    }
}
