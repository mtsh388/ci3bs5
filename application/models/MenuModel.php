<?php
class MenuModel extends CI_Model
{
  public function data($id, $jenis)
  {
    if ($jenis == 'station') {
      $table = 'tbl_station';
      $kolom = 'idstation';
      return $this->db->get_where($table, [$kolom => $id])->row_array();
    } else if ($jenis == 'modul') {
      $table = 'tbl_modul';
      $kolom = 'idmodul';
      return $this->db->get_where($table, [$kolom => $id])->row_array();
    } elseif ($jenis == 'menu') {

      return $this->db->query("SELECT a.*, b.nama_station, c.nama_modul
              FROM tbl_menu a LEFT JOIN tbl_station b
              ON a.idstation=b.idstation
              LEFT JOIN tbl_modul c ON a.idmodul=c.idmodul
              WHERE a.idmenu='$id'")->row_array();
    }
  }
  public function list_data($jenis, $search = NULL)
  {
    if ($jenis == 'station') {
      $table = 'tbl_station';
      $kolom = 'nama_station';
    } else if ($jenis == 'modul') {
      $table = 'tbl_modul';
      $kolom = 'nama_modul';
    } elseif ($jenis == 'menu') {
      $table = 'tbl_menu';
      $kolom = 'nama_menu';
    }
    if (!empty($search)) {
      $this->db->like($kolom, $search);
    }
    return $this->db->get($table)->result_array();
  }
  public function add($data, $jenis)
  {
    if ($jenis == 'station') {
      $hasil =  $this->db->insert('tbl_station', $data);
    } else if ($jenis == 'modul') {
      $hasil = $this->db->insert('tbl_modul', $data);
    } else if ($jenis == 'menu') {
      $hasil = $this->db->insert('tbl_menu', $data);
    } else {
      $hasil = false;
    }
    return $hasil;
  }
  public function update($id, $data, $jenis)
  {
    if ($jenis == 'station') {
      $hasil =  $this->db->where('idstation', $id)->update('tbl_station', $data);
    } else if ($jenis == 'modul') {
      $hasil = $this->db->where('idmodul', $id)->update('tbl_modul', $data);
    } else if ($jenis == 'menu') {
      $hasil = $this->db->where('idmenu', $id)->update('tbl_menu', $data);
    } else {
      $hasil = false;
    }
    return $hasil;
  }
  public function delete($id, $jenis)
  {
    if ($jenis == 'station') {
      $hasil =  $this->db->where('idstation', $id)->delete('tbl_station');
    } else if ($jenis == 'modul') {
      $hasil = $this->db->where('idmodul', $id)->delete('tbl_modul');
    } else if ($jenis == 'menu') {
      $this->db->trans_begin();
      $this->db->where('idmenu', $id)->delete('tbl_menu');
      $this->db->where('idmenu', $id)->delete('tbl_akses');
      if ($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();
        $hasil = false;
      } else {
        $this->db->trans_complete();
        $hasil = true;
      }
    } else {
      $hasil = false;
    }
    return $hasil;
  }
  public function cek_exist($nama, $jenis, $id = NULL)
  {
    if ($jenis == 'station') {
      if (!empty($id)) {
        $this->db->where('idstation !=', $id);
      }
      $this->db->where('nama_station', $nama);
      $query = $this->db->get('tbl_station');
    } else if ($jenis == 'modul') {
      if (!empty($id)) {
        $this->db->where('idmodul !=', $id);
      }
      $this->db->where('nama_modul', $nama);
      $query = $this->db->get('tbl_modul');
    } else if ($jenis == 'menu') {
      if (!empty($id)) {
        $this->db->where('idmenu !=', $id);
      }
      $this->db->where($nama);
      $query = $this->db->get('tbl_menu');
    }

    return $query->num_rows();
  }
  public function is_used($id, $jenis)
  {
    $fieldMap = [
      'station' => 'idstation',
      'modul'   => 'idmodul',
    ];
    if ($jenis == 'menu') {
      $query = $this->db->where(['status' => '1', 'idmenu' => $id])->get('tbl_menu');
    } else {
      $query = $this->db->where($fieldMap[$jenis], $id)->get('tbl_menu');
    }

    return $query->num_rows();
  }

  public function getMenuByLevel($idlevel)
  {
    $this->db->select('m.*, s.nama_station, s.icon as icon_station, d.nama_modul, d.icon_modul');
    $this->db->from('tbl_menu m');
    $this->db->join('tbl_station s', 'm.idstation = s.idstation', 'left');
    $this->db->join('tbl_modul d', 'm.idmodul = d.idmodul', 'left');
    $this->db->join('tbl_akses a', 'm.idmenu = a.idmenu');
    $this->db->where('a.idlevel', $idlevel);
    $this->db->where('m.status', '1');
    $this->db->order_by('s.idstation, d.idmodul, m.idmenu');
    return $this->db->get()->result_array();
  }

  public function buildMenuTree($menus)
  {
    $tree = [];

    foreach ($menus as $row) {
      $sid = $row['idstation'];
      $mid = $row['idmodul'];

      // station
      if (!isset($tree[$sid])) {
        $tree[$sid] = [
          'idstation' => $sid,
          'nama' => $row['nama_station'],
          'icon' => $row['icon_station'],
          'menu' => [],
          'modul' => []
        ];
      }

      if ($mid == NULL) {
        // menu langsung di station
        $tree[$sid]['menu'][] = $row;
      } else {
        if (!isset($tree[$sid]['modul'][$mid])) {
          $tree[$sid]['modul'][$mid] = [
            'idmodul' => $mid,
            'nama' => $row['nama_modul'],
            'icon' => $row['icon_modul'],
            'menu' => []
          ];
        }
        $tree[$sid]['modul'][$mid]['menu'][] = $row;
      }
    }

    return $tree;
  }
  public function table_station($search, $order, $dir, $start, $length)
  {
    $sql = "SELECT * FROM tbl_station WHERE idstation <> '' ";
    if (!empty($search)) {
      $sql .= " AND (
                nama_station LIKE '%$search%' OR 
                `status` LIKE '%$search%' OR 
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
  public function table_modul($search, $order, $dir, $start, $length)
  {
    $sql = "SELECT * FROM tbl_modul WHERE idmodul <> '' ";
    if (!empty($search)) {
      $sql .= " AND (
                nama_modul LIKE '%$search%' OR 
                `status` LIKE '%$search%' OR 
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
  public function table_menu($search, $order, $dir, $start, $length)
  {
    $sql = "SELECT a.*,c.nama_station, b.nama_modul
            FROM tbl_menu a
            LEFT JOIN tbl_modul b ON a.idmodul=b.idmodul
            LEFT JOIN tbl_station c ON a.idstation=c.idstation OR c.idstation=b.idmodul
            WHERE a.idmenu <> '' ";
    if (!empty($search)) {
      $sql .= " AND (
                c.nama_station LIKE '%$search%' OR 
                b.nama_modul LIKE '%$search%' OR 
                a.nama_menu LIKE '%$search%' OR 
                a.`status` LIKE '%$search%' OR 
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
}
