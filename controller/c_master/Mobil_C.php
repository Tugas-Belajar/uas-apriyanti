<?php
class Mobil_C extends Controller
{
    private $gambar_ditolak = [];

    public function __construct()
    {
        parent::__construct();
        $this->cek_login();
    }

    public function index()
    {
        $info['nm_user'] = $this->nama_user();
        $info['info_psn'] = $this->session->set_flashdata('pesan');
        $info['judul'] = 'Data Mobil';
        $cekdata = $this->load->model('m_master/Mobil_M');
        $dt['dtmobil'] = $cekdata->datamobil();
        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/mobilview', $dt);
        $this->load->view('layout/footer');
    }

    public function create_mobil()
    {
        $info['nm_user'] = $this->nama_user();
        $info['info_psn'] = $this->session->set_flashdata('pesan');
        $info['judul'] = 'Entri Data Mobil';
        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/create_mobilview');
        $this->load->view('layout/footer');
    }

    public function simpan()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('Mobil_C/index');
        }
        $mobil = $this->load->model('m_master/Mobil_M');
        $no_plat = strtoupper(trim((string) $this->load->post('no_plat')));
        if ($no_plat === '') {
            $this->session->set_flashdata('pesan', 'Nomor plat wajib diisi!');
            redirect('Mobil_C/create_mobil');
        }
        if ($mobil->cekplat($no_plat)) {
            $this->session->set_flashdata('pesan', 'Nomor plat sudah terdaftar!');
            redirect('Mobil_C/create_mobil');
        }

        $ft_depan    = $this->upload_gambar('ft_depan', 'Depan', $no_plat);
        $ft_blkg     = $this->upload_gambar('ft_blkg', 'Belakang', $no_plat);
        $ft_interior = $this->upload_gambar('ft_interior', 'Interior', $no_plat);

        $data = $this->data_form($no_plat);
        $data['ft_depan']    = $ft_depan;
        $data['ft_blkg']     = $ft_blkg;
        $data['ft_interior'] = $ft_interior;

        try {
            $simpan = $mobil->simpan($data);
        } catch (mysqli_sql_exception $e) {
            $simpan = false;
        }

        if ($simpan) {
            $this->session->set_flashdata('pesan', 'Data mobil berhasil disimpan!' . $this->info_gambar());
            redirect('Mobil_C/index');
        }
        foreach ([$ft_depan, $ft_blkg, $ft_interior] as $file) {
            $this->hapus_file($file);
        }
        $this->session->set_flashdata('pesan', 'Data mobil gagal disimpan!');
        redirect('Mobil_C/create_mobil');
    }

    public function edit($no_plat = null)
    {
        $info['nm_user'] = $this->nama_user();
        $info['info_psn'] = $this->session->set_flashdata('pesan');
        $info['judul'] = 'Ubah Data Mobil';
        $mobil = $this->load->model('m_master/Mobil_M');
        $dt['mobil'] = $no_plat !== null ? $mobil->detailmobil($no_plat) : null;
        if (!$dt['mobil']) {
            $this->session->set_flashdata('pesan', 'Data mobil tidak ditemukan!');
            redirect('Mobil_C/index');
        }
        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/update_mobilview', $dt);
        $this->load->view('layout/footer');
    }

    public function UpdateMobil()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('Mobil_C/index');
        }
        $mobil = $this->load->model('m_master/Mobil_M');
        $no_plat = (string) $this->load->post('no_plat');
        $lama = $mobil->detailmobil($no_plat);
        if (!$lama) {
            $this->session->set_flashdata('pesan', 'Data mobil tidak ditemukan!');
            redirect('Mobil_C/index');
        }

        // Upload gambar baru; jika tidak ada gambar yang dipilih, gambar lama dipakai.
        $data = $this->data_form($no_plat);
        $label = ['ft_depan' => 'Depan', 'ft_blkg' => 'Belakang', 'ft_interior' => 'Interior'];
        $baru = [];
        foreach ($label as $field => $awalan) {
            $baru[$field] = $this->upload_gambar($field, $awalan, $no_plat);
            $data[$field] = $baru[$field] ?? $lama[$field];
        }

        try {
            $simpan = $mobil->UbahDtMobil($data);
        } catch (mysqli_sql_exception $e) {
            $simpan = false;
        }

        if ($simpan) {
            foreach ($label as $field => $awalan) {
                if ($baru[$field] !== null && $lama[$field] !== $baru[$field]) {
                    $this->hapus_file($lama[$field]);
                }
            }
            $this->session->set_flashdata('pesan', 'Data mobil berhasil diubah!' . $this->info_gambar());
            redirect('Mobil_C/index');
        }
        $this->session->set_flashdata('pesan', 'Data mobil gagal diubah!');
        redirect('Mobil_C/edit/' . rawurlencode($no_plat));
    }

    public function hapus($no_plat = null)
    {
        $mobil = $this->load->model('m_master/Mobil_M');
        $dt['Gambar_Mobil'] = $no_plat !== null ? $mobil->detailmobil($no_plat) : null;
        if (!$dt['Gambar_Mobil']) {
            $this->session->set_flashdata('pesan', 'Data mobil tidak ditemukan!');
            redirect('Mobil_C/index');
        }
        try {
            $hapus = $mobil->HapusDtMobil($no_plat);
        } catch (mysqli_sql_exception $e) {
            $hapus = false; // misalnya mobil masih dipakai di data sewa
        }
        if ($hapus) {
            $gambar = [$dt['Gambar_Mobil']['ft_depan'], $dt['Gambar_Mobil']['ft_blkg'], $dt['Gambar_Mobil']['ft_interior']];
            foreach ($gambar as $file) {
                $this->hapus_file($file);
            }
            $this->session->set_flashdata('pesan', 'Data mobil berhasil dihapus!');
        } else {
            $this->session->set_flashdata('pesan', 'Data mobil gagal dihapus!');
        }
        redirect('Mobil_C/index');
    }

    private function data_form($no_plat)
    {
        return [
            'no_plat'      => $no_plat,
            'nm_mobil'     => trim((string) $this->load->post('nm_mobil')),
            'nkursi'       => (int) $this->load->post('nkursi'),
            'nbagasi'      => (int) $this->load->post('nbagasi'),
            'jns_mobil'    => trim((string) $this->load->post('jns_mobil')),
            'transmisi'    => trim((string) $this->load->post('transmisi')),
            'thn_buat'     => (int) $this->load->post('thn_buat'),
            'hrg_hari'     => (float) $this->load->post('hrg_hari'),
            'cttn_unit'    => trim((string) $this->load->post('cttn_unit')),
            'status_unit'  => trim((string) $this->load->post('status_unit')),
        ];
    }

    // Simpan gambar ke folder img/ dengan nama Depan/Belakang/Interior + no_plat.
    // Mengembalikan nama file, atau null jika tidak ada gambar yang diunggah/gagal.
    private function upload_gambar($field, $awalan, $no_plat)
    {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $file = $_FILES[$field];
        $ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $mime = $file['error'] === UPLOAD_ERR_OK ? (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) : '';
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 3 * 1024 * 1024
            || !in_array($ekstensi, ['jpg', 'jpeg', 'png'], true) || !in_array($mime, ['image/jpeg', 'image/png'], true)) {
            $this->gambar_ditolak[] = 'gambar ' . strtolower($awalan);
            return null;
        }
        $nama = $awalan . preg_replace('/[^A-Za-z0-9]/', '', $no_plat) . '_' . bin2hex(random_bytes(4)) . '.' . $ekstensi;
        $target_dir = dirname(__DIR__, 2) . '/img/' . $nama;
        if (!move_uploaded_file($file['tmp_name'], $target_dir)) {
            $this->gambar_ditolak[] = 'gambar ' . strtolower($awalan);
            return null;
        }
        return $nama;
    }

    private function info_gambar()
    {
        if (!$this->gambar_ditolak) {
            return '';
        }
        return ' Namun ' . implode(', ', $this->gambar_ditolak)
            . ' gagal disimpan (format JPG, JPEG, atau PNG, maksimal 3 MB).';
    }

    private function hapus_file($nama)
    {
        $folder = dirname(__DIR__, 2) . '/img/';
        if (!empty($nama) && is_file($folder . basename($nama))) {
            unlink($folder . basename($nama));
        }
    }
}
