<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profile extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('UserModel');
        if (!$this->session->userdata('user')) {
            redirect(base_url('/login'));
        }
    }

    public function index()
    {

        $this->load->view('template/header');
        $result['user'] = $this->UserModel->getUserById($this->session->userdata('user')['id']);
        $this->load->view('profile/index', $result);
        $this->load->view('template/footer');
    }
    public function order()
    {

        $this->load->view('template/header');
        $result['user'] = $this->UserModel->getMyorder($this->session->userdata('user')['id']);
        $this->load->view('myOrder/index', $result);
        $this->load->view('template/footer');
    }
    public function changepass()
    {

        $this->load->view('template/header');
        $this->load->view('profile/changepass');
        $this->load->view('template/footer');
    }
    public function edit()
    {

        $this->load->library('form_validation');
        $this->form_validation->set_rules('username', 'username', 'required', ['required' => 'error']);

        if ($this->form_validation->run()) {
            $data = [
                'ten' => $this->input->post('username'),
                'email' => $this->input->post('email'),
                'sdt' => $this->input->post('sdt'),
                'gioitinh' => $this->input->post('gioitinh'),
                'diachi' => $this->input->post('diachi'),
            ];
            $result = $this->UserModel->updateUser($this->session->userdata('user')['id'], $data);

            if ($result) {
                $this->session->set_flashdata('message', 'Update successful');
                redirect(base_url('profile'));
            } else {
                $this->session->set_flashdata('error', 'Update error');
                redirect(base_url('profile'));
            }
        } else {
            $this->index();
        }
    }
    public function changePassword()
    {

        $this->load->library('form_validation');
        $this->form_validation->set_rules('old_pass', 'old_pass', 'required', ['required' => 'error']);
        $this->form_validation->set_rules('new_pass', 'new_pass', 'required', ['required' => 'error']);
        $this->form_validation->set_rules('con_new_pass', 'con_new_pass', 'required', ['required' => 'error']);

        if ($this->form_validation->run()) {
            $data = [
                'ten' => $this->input->post('username'),
                'email' => $this->input->post('email'),
                'sdt' => $this->input->post('sdt'),
                'gioitinh' => $this->input->post('gioitinh'),
                'diachi' => $this->input->post('diachi'),
            ];
            $result = $this->UserModel->updateUser($this->session->userdata('user')['id'], $data);

            if ($result) {
                $this->session->set_flashdata('message', 'Update successful');
                redirect(base_url('profile'));
            } else {
                $this->session->set_flashdata('error', 'Update error');
                redirect(base_url('profile'));
            }
        } else {
            $this->index();
        }
    }
};
