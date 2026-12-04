<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

final class Penyewa_M002
{
    public static function all(): array
    {
        $result = db()->query('SELECT user_plg123, Nik123, nm_lngkp123, no_hp123, almt_lngkp123, ft_ktp, ft_sim_a FROM penyewa ORDER BY nm_lngkp123');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public static function find(string $userPlg): ?array
    {
        $stmt = db()->prepare('SELECT * FROM penyewa WHERE user_plg123 = ?');
        $stmt->bind_param('s', $userPlg);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public static function create(array $data): void
    {
        $stmt = db()->prepare('INSERT INTO penyewa (user_plg123, Sandi123, Nik123, nm_lngkp123, no_hp123, almt_lngkp123, ft_ktp, ft_sim_a) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssssss', $data['user_plg123'], $data['Sandi123'], $data['Nik123'], $data['nm_lngkp123'], $data['no_hp123'], $data['almt_lngkp123'], $data['ft_ktp'], $data['ft_sim_a']);
        $stmt->execute();
    }

    public static function update(string $oldUserPlg, array $data): void
    {
        if ($data['Sandi123'] !== '') {
            $stmt = db()->prepare('UPDATE penyewa SET user_plg123=?, Sandi123=?, Nik123=?, nm_lngkp123=?, no_hp123=?, almt_lngkp123=?, ft_ktp=?, ft_sim_a=? WHERE user_plg123=?');
            $stmt->bind_param('sssssssss', $data['user_plg123'], $data['Sandi123'], $data['Nik123'], $data['nm_lngkp123'], $data['no_hp123'], $data['almt_lngkp123'], $data['ft_ktp'], $data['ft_sim_a'], $oldUserPlg);
        } else {
            $stmt = db()->prepare('UPDATE penyewa SET user_plg123=?, Nik123=?, nm_lngkp123=?, no_hp123=?, almt_lngkp123=?, ft_ktp=?, ft_sim_a=? WHERE user_plg123=?');
            $stmt->bind_param('ssssssss', $data['user_plg123'], $data['Nik123'], $data['nm_lngkp123'], $data['no_hp123'], $data['almt_lngkp123'], $data['ft_ktp'], $data['ft_sim_a'], $oldUserPlg);
        }
        $stmt->execute();
    }

    public static function delete(string $userPlg): void
    {
        $stmt = db()->prepare('DELETE FROM penyewa WHERE user_plg123 = ?');
        $stmt->bind_param('s', $userPlg);
        $stmt->execute();
    }
}
