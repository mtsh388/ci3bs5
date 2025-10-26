<?php
class LevelModel extends CI_Model
{
  public function data($id)
  {
    return $this->db->get_where('tbl_level', ['id' => $id])->row_array();
  }
  public function list_data()
  {
    return $this->db->get('tbl_level')->result_array();
  }
  public function table($search, $order, $dir, $start, $length)
  {
    $sql = "SELECT * FROM tbl_level WHERE id <> '' ";
    if (!empty($search)) {
      $sql .= " AND (
                `level` LIKE '%$search%' 
               )";
    }
    if (!empty($order) && !empty($dir)) {
      $sql .= " ORDER BY $order $dir";
    }
    if (!empty($start) || !empty($length)) {
      $sql .= " LIMIT $start, $length";
    }
    return $this->db->query($sql)->result_array();
  }
  public function table_akses($idlevel, $search, $order, $dir, $start, $length)
  {
    $sql = "SELECT c.nama_station, d.nama_modul, b.nama_menu, a.*
            FROM tbl_akses a JOIN tbl_menu b ON a.idmenu=b.idmenu
            LEFT JOIN tbl_station c ON b.idstation=c.idstation
            LEFT JOIN tbl_modul d ON b.idmodul=d.idmodul
            WHERE a.idlevel='$idlevel' AND b.status='1'";
    if (!empty($search)) {
      $sql .= " AND (
                c.`nama_station` LIKE '%$search%' 
                OR d.`nama_modul` LIKE '%$search%' 
                OR b.`nama_menu` LIKE '%$search%' 
               )";
    }
    if (!empty($order) && !empty($dir)) {
      $sql .= " ORDER BY $order $dir";
    }
    if (!empty($start) || !empty($length)) {
      $sql .= " LIMIT $start, $length";
    }

    return $this->db->query($sql)->result_array();
  }
  public function cek_exist($level, $id = NULL)
  {
    if (!empty($id)) {
      $this->db->where('id !=', $id);
    }
    $this->db->where('level', $level);
    return $this->db->get('tbl_level')->num_rows();
  }
  public function add($data)
  {
    return $this->db->insert('tbl_level', $data);
  }
  public function update($id, $data)
  {
    return $this->db->where('id', $id)->update('tbl_level', $data);
  }
  public function is_used($id)
  {
    return $this->db->get_where('tbl_user', ['idlevel' => $id])->num_rows();
  }
  public function delete($id)
  {
    return $this->db->where('id', $id)->delete('tbl_level');
  }
}
