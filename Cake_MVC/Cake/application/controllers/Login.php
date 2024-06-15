<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('LoginModel');
        if ($this->session->userdata('user')) {
            redirect(base_url('/'));
        }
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
                        'username' => $row->ten,'quyen' => $row->quyen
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

    public function dangky()
    {

        $this->load->view('dangky/index');
        // $this->load->view('template/header');
        $this->load->view('template/footer');
    }

    public function senddangky()
    {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('username', 'Username', 'required', ['required' => 'error']);
        $this->form_validation->set_rules('password', 'Password', 'required', ['required' => 'error']);
        $this->form_validation->set_rules('sdt', 'sdt', 'required', ['required' => 'error']);
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]', ['required' => 'error']);
        $this->form_validation->set_rules('password2', 'Confirm New Password', 'required|matches[password]', [
            'required' => 'The confirm new password field is required',
            'matches' => 'The confirm new password does not match the new password'
        ]);
        $username = $this->input->post('username');
        $password =password_hash($this->input->post('password'), PASSWORD_DEFAULT); 
        $sdt = $this->input->post('sdt');
        if ($this->form_validation->run()) {
            if (!$this->LoginModel->is_username_unique($username)) {
                $this->session->set_flashdata('error', 'Tên đăng nhập đã được sử dụng !');
                $this->session->set_flashdata('username_value',  $username);
                $this->session->set_flashdata('password_value', $password);
                $this->session->set_flashdata('sdt_value', $sdt);
                redirect(base_url('dangky'));
            
            } elseif (!$this->LoginModel->is_phone_unique($sdt)) {
                $this->session->set_flashdata('error', 'Số điện thoại đã được sử dụng !');
                $this->session->set_flashdata('username_value',  $username);
                $this->session->set_flashdata('password_value', $password);
                $this->session->set_flashdata('sdt_value', $sdt);
                redirect(base_url('dangky'));
            }
            
            
             else {
                // Tạo người dùng mới
                $data = array(
                    'ten' => $username,
                    'pass' => $password,
                    'sdt' => $sdt
                );
                $result = $this->LoginModel->NewCustomer($data);

                if ($result) {
                    $row = $result->row();
                   
                        $session_array = [
                            'id' => $row->id,
                            'username' => $row->ten,
                            'quyen' => $row->quyen,
                        ];
                        $this->session->set_userdata('user', $session_array);
                        $this->session->set_flashdata('message', 'Login successful');
                        redirect(base_url('/'));
                    
                } else {
                    $this->session->set_flashdata('error', 'Tên đăng nhập hoặc mật khẩu không đúng !' . $password);
                    redirect(base_url('dangky'));
                }
            }
        } else {
            $this->session->set_flashdata('username_value',  $username);
            $this->session->set_flashdata('password_value', $password);
            $this->session->set_flashdata('sdt_value', $sdt);
            $this->session->set_flashdata('error', 'Oops, đã có lỗi !');
            redirect(base_url('dangky'));
            // $this->index();
        }
    }
}
