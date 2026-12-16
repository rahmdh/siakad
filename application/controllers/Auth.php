<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $this->goToDefaultPage();
        $data['action'] = "auth";
        $this->form_validation->set_rules('username', 'username', 'trim|required');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');

        if ($this->form_validation->run() == false) {
            $this->load->view('auth/login', $data);
        } else {
            $this->_login();
        }
        // echo CI_VERSION;
    }

    private function _login()
    {
        $username = htmlspecialchars($this->input->post('username', true));
        $password = htmlspecialchars($this->input->post('password', true));

        $user = $this->db->get_where('account', ['username' => $username])->row_array();
        $periode = $this->db->get_where('periode', ['status' => 'on'])->row_array();

        if ($user) {
            if ($user['status'] == 'on') {
                if (password_verify($password, $user['password'])) {
                    $data = [
                        'account_id' => $user['account_id'],
                        'username' => $user['username'],
                        'role' => $user['role'],
                        'file_manager' => true,
                        'periode' => $periode['semester']
                    ];
                    $this->session->set_userdata($data);
                    success('Selamat, anda berhasil masuk kedalam aplikasi');
                    redirect('app');
                } else {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Wrong password!</div>');
                    redirect('auth');
                }
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">This account has not been activated!</div>');
                redirect('auth');
            }
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Account has not registered!</div>');
            redirect('auth');
        }
    }

    public function goToDefaultPage()
    {
        if (!empty($this->session->userdata('role'))) :
            redirect('app');
        endif;
    }

    public function logout()
    {
        $this->session->unset_userdata('account_id');
        $this->session->unset_userdata('nim');
        $this->session->unset_userdata('role');
        $this->session->unset_userdata('file_manager');
        $this->session->unset_userdata('periode');
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">You have been logout!</div>');
        redirect('auth');
    }

    public function blocked()
    {
        $data['title'] = "404 Error Page";
        $data['user'] = $this->db->get_where('account', ['account_id' => $this->session->userdata('account_id')])->row_array();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('auth/blocked', $data);
        $this->load->view('admin/templates/footer');
    }
}
