<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Menu extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model([
			'MenuModel' => 'M_menu',
			'GeneralModel' => 'M_general',
			'LevelModel' => 'M_level',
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
			'title' => 'Menu',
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
		$this->load->view('menu/index', $data);
		$this->load->view('template/footer', $data);
	}
	public function table_station()
	{
		$requestData = $_REQUEST;
		$columns        = array('idstation', 'nama_station', 'icon', 'keterangan', 'status', 'idstation');
		$order          = $columns[$requestData['order'][0]['column']];
		$dir            = $requestData['order'][0]['dir'];
		$search         = $requestData['search']['value'];
		$start          = NULL;
		$length         = NULL;
		$query          = $this->M_menu->table_station($search, $order, $dir, $start, $length);
		$totalData      = count($query);
		$totalFiltered  = $totalData;

		$start          = $requestData['start'];
		$length         = $requestData['length'];

		$query          = $this->M_menu->table_station($search, $order, $dir, $start, $length);

		$data = array();
		$no = 1 + $start;
		foreach ($query as $row) {

			$nestedData   = array();
			$nestedData[] = $no++;
			$nestedData[] = $row['nama_station'];
			$nestedData[] = '<i class="' . $row['icon'] . '"></i>';
			$nestedData[] = $row['keterangan'];
			$disabled = '';
			if ($row['nama_station'] == 'Administrator') {
				$disabled .= 'disabled';
			}
			if ($row['status'] == '1') {
				$nestedData[] = '<div class="form-check form-switch">
													<input ' . $disabled . ' class="form-check-input" type="checkbox" role="switch" id="status_' . $row['idstation'] . '" checked>
												</div>';
			} else {
				$nestedData[] = '<div class="form-check form-switch">
													<input ' . $disabled . ' class="form-check-input" type="checkbox" role="switch" id="status_' . $row['idstation'] . '">
												</div>';
			}
			if ($this->akses['r'] == '1' && $this->akses['u'] == '1' && $this->akses['d'] == '1') {
				$nestedData[] = '<div class="dropdown text-center">
												<a href="#" class="text-secondary" data-bs-toggle="dropdown" aria-expanded="false">
													<i class="fa-solid fa-ellipsis-vertical fa-lg"></i>
												</a>
												<ul class="dropdown-menu dropdown-menu-end">
													<li><a class="dropdown-item" href="#" onclick="ModalStation(' . "'" . encrypt($row['idstation']) . "'" . ')">Edit</a></li>
													<li><hr class="dropdown-divider"></li>
													<li><a class="dropdown-item text-danger" href="#" onclick="DeleteStation(' . "'" . encrypt($row['idstation']) . "'" . ')">Hapus</a></li>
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
	public function table_modul()
	{
		$requestData = $_REQUEST;
		$columns        = array('idmodul', 'nama_modul', 'icon_modul', 'keterangan', 'status', 'idmodul');
		$order          = $columns[$requestData['order'][0]['column']];
		$dir            = $requestData['order'][0]['dir'];
		$search         = $requestData['search']['value'];
		$start          = NULL;
		$length         = NULL;
		$query          = $this->M_menu->table_modul($search, $order, $dir, $start, $length);
		$totalData      = count($query);
		$totalFiltered  = $totalData;

		$start          = $requestData['start'];
		$length         = $requestData['length'];

		$query          = $this->M_menu->table_modul($search, $order, $dir, $start, $length);

		$data = array();
		$no = 1 + $start;
		foreach ($query as $row) {

			$nestedData   = array();
			$nestedData[] = $no++;
			$nestedData[] = $row['nama_modul'];
			$nestedData[] = '<i class="' . $row['icon_modul'] . '"></i>';
			$nestedData[] = $row['keterangan'];
			$disabled = '';

			if ($row['status'] == '1') {
				$nestedData[] = '<div class="form-check form-switch">
													<input class="form-check-input" type="checkbox" role="switch" id="status_' . $row['idmodul'] . '" checked>
												</div>';
			} else {
				$nestedData[] = '<div class="form-check form-switch">
													<input class="form-check-input" type="checkbox" role="switch" id="status_' . $row['idmodul'] . '">
												</div>';
			}
			if ($this->akses['r'] == '1' && $this->akses['u'] == '1' && $this->akses['d'] == '1') {
				$nestedData[] = '<div class="dropdown text-center">
												<a href="#" class="text-secondary" data-bs-toggle="dropdown" aria-expanded="false">
													<i class="fa-solid fa-ellipsis-vertical fa-lg"></i>
												</a>
												<ul class="dropdown-menu dropdown-menu-end">
													<li><a class="dropdown-item" href="#" onclick="ModalModul(' . "'" . encrypt($row['idmodul']) . "'" . ')">Edit</a></li>
													<li><hr class="dropdown-divider"></li>
													<li><a class="dropdown-item text-danger" href="#" onclick="DeleteModul(' . "'" . encrypt($row['idmodul']) . "'" . ')">Hapus</a></li>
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
	public function table_menu()
	{
		$requestData = $_REQUEST;
		$columns        = array('idmenu', 'nama_station', 'nama_modul', 'nama_menu', 'icon_menu', 'keterangan', 'status', 'idmenu');
		$order          = $columns[$requestData['order'][0]['column']];
		$dir            = $requestData['order'][0]['dir'];
		$search         = $requestData['search']['value'];
		$start          = NULL;
		$length         = NULL;
		$query          = $this->M_menu->table_menu($search, $order, $dir, $start, $length);
		$totalData      = count($query);
		$totalFiltered  = $totalData;

		$start          = $requestData['start'];
		$length         = $requestData['length'];

		$query          = $this->M_menu->table_menu($search, $order, $dir, $start, $length);

		$data = array();
		$no = 1 + $start;
		foreach ($query as $row) {

			$nestedData   = array();
			$nestedData[] = $no++;
			$nestedData[] = $row['nama_station'];
			$nestedData[] = $row['nama_modul'];
			$nestedData[] = $row['nama_menu'];
			$nestedData[] = $row['link'];
			$nestedData[] = '<i class="' . $row['icon_menu'] . '"></i>';
			$nestedData[] = $row['keterangan'];
			$disabled = '';
			if ($row['nama_station'] == 'Administrator') {
				$disabled .= 'disabled';
			}
			if ($row['status'] == '1') {
				$nestedData[] = '<div class="form-check form-switch">
													<input ' . $disabled . ' class="form-check-input" type="checkbox" role="switch" id="status_' . $row['idmenu'] . '" checked onclick="UpdateStatus(' . "'" . encrypt($row['idmenu']) . "','menu'" . ')">
												</div>';
			} else {
				$nestedData[] = '<div class="form-check form-switch">
													<input ' . $disabled . ' class="form-check-input" type="checkbox" role="switch" id="status_' . $row['idmenu'] . '" onclick="UpdateStatus(' . "'" . encrypt($row['idmenu']) . "','menu'" . ')">
												</div>';
			}
			if ($this->akses['r'] == '1' && $this->akses['u'] == '1' && $this->akses['d'] == '1') {
				$nestedData[] = '<div class="dropdown text-center">
													<a href="#" class="text-secondary" data-bs-toggle="dropdown" aria-expanded="false">
														<i class="fa-solid fa-ellipsis-vertical fa-lg"></i>
													</a>
													<ul class="dropdown-menu dropdown-menu-end">
														<li><a class="dropdown-item" href="#" onclick="ModalMenu(' . "'" . encrypt($row['idmenu']) . "'" . ')">Edit</a></li>
														<li><hr class="dropdown-divider"></li>
														<li><a class="dropdown-item text-danger" href="#" onclick="DeleteMenu(' . "'" . encrypt($row['idmenu']) . "'" . ')">Hapus</a></li>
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
	public function get_data()
	{
		if ($this->akses['r'] == '1') {
			if (empty($_GET['sub'])) {
				# code...
			} else if ($_GET['sub'] == 'station') {
				$idstation = decrypt($this->input->post('id'));
				$data = $this->M_menu->data($idstation, 'station');
			} else if ($_GET['sub'] == 'modul') {
				$idmodul = decrypt($this->input->post('id'));
				$data = $this->M_menu->data($idmodul, 'modul');
			} else if ($_GET['sub'] == 'menu') {
				$idmenu = decrypt($this->input->post('id'));
				$data = $this->M_menu->data($idmenu, 'menu');
			} else if ($_GET['sub'] == 'list-station') {
				$key  = 0;
				$data = array();
				$search = $this->input->post('search');
				$list = $this->M_menu->list_data('station', $search);
				foreach ($list as $r) {
					$data[$key]['id']   = $r['idstation'];
					$data[$key]['text'] = $r['nama_station'];
					$key++;
				}
			} else if ($_GET['sub'] == 'list-modul') {
				$key  = 0;
				$data = array();
				$search = $this->input->post('search');
				$list = $this->M_menu->list_data('modul', $search);
				foreach ($list as $r) {
					$data[$key]['id']   = $r['idmodul'];
					$data[$key]['text'] = $r['nama_modul'];
					$key++;
				}
			}
			echo json_encode($data);
		}
	}
	public function add()
	{
		if ($this->akses['r'] == '1' && $this->akses['c'] == '1') {
			if ($_GET['sub'] == 'station') {
				$data = [
					'nama_station' => $this->input->post('station_nama_station'),
					'icon' => $this->input->post('station_icon'),
					'keterangan' => $this->input->post('station_keterangan')
				];
				if (empty($data['nama_station']) || empty($data['icon'])) {
					$result['msg'] = 'Nama Station & Icon harus diisi';
				} else {
					$cek_exist = $this->M_menu->cek_exist($data['nama_station'], 'station');
					if ($cek_exist > 0) {
						$result['msg'] = 'Nama Station sudah terdaftar';
					} else {
						if ($this->M_menu->add($data, 'station')) {
							$result['msg'] = 'OK';
						} else {
							$result['msg'] = 'Simpan data gagal';
						}
					}
				}
			} else if ($_GET['sub'] == 'modul') {
				$data = [
					'nama_modul' => $this->input->post('modul_nama_modul'),
					'icon_modul' => $this->input->post('modul_icon'),
					'keterangan' => $this->input->post('modul_keterangan')
				];
				if (empty($data['nama_modul'])) {
					$result['msg'] = 'Nama Modul harus diisi';
				} else {
					$cek_exist = $this->M_menu->cek_exist($data['nama_modul'], 'modul');
					if ($cek_exist > 0) {
						$result['msg'] = 'Nama Modul sudah tedaftar';
					} else {
						if ($this->M_menu->add($data, 'modul')) {
							$result['msg'] = 'OK';
						} else {
							$result['msg'] = 'Simpan data gagal';
						}
					}
				}
			} else if ($_GET['sub'] == 'menu') {
				$data = [
					'idstation'   => $this->input->post('idstation'),
					'idmodul'     => empty($this->input->post('idmodul')) ? NULL : $this->input->post('idmodul'),
					'nama_menu'   => $this->input->post('nama_menu'),
					'link'        => $this->input->post('link'),
					'icon_menu'   => $this->input->post('menu_icon'),
					'keterangan'  => $this->input->post('menu_keterangan'),
				];

				if (empty($data['nama_menu'])) {
					$result['msg'] = 'Nama menu harus diisi';
				} elseif (empty($data['link'])) {
					$result['msg'] = 'Link harus diisi';
				} else {
					$cek_exist = $this->M_menu->cek_exist(
						['nama_menu' => $data['nama_menu'], 'link' => $data['link']],
						'menu'
					);
					if ($cek_exist > 0) {
						$result['msg'] = 'Nama menu & Link sudah terdaftar';
					} else {
						$this->db->trans_begin();

						if ($this->M_menu->add($data, 'menu')) {
							$idmenu = $this->db->insert_id();
							$list_level = $this->M_level->list_data();
							$data_akses_batch = [];
							foreach ($list_level as $key) {
								$akses = ($key['level'] == 'Administrator')
									? ['c' => '1', 'r' => '1', 'u' => '1', 'd' => '1']
									: ['c' => '0', 'r' => '0', 'u' => '0', 'd' => '0'];

								$akses['idmenu'] = $idmenu;
								$akses['idlevel'] = $key['id'];
								$data_akses_batch[] = $akses;
							}
							$this->db->insert_batch('tbl_akses', $data_akses_batch);
							if ($this->db->trans_status() === FALSE) {
								$this->db->trans_rollback();
								$result['msg'] = 'Simpan data gagal';
							} else {
								$this->db->trans_commit();
								$result['msg'] = 'OK';
							}
						} else {
							$result['msg'] = 'Simpan data gagal';
						}
					}
				}
			}
			echo json_encode($result);
		}
	}
	public function update()
	{
		if ($this->akses['r'] == '1' && $this->akses['u'] == '1') {
			if ($_GET['sub'] == 'station') {
				$data = [
					'nama_station' => $this->input->post('station_nama_station'),
					'icon' => $this->input->post('station_icon'),
					'keterangan' => $this->input->post('station_keterangan')
				];
				$idstation = decrypt($this->input->post('station_idstation'));
				if (empty($data['nama_station']) || empty($data['icon'])) {
					$result['msg'] = 'Nama Station & Icon harus diisi';
				} else {
					$cek_exist = $this->M_menu->cek_exist($data['nama_station'], 'station', $idstation);
					if ($cek_exist > 0) {
						$result['msg'] = 'Nama Station sudah terdaftar';
					} else {
						if ($this->M_menu->update($idstation, $data, 'station')) {
							$result['msg'] = 'OK';
						} else {
							$result['msg'] = 'Simpan data gagal';
						}
					}
				}
			} else if ($_GET['sub'] == 'modul') {
				$idmodul = decrypt($this->input->post('modul_idmodul'));
				$data = [
					'nama_modul' => $this->input->post('modul_nama_modul'),
					'icon_modul' => $this->input->post('modul_icon'),
					'keterangan' => $this->input->post('modul_keterangan')
				];
				if (empty($data['nama_modul'])) {
					$result['msg'] = 'Nama Modul harus diisi';
				} else {
					$cek_exist = $this->M_menu->cek_exist($data['nama_modul'], 'modul', $idmodul);
					if ($cek_exist > 0) {
						$result['msg'] = 'Nama Modul sudah tedaftar';
					} else {
						if ($this->M_menu->update($idmodul, $data, 'modul')) {
							$result['msg'] = 'OK';
						} else {
							$result['msg'] = 'Simpan data gagal';
						}
					}
				}
			} else if ($_GET['sub'] == 'menu') {
			} elseif ($_GET['sub'] == 'update-status') {
				$jenis = $this->input->get('jenis');
				if ($jenis == 'station') {
					# code...
				} else if ($jenis == 'modul') {
					# code...
				} else if ($jenis == 'menu') {
					$idmenu = decrypt($this->input->post('id'));
					$row = $this->M_menu->data($idmenu, 'menu');
					if ($row['status'] == '1') {
						$data = [
							'status' => '0'
						];
					} else {
						$data = [
							'status' => '1'
						];
					}
					if ($this->M_menu->update($idmenu, $data, 'menu')) {
						$result['msg'] = 'OK';
					} else {
						$result['msg'] = 'Simpan data gagal';
					}
				}
			}
			echo json_encode($result);
		}
	}
	public function delete()
	{
		if ($this->akses['r'] == '1' && $this->akses['d'] == '1') {
			$sub = $this->input->get('sub');

			$result = ['msg' => 'Terjadi kesalahan'];
			if ($sub == 'station') {
				$idstation = decrypt($this->input->post('idstation'));

				$cek_used = $this->M_menu->is_used($idstation, 'station');

				if ($cek_used) {
					$result['msg'] = 'Station tidak dapat dihapus, karena sudah digunakan';
				} else {
					if ($this->M_menu->delete($idstation, 'station')) {
						$result = ['msg' => 'OK'];
					} else {
						$result['msg'] = 'Gagal menghapus station';
					}
				}
			} elseif ($sub == 'modul') {
				$idmodul = decrypt($this->input->post('idmodul'));
				$cek_used = $this->M_menu->is_used($idmodul, 'modul');

				if ($cek_used) {
					$result['msg'] = 'Modul tidak dapat dihapus, karena sudah digunakan';
				} else {
					if ($this->M_menu->delete($idmodul, 'modul')) {
						$result = ['msg' => 'OK'];
					} else {
						$result['msg'] = 'Gagal menghapus modul';
					}
				}
			} elseif ($sub == 'menu') {
				$idmenu = decrypt($this->input->post('idmenu'));
				$cek_used = $this->M_menu->is_used($idmenu, 'menu');

				if ($cek_used) {
					$result['msg'] = 'Menu tidak dapat dihapus, karena Status Aktif';
				} else {
					if ($this->M_menu->delete($idmenu, 'menu')) {
						$result = ['msg' => 'OK'];
					} else {
						$result['msg'] = 'Gagal menghapus menu';
					}
				}
			}
			echo json_encode($result);
		}
	}
}
