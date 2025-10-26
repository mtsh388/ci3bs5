<?php
class UsersModel extends CI_Model
{
    public function add($data)
    {
        return $this->db->insert('tbl_user', $data);
    }
    public function generate_random_password($length = 8, $includeSymbols = true)
    {
        $letters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';
        $symbols = '!@#$%^&*()_+-=[]{}|;:,.<>?';

        $characters = $letters . $numbers;
        if ($includeSymbols) {
            $characters .= $symbols;
        }

        $charactersLength = strlen($characters);
        $randomPassword = '';
        for ($i = 0; $i < $length; $i++) {
            $randomPassword .= $characters[random_int(0, $charactersLength - 1)];
        }

        return $randomPassword;
    }
    public function getAll($where = null)
    {
        if ($where) {
            return $this->db->get('tbl_user')->where($where)->result_array();
        } else {
            return $this->db->get('tbl_user')->result_array();
        }
    }
    public function getWhere($iduser)
    {
        $sql = "SELECT a.*,b.level FROM tbl_user a JOIN tbl_level b ON a.idlevel=b.id WHERE a.id='$iduser'";
        return $this->db->query($sql)->row_array();
    }
    public function table($id, $search, $order, $dir, $start, $length)
    {

        $sql = "SELECT a.nama_lengkap, a.username, a.email, a.no_hp, a.aktif, b.level, a.id, c.nama_kota 
                    FROM tbl_user a 
                    LEFT JOIN tbl_level b 
                    ON a.idlevel=b.id
                    LEFT JOIN tbl_kota c
                    ON a.idkota=c.id 
                    WHERE a.id IS NOT NULL";
        if (!empty($search)) {
            $sql .= " AND nama_lengkap LIKE '%$search%' 
                          OR username LIKE '%$search%'
                          OR email LIKE '%$search%'
                          OR aktif LIKE '%$search%'
                          OR `level` LIKE '%$search%'
                          OR `nama_kota` LIKE '%$search%'
                        ";
        }


        if (!empty($order)) {

            $sql .= " ORDER BY $order $dir";
        }

        if ($start != NULL) {
            $sql .= " limit $start , $length";
        }

        return $this->db->query($sql)->result_array();
    }

    public function data_user($id)
    {
        return $this->db->select("a.*, b.level, a.jalan, c.kelurahan, d.kecamatan, e.kota, f.provinsi")
            ->from("tbl_user a")
            ->join("tbl_level b", "a.idlevel=b.id")
            ->join("tbl_kelurahan c", "a.idkelurahan=c.id")
            ->join("tbl_kecamatan d", "a.idkecamatan=d.id")
            ->join("tbl_kota e", "a.idkota=e.id")
            ->join("tbl_provinsi f", "a.idprovinsi=f.id")
            ->where('a.id', $id)
            ->get()
            ->row_array();
    }
    public function update($id, $data)
    {
        return $this->db->where('id', $id)->update('tbl_user', $data);
    }
}
