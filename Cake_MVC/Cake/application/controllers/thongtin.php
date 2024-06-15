<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Thongtin extends CI_Controller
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
        $this->load->view('thongtin/index');
        $this->load->view('template/footer');
    }
    
}
