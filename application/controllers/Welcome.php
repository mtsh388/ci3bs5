<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Welcome extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->load->model([
      'WelcomeModel' => 'M_welcome',
      'GeneralModel' => 'M_general',
      'UsersModel' => 'M_user',
    ]);
  }
  public function index()
  {
    $data = [
      'title' => 'Selamat Datang',
      'menu' => $this->uri->segment(1)
    ];
    // $this->load->view('landingpage/header', $data);
    $this->load->view('welcome/index', $data);
    // $this->load->view('landingpage/footer', $data);
  }
  public function register()
  {

    $data = [
      'title' => 'Selamat Datang',
      'menu' => $this->uri->segment(1)
    ];
    $this->load->view('welcome/register', $data);
  }
  public function forgot_password()
  {
    $data = [
      'title' => 'Selamat Datang',
      'menu' => $this->uri->segment(1)
    ];
    $this->load->view('welcome/forgot_password', $data);
  }
  public function save_data()
  {
    $this->form_validation->set_rules("nama_lengkap", "Nama Lengkap", "required|trim");
    $this->form_validation->set_rules("username", "Username", "required|trim|is_unique[tbl_user.username]");
    $this->form_validation->set_rules("email", "Email", "required|trim|is_unique[tbl_user.email]");
    $this->form_validation->set_rules("password", "Password", "required|trim|min_length[6]");

    if ($this->form_validation->run() === false) {
      $result['msg']   = validation_errors('<li>', '</li>');
    } else {
      $nama_lengkap = encrypt($this->input->post('nama_lengkap', true));
      $username     = encrypt($this->input->post('username', true));
      $email        = encrypt($this->input->post('email', true));
      $password     = password_hash($this->input->post('password'), PASSWORD_BCRYPT);

      // Simpan ke database
      $this->db->insert('tbl_user', [
        'nama_lengkap' => $nama_lengkap,
        'username'     => $username,
        'email'        => $email,
        'password'     => $password,
        'idlevel'      => '1',
      ]);

      $result['msg'] = 'OK';
    }

    echo json_encode($result);
  }

  public function login()
  {
    $this->form_validation->set_rules("username", 'Username', 'required|trim');
    $this->form_validation->set_rules("password", 'Password', 'required|trim');

    if ($this->form_validation->run() === false) {
      $result = [
        'msg'    => validation_errors('<li>', '</li>')
      ];
    } else {
      $username = encrypt($this->input->post('username', true));
      $password = $this->input->post('password', true);

      $user = $this->db->get_where('tbl_user', ['username' => $username])->row();

      if ($user) {
        if (password_verify($password, $user->password)) {
          $this->session->set_userdata([
            'iduser'   => encrypt($user->id),
            'username' => encrypt($user->username),
            'idlevel'  => $user->idlevel,
            'id_unit_tugas' => $user->id_unit_tugas
          ]);

          $result = [
            'msg'    => "OK",
            'redirect' => base_url('dashboard')
          ];
        } else {
          $result = [
            'msg'    => "Password salah!"
          ];
        }
      } else {
        $result = [
          'msg'    => "Username tidak ditemukan!"
        ];
      }
    }

    echo json_encode($result);
  }
  public function send_password()
  {
    $this->form_validation->set_rules("username", "Username or Email", "trim|required");
    if ($this->form_validation->run() === false) {
      $result['msg'] = 'Username or Email is required';
    } else {
      $username = encrypt($this->input->post('username'));
      $this->db->where('username', $username);
      $this->db->or_where('email', $username);
      $query = $this->db->get('tbl_user');
      if ($query->num_rows() != 1) {
        $result['msg'] = 'Account not found';
      } else {
        $user = $query->row_array();
        $result_password = $this->M_general->random_password();
        $plain_password = $result_password['plain'];
        $hash_password  = $result_password['hash'];
        $this->db->trans_begin();
        $data = [
          'password' => $hash_password,
          'change_pass' => 0,
        ];
        if ($this->M_user->update($user['id'], $data)) {
          $this->email->from('support@dtgroup.co.id', 'Digital Transformasi Group - Support');
          $this->email->to(decrypt($user['email']), decrypt($user['nama_lengkap']));
          $html = '
                    <div style="font-family:Arial,Helvetica,sans-serif;background-color:#f4f6f8;padding:20px;">
                      <div style="max-width:600px;margin:0 auto;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 2px 6px rgba(0,0,0,0.1);">
                        <div style="background:#007bff;color:#fff;padding:16px 20px;">
                          <h2 style="margin:0;">Digital Transformasi Group</h2>
                        </div>
                        <div style="padding:24px;">
                          <p>Hi <b>' . htmlspecialchars(decrypt($user['nama_lengkap'])) . '</b>,</p>
                          <p>Your account password has been successfully reset. Please use the temporary password below to log in:</p>
                          <div style="background:#f8f9fa;border-left:5px solid #007bff;padding:12px 16px;margin:16px 0;">
                            <p style="font-size:16px;margin:0;"><b>New Password:</b> ' . htmlspecialchars($plain_password) . '</p>
                          </div>
                          <p>We recommend that you change your password immediately after logging in for security reasons.</p>
                          <p style="margin-top:30px;">Best regards,<br><b>Digital Transformasi Group Support Team</b></p>
                        </div>
                        <div style="background:#f1f1f1;padding:12px 20px;text-align:center;font-size:12px;color:#888;">
                          &copy; ' . date('Y') . ' Digital Transformasi Group. All rights reserved.
                        </div>
                      </div>
                    </div>
                  ';
          $this->email->message($html);
          if ($this->email->send()) {
            $this->db->trans_commit();
            $result['msg'] = 'OK';
          } else {
            $this->db->trans_rollback();
            $result['msg'] = 'Failed to send email. Please try again later.';
          }
        } else {
          $this->db->trans_rollback();
          $result['msg'] = 'Password reset failed';
        }
      }
    }
    echo json_encode($result);
  }
  public function logout()
  {

    $this->session->sess_destroy();

    redirect(base_url()); // ganti 'auth/login' sesuai route/login controller Anda
  }
}
