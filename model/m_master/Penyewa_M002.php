<?php
class Penyewa_M002 extends Model
{
    function datapenyewa()
    {
        $sql = $this->db->prepare("SELECT user_plg123, Nik123, nm_lngkp123, no_hp123, almt_lngkp123,
            ft_ktp, ft_sim_a FROM penyewa ORDER BY nm_lngkp123");
        $sql->execute();
        return $sql->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function cekuser($user_plg)
    {
        $sql = $this->db->prepare("SELECT user_plg123 FROM penyewa WHERE user_plg123 = ?");
        $sql->bind_param("s", $user_plg);
        $sql->execute();
        return $sql->get_result()->num_rows > 0;
    }

    public function detailpenyewa($user_plg)
    {
        $sql = $this->db->prepare("SELECT user_plg123, Nik123, nm_lngkp123, no_hp123, almt_lngkp123,
            ft_ktp, ft_sim_a FROM penyewa WHERE user_plg123 = ?");
        $sql->bind_param("s", $user_plg);
        $sql->execute();
        return $sql->get_result()->fetch_assoc();
    }

    public function simpan($data)
    {
        $sql = $this->db->prepare("INSERT INTO penyewa (user_plg123, Sandi123, Nik123, nm_lngkp123,
            no_hp123, almt_lngkp123, ft_ktp, ft_sim_a) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $sql->bind_param("ssssssss", $data['user_plg123'], $data['Sandi123'], $data['Nik123'],
            $data['nm_lngkp123'], $data['no_hp123'], $data['almt_lngkp123'], $data['ft_ktp'], $data['ft_sim_a']);
        return $sql->execute();
    }

    public function UbahDtPenyewa($data)
    {
        if ($data['Sandi123'] !== '') {
            $sql = $this->db->prepare("UPDATE penyewa SET Sandi123 = ?, Nik123 = ?, nm_lngkp123 = ?,
                no_hp123 = ?, almt_lngkp123 = ?, ft_ktp = ?, ft_sim_a = ? WHERE user_plg123 = ?");
            $sql->bind_param("ssssssss", $data['Sandi123'], $data['Nik123'], $data['nm_lngkp123'],
                $data['no_hp123'], $data['almt_lngkp123'], $data['ft_ktp'], $data['ft_sim_a'], $data['user_plg123']);
        } else {
            $sql = $this->db->prepare("UPDATE penyewa SET Nik123 = ?, nm_lngkp123 = ?,
                no_hp123 = ?, almt_lngkp123 = ?, ft_ktp = ?, ft_sim_a = ? WHERE user_plg123 = ?");
            $sql->bind_param("sssssss", $data['Nik123'], $data['nm_lngkp123'], $data['no_hp123'],
                $data['almt_lngkp123'], $data['ft_ktp'], $data['ft_sim_a'], $data['user_plg123']);
        }
        $hasil = $sql->execute();
        $sql->close();
        return $hasil;
    }

    public function HapusDtPenyewa($user_plg)
    {
        $sql = $this->db->prepare("DELETE FROM penyewa WHERE user_plg123 = ?");
        $sql->bind_param("s", $user_plg);
        $hasil = $sql->execute();
        $sql->close();
        return $hasil;
    }
}
