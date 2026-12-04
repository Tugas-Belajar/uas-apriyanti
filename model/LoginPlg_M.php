<?php
// Pertemuan 6: ambil data penyewa untuk cek user dan password.
class LoginPlg_M extends Model
{
    function DataPlg($user)
    {
        $dtplg = $this->db->prepare("select user_plg123, Sandi123, nm_lngkp123
                    from penyewa where user_plg123=?");
        $dtplg->bind_param("s", $user);
        $dtplg->execute();
        return $dtplg->get_result()->fetch_assoc();
    }
}
