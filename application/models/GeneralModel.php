<?php
class GeneralModel extends CI_Model
{

  public function akses($menu, $idlevel)
  {
    return $this->db->query("SELECT a.* 
            FROM tbl_akses a JOIN tbl_menu b ON a.idmenu=b.idmenu
            WHERE b.nama_menu='$menu' AND a.idlevel='$idlevel'")->row_array();
  }
  public function random_password($length = 8)
  {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';

    $random_password = substr(str_shuffle($chars), 0, $length);

    $hashed_password = password_hash($random_password, PASSWORD_BCRYPT);

    return [
      'plain' => $random_password,
      'hash'  => $hashed_password
    ];
  }
}
