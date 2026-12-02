<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

final class Penyewa_M002
{
    public static function all(): array
    {
        $result = db()->query('SELECT username, nik, nm_lengkap, no_hp, alamat, foto_ktp, foto_sim FROM penyewa ORDER BY nm_lengkap');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public static function find(string $username): ?array
    {
        $stmt = db()->prepare('SELECT * FROM penyewa WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public static function create(array $data): void
    {
        $stmt = db()->prepare('INSERT INTO penyewa (username, password, nik, nm_lengkap, no_hp, alamat, foto_ktp, foto_sim) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssssss', $data['username'], $data['password'], $data['nik'], $data['nm_lengkap'], $data['no_hp'], $data['alamat'], $data['foto_ktp'], $data['foto_sim']);
        $stmt->execute();
    }

    public static function update(string $oldUsername, array $data): void
    {
        if ($data['password'] !== '') {
            $stmt = db()->prepare('UPDATE penyewa SET username=?, password=?, nik=?, nm_lengkap=?, no_hp=?, alamat=?, foto_ktp=?, foto_sim=? WHERE username=?');
            $stmt->bind_param('sssssssss', $data['username'], $data['password'], $data['nik'], $data['nm_lengkap'], $data['no_hp'], $data['alamat'], $data['foto_ktp'], $data['foto_sim'], $oldUsername);
        } else {
            $stmt = db()->prepare('UPDATE penyewa SET username=?, nik=?, nm_lengkap=?, no_hp=?, alamat=?, foto_ktp=?, foto_sim=? WHERE username=?');
            $stmt->bind_param('ssssssss', $data['username'], $data['nik'], $data['nm_lengkap'], $data['no_hp'], $data['alamat'], $data['foto_ktp'], $data['foto_sim'], $oldUsername);
        }
        $stmt->execute();
    }

    public static function delete(string $username): void
    {
        $stmt = db()->prepare('DELETE FROM penyewa WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
    }
}
