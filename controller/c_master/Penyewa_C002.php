<?php
declare(strict_types=1);

require_once __DIR__ . '/../../model/m_master/Penyewa_M002.php';

final class Penyewa_C002
{
    public function index(): void
    {
        $rows = Penyewa_M002::all();
        $title = 'Data Penyewa';
        require __DIR__ . '/../../view/v_master/penyewaview002.php';
    }

    public function form(?string $username = null): void
    {
        $data = $username ? Penyewa_M002::find($username) : null;
        if ($username && !$data) {
            http_response_code(404);
            $this->flash('Data penyewa tidak ditemukan.', 'error');
            $this->redirect('index.php');
        }
        $title = $data ? 'Ubah Data Penyewa' : 'Entri Data Penyewa';
        require __DIR__ . '/../../view/v_master/' . ($data ? 'update_penyewaview002.php' : 'create_penyewaview002.php');
    }

    public function save(): void
    {
        $oldUsername = trim($_POST['old_username'] ?? '');
        $data = [
            'username' => trim($_POST['username'] ?? ''),
            'password' => trim($_POST['password'] ?? ''),
            'nik' => trim($_POST['nik'] ?? ''),
            'nm_lengkap' => trim($_POST['nm_lengkap'] ?? ''),
            'no_hp' => trim($_POST['no_hp'] ?? ''),
            'alamat' => trim($_POST['alamat'] ?? ''),
        ];
        $errors = [];
        foreach (['username', 'nik', 'nm_lengkap', 'no_hp', 'alamat'] as $field) {
            if ($data[$field] === '') $errors[] = 'Semua kolom wajib diisi.';
        }
        if ($oldUsername === '' && $data['password'] === '') $errors[] = 'Kata sandi wajib diisi untuk penyewa baru.';
        if ($data['nik'] !== '' && !preg_match('/^[0-9]{16}$/', $data['nik'])) $errors[] = 'NIK harus terdiri dari 16 angka.';
        if ($errors) {
            $this->flash(implode(' ', array_unique($errors)), 'error');
            $this->redirect($oldUsername ? 'index.php?action=edit&username=' . rawurlencode($oldUsername) : 'index.php?action=create');
        }

        $existing = $oldUsername ? Penyewa_M002::find($oldUsername) : null;
        $data['foto_ktp'] = $existing['foto_ktp'] ?? null;
        $data['foto_sim'] = $existing['foto_sim'] ?? null;
        try {
            foreach (['foto_ktp', 'foto_sim'] as $field) {
                $newFile = $this->upload($field);
                if ($newFile !== null) {
                    $oldFile = $data[$field];
                    $data[$field] = $newFile;
                    if ($oldFile) $this->removeUpload($oldFile);
                }
            }
            $data['password'] = $data['password'] !== '' ? password_hash($data['password'], PASSWORD_DEFAULT) : '';
            if ($oldUsername) Penyewa_M002::update($oldUsername, $data); else Penyewa_M002::create($data);
            $this->flash('Data penyewa berhasil disimpan.', 'success');
        } catch (Throwable $e) {
            $this->flash('Data gagal disimpan. Pastikan username belum digunakan dan ukuran berkas sesuai.', 'error');
            $this->redirect($oldUsername ? 'index.php?action=edit&username=' . rawurlencode($oldUsername) : 'index.php?action=create');
        }
        $this->redirect('index.php');
    }

    public function delete(): void
    {
        $username = trim($_POST['username'] ?? '');
        if ($username !== '') {
            $row = Penyewa_M002::find($username);
            Penyewa_M002::delete($username);
            if ($row) {
                $this->removeUpload($row['foto_ktp'] ?? null);
                $this->removeUpload($row['foto_sim'] ?? null);
            }
            $this->flash('Data penyewa berhasil dihapus.', 'success');
        }
        $this->redirect('index.php');
    }

    private function upload(string $field): ?string
    {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
        $file = $_FILES[$field];
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 3 * 1024 * 1024) throw new RuntimeException('Upload gagal atau terlalu besar');
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $types = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
        if (!isset($types[$mime])) throw new RuntimeException('Format file tidak didukung');
        $name = bin2hex(random_bytes(12)) . '.' . $types[$mime];
        if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../uploads/' . $name)) throw new RuntimeException('Gagal memindahkan file');
        return $name;
    }

    private function removeUpload(?string $name): void
    {
        if ($name && is_file(__DIR__ . '/../uploads/' . basename($name))) @unlink(__DIR__ . '/../uploads/' . basename($name));
    }

    private function flash(string $message, string $type): void { $_SESSION['flash'] = compact('message', 'type'); }
    private function redirect(string $url): never { header('Location: ' . $url); exit; }
}
