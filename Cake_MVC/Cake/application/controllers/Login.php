<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('LoginModel');
        if($this->session->userdata('user')){
        redirect(base_url('/'));}
    }

    public function index()
    {

        $this->load->view('login/index');
        // $this->load->view('template/header');
        $this->load->view('template/footer');
    }

    public function login()
    {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('username', 'Username', 'required', ['required' => 'error']);
        $this->form_validation->set_rules('password', 'Password', 'required', ['required' => 'error']);

        if ($this->form_validation->run()) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            $result = $this->LoginModel->checkLogin($username, $password);

            if ($result->num_rows() > 0) {
                $row = $result->row();
                if (password_verify($password, $row->pass)) {
                    $session_array = [
                        'id' => $row->id,
                        'username' => $row->ten,
                    ];
                    $this->session->set_userdata('user', $session_array);
                    $this->session->set_flashdata('message', 'Login successful');
                    redirect(base_url('/'));
                } else {
                    $this->session->set_flashdata('error', 'Tên đăng nhập hoặc mật khẩu không đúng !');
                    $this->session->set_flashdata('username_value',  $username);
                    $this->session->set_flashdata('password_value', $password);
                    redirect(base_url('login'));
                }
            } else {
                $this->session->set_flashdata('error', 'Tên đăng nhập hoặc mật khẩu không đúng !' . $password);
                redirect(base_url('login'));
            }
        } else {
            $this->index();
        }
    }
}
