<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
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

        $this->load->view('dashboard/header');
        $result['user'] = $this->UserModel->getUser();
        $this->load->view('user/index', $result);
        $this->load->view('user/create');
        $this->load->view('template/footer');
    }
    public function edit($id)
    {
        $this->load->view('dashboard/header');
        $result['user'] = $this->UserModel->getUserById($id);
        $this->load->view('user/edit', $result);
        $this->load->view('template/footer');
    }
    public function update($id)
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
            $result = $this->UserModel->updateUser($id, $data);

            if ($result) {
                $this->session->set_flashdata('message', 'Update successful');
                redirect(base_url('user'));
            } else {
                $this->session->set_flashdata('error', 'Update error');
                redirect(base_url('user'));
            }
        } else {
            $this->index();
        }
    }
}
