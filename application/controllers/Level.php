<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Level extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->load->model([
      'MenuModel' => 'M_menu',
      'LevelModel' => 'M_level',
      'GeneralModel' => 'M_general',
      'UsersModel' => 'M_user',
    ]);
    $this->idlevel = $this->session->userdata('idlevel');
    $this->iduser = $this->session->userdata('iduser');
    $this->menu = $this->uri->segment(1);
    $this->akses = $this->M_general->akses($this->menu, $this->idlevel);

    if (empty($this->session->userdata('iduser'))) {
      redirect(base_url());
    }
  }
  public function index()
  {
    $data = [
      'title' => 'Level',
      'menu' => $this->menu
    ];
    $menus = $this->M_menu->getMenuByLevel($this->idlevel);
    $data['menu_tree'] = $this->M_menu->buildMenuTree($menus);
    $data['menu_tanpa_station'] = array_filter($menus, function ($m) {
      return empty($m['idstation']);
    });
    $breadcrumb = getBreadcrumb($data['menu_tree'], $this->uri->segment(1));
    $data['breadcrumb'] = $breadcrumb;
    $this->load->view('template/header', $data);
    $this->load->view('level/index', $data);
    $this->load->view('template/footer', $data);
  }
  public function table()
  {
    $requestData = $_REQUEST;
    $columns        = array('id', 'level', 'keterangan', 'status', 'id');
    $order          = $columns[$requestData['order'][0]['column']];
    $dir            = $requestData['order'][0]['dir'];
    $search         = $requestData['search']['value'];
    $start          = NULL;
    $length         = NULL;
    $query          = $this->M_level->table($search, $order, $dir, $start, $length);
    $totalData      = count($query);
    $totalFiltered  = $totalData;

    $start          = $requestData['start'];
    $length         = $requestData['length'];

    $query          = $this->M_level->table($search, $order, $dir, $start, $length);

    $data = array();
    $no = 1 + $start;
    foreach ($query as $row) {

      $nestedData   = array();
      $nestedData[] = $no++;
      $nestedData[] = $row['level'];
      $nestedData[] = $row['keterangan'];
      $disabled = '';
      if ($row['level'] == 'Administrator') {
        $disabled .= 'disabled';
      }
      $onclick = '';
      if ($row['status'] == '1') {
        $onclick = 'onclick="ModalAkses(' . "'" . encrypt($row['id']) . "'" . ')"';
        $nestedData[] = '<div class="form-check form-switch">
													<input ' . $disabled . ' class="form-check-input" type="checkbox" role="switch" id="status_' . $row['id'] . '" checked onclick="UpdateStatus(' . "'" . encrypt($row['id']) . "'" . ')">
												</div>';
      } else {
        $nestedData[] = '<div class="form-check form-switch">
													<input ' . $disabled . ' class="form-check-input" type="checkbox" role="switch" id="status_' . $row['id'] . '" onclick="UpdateStatus(' . "'" . encrypt($row['id']) . "'" . ')">
												</div>';
      }
      if ($this->akses['r'] == '1' && $this->akses['u'] == '1' && $this->akses['d'] == '1') {
        $nestedData[] = '<div class="dropdown text-center">
												<a href="#" class="text-secondary" data-bs-toggle="dropdown" aria-expanded="false">
													<i class="fa-solid fa-ellipsis-vertical fa-lg"></i>
												</a>
												<ul class="dropdown-menu dropdown-menu-end">
													<li><a class="dropdown-item" href="#" ' . $onclick . '>Set Akses</a></li>
													<li><a class="dropdown-item" href="#" onclick="ModalForm(' . "'" . encrypt($row['id']) . "'" . ')">Edit</a></li>
													<li><hr class="dropdown-divider"></li>
													<li><a class="dropdown-item text-danger" href="#" onclick="Deleted(' . "'" . encrypt($row['id']) . "'" . ')">Hapus</a></li>
												</ul>
											</div>
											';
      } else {
        $nestedData[] = '';
      }
      $data[] = $nestedData;
    }
    $output_data = array(
      "draw"            => intval($requestData['draw']),
      "recordsTotal"    => intval($totalData),
      "recordsFiltered" => intval($totalFiltered),
      "data"            => $data
    );
    echo json_encode($output_data);
  }
  public function table_akses()
  {
    $requestData = $_REQUEST;
    $columns        = array('nama_station', 'nama_modul', 'nama_menu', 'id', 'id', 'id', 'id');
    $order          = $columns[$requestData['order'][0]['column']];
    $dir            = $requestData['order'][0]['dir'];
    $search         = $requestData['search']['value'];
    $idlevel        = !empty($this->input->post('idlevel')) ? decrypt($this->input->post('idlevel')) : NULL;

    $start          = NULL;
    $length         = NULL;
    $query          = $this->M_level->table_akses($idlevel, $search, $order, $dir, $start, $length);
    $totalData      = count($query);
    $totalFiltered  = $totalData;

    $start          = $requestData['start'];
    $length         = $requestData['length'];

    $query          = $this->M_level->table_akses($idlevel, $search, $order, $dir, $start, $length);

    $data = array();
    $no = 1 + $start;
    foreach ($query as $row) {

      $nestedData   = array();
      $nestedData[] = $row['nama_station'];
      $nestedData[] = $row['nama_modul'];
      $nestedData[] = $row['nama_menu'];

      if ($row['r'] == '1') {
        $nestedData[] = '<div class="form-check form-switch">
													<input class="form-check-input" type="checkbox" role="switch" id="read_' . $row['id'] . '" checked onclick="UpdateAkses(' . "'" . encrypt($row['id']) . "','read'" . ')">
												</div>';
      } else {
        $nestedData[] = '<div class="form-check form-switch">
													<input class="form-check-input" type="checkbox" role="switch" id="read_' . $row['id'] . '" onclick="UpdateAkses(' . "'" . encrypt($row['id']) . "','read'" . ')">
												</div>';
      }
      if ($row['c'] == '1') {
        $nestedData[] = '<div class="form-check form-switch">
													<input class="form-check-input" type="checkbox" role="switch" id="create_' . $row['id'] . '" checked onclick="UpdateAkses(' . "'" . encrypt($row['id']) . "','create'" . ')">
												</div>';
      } else {
        $nestedData[] = '<div class="form-check form-switch">
													<input class="form-check-input" type="checkbox" role="switch" id="create_' . $row['id'] . '" onclick="UpdateAkses(' . "'" . encrypt($row['id']) . "','create'" . ')">
												</div>';
      }
      if ($row['u'] == '1') {
        $nestedData[] = '<div class="form-check form-switch">
													<input class="form-check-input" type="checkbox" role="switch" id="update_' . $row['id'] . '" checked onclick="UpdateAkses(' . "'" . encrypt($row['id']) . "','update'" . ')">
												</div>';
      } else {
        $nestedData[] = '<div class="form-check form-switch">
													<input class="form-check-input" type="checkbox" role="switch" id="update_' . $row['id'] . '" onclick="UpdateAkses(' . "'" . encrypt($row['id']) . "','update'" . ')">
												</div>';
      }
      if ($row['d'] == '1') {
        $nestedData[] = '<div class="form-check form-switch">
													<input class="form-check-input" type="checkbox" role="switch" id="delete_' . $row['id'] . '" checked onclick="UpdateAkses(' . "'" . encrypt($row['id']) . "','delete'" . ')">
												</div>';
      } else {
        $nestedData[] = '<div class="form-check form-switch">
													<input class="form-check-input" type="checkbox" role="switch" id="delete_' . $row['id'] . '" onclick="UpdateAkses(' . "'" . encrypt($row['id']) . "','delete'" . ')">
												</div>';
      }

      $data[] = $nestedData;
    }
    $output_data = array(
      "draw"            => intval($requestData['draw']),
      "recordsTotal"    => intval($totalData),
      "recordsFiltered" => intval($totalFiltered),
      "data"            => $data
    );
    echo json_encode($output_data);
  }
  public function add()
  {
    if ($this->akses['r'] == '1' && $this->akses['c'] == '1') {
      $data = $this->input->post();
      unset($data['id']);

      if (empty($data['level'])) {
        $result['msg'] = 'Level harus diisi';
      } else {
        $cek_exist = $this->M_level->cek_exist($data['level']);
        if ($cek_exist > 0) {
          $result['msg'] = 'Level sudah terdaftar';
        } else {
          $this->db->trans_begin();

          if ($this->M_level->add($data)) {
            $idlevel = $this->db->insert_id();
            $list_menu = $this->M_menu->list_data('menu');
            $data_akses = [];
            foreach ($list_menu as $menu) {
              $data_akses[] = [
                'idlevel' => $idlevel,
                'idmenu'  => $menu['idmenu'],
                'c'       => '0',
                'r'       => '0',
                'u'       => '0',
                'd'       => '0',
              ];
            }
            if (!empty($data_akses)) {
              $this->db->insert_batch('tbl_akses', $data_akses);
            }
            if ($this->db->trans_status() === TRUE) {
              $this->db->trans_commit();
              $result['msg'] = 'OK';
            } else {
              $this->db->trans_rollback();
              $result['msg'] = 'Terjadi kesalahan saat menyimpan data akses';
            }
          } else {
            $this->db->trans_rollback();
            $result['msg'] = 'Simpan data gagal';
          }
        }
      }

      echo json_encode($result);
    }
  }
  public function update()
  {
    if ($this->akses['r'] == '1' && $this->akses['u'] == '1') {
      $sub = $this->input->get('sub');
      if (empty($sub)) {
        $data = $this->input->post();
        $id = decrypt($data['id']);
        unset($data['id']);
        if (empty($data['level'])) {
          $result['msg'] = 'Level harus diisi';
        } else {
          $cek_exist = $this->M_level->cek_exist($data['level'], $id);
          if ($cek_exist > 0) {
            $result['msg'] = 'Level sudah terdaftar';
          } else {
            if ($this->M_level->update($id, $data)) {
              $result['msg'] = 'OK';
            } else {
              $result['msg'] = 'Simpan data gagal';
            }
          }
        }
      } else if ($sub == 'status') {
        $id = decrypt($this->input->post('id'));
        $row = $this->M_level->data($id);
        $data['status'] = ($row['status'] == '1') ? '0' : '1';
        if ($this->M_level->update($id, $data)) {
          $result['msg'] = 'OK';
        } else {
          $result['msg'] = 'Update Status gagal';
        }
      } else if ($sub == 'akses') {
        $jenis = $this->input->post('jenis');
        $id = decrypt($this->input->post('id'));
        $row = $this->db->get_where('tbl_akses', ['id' => $id])->row_array();
        if ($jenis == 'read') {
          if ($row['r'] == '1') {
            $data = [
              'r' => '0',
              'c' => '0',
              'u' => '0',
              'd' => '0',
            ];
          } else {
            $data = [
              'r' => '1'
            ];
          }
        } else if ($jenis == 'create') {
          if ($row['c'] == '1') {
            $data = [
              'c' => '0'
            ];
          } else {
            $data = [
              'c' => '1'
            ];
          }
        } else if ($jenis == 'update') {
          if ($row['u'] == '1') {
            $data = [
              'u' => '0'
            ];
          } else {
            $data = [
              'u' => '1'
            ];
          }
        } else if ($jenis == 'delete') {
          if ($row['d'] == '1') {
            $data = [
              'd' => '0'
            ];
          } else {
            $data = [
              'd' => '1'
            ];
          }
        }
        if ($this->db->where('id', $id)->update('tbl_akses', $data)) {
          $result['msg'] = 'OK';
        } else {
          $result['msg'] = 'Simpan data gagal';
        }
      }
      echo json_encode($result);
    }
  }
  public function delete()
  {
    if ($this->akses['r'] == '1' && $this->akses['d'] == '1') {
      $id = decrypt($this->input->post('id'));
      $is_used = $this->M_level->is_used($id);
      if ($is_used > 0) {
        $result['msg'] = 'Level sedang digunakan';
      } else {
        if ($this->M_level->delete($id)) {
          $result['msg'] = 'OK';
        } else {
          $result['msg'] = 'Hapus data gagal';
        }
      }
      echo json_encode($result);
    }
  }
  public function get_data()
  {
    if ($this->akses['r'] == '1') {
      $sub = $this->input->get('sub');
      if ($sub == 'data') {
        $id = decrypt($this->input->post('id'));
        $data = $this->M_level->data($id);
      } else {
        # code...
      }
      echo json_encode($data);
    }
  }
}
