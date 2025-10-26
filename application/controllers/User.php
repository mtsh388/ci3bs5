<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->load->model([
      'MenuModel' => 'M_menu',
      'UsersModel' => 'M_user',
      'GeneralModel' => 'M_general',
      'LevelModel' => 'M_level'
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
      'title' => 'Dashboard'
    ];
    $menus = $this->M_menu->getMenuByLevel($this->idlevel);
    $data['menu_tree'] = $this->M_menu->buildMenuTree($menus);
    $data['menu_tanpa_station'] = array_filter($menus, function ($m) {
      return empty($m['idstation']);
    });
    $breadcrumb = getBreadcrumb($data['menu_tree'], $this->uri->segment(1));
    $data['breadcrumb'] = $breadcrumb;
    $this->load->view('template/header', $data);
    $this->load->view('user/index', $data);
    $this->load->view('template/footer', $data);
  }
  public function profile()
  {
    $data = [
      'title' => 'Profile',
      'user'  => $this->M_user->getWhere(decrypt($this->iduser))
    ];
    $menus = $this->M_menu->getMenuByLevel($this->idlevel);
    $data['menu_tree'] = $this->M_menu->buildMenuTree($menus);
    $data['menu_tanpa_station'] = array_filter($menus, function ($m) {
      return empty($m['idstation']);
    });
    $breadcrumb = getBreadcrumb($data['menu_tree'], $this->uri->segment(1));
    $data['breadcrumb'] = $breadcrumb;
    $this->load->view('template/header', $data);
    $this->load->view('user/profile', $data);
    $this->load->view('template/footer', $data);
  }
}
