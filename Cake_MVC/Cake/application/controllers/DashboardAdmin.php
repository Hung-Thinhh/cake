<?php
defined('BASEPATH') or exit('No direct script access allowed');

class DashboardAdmin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if(!$this->session->userdata('user')){
        redirect(base_url('/login'));

        }
    }

    public function index()
    {

        $this->load->view('dashboard/header');
        $this->load->view('dashboard/index');
        $this->load->view('template/footer');
    }
    public function logout(){
        $this->session->unset_userdata('user');
        $this->session->set_flashdata('message','Logout successful');
        redirect(base_url('/login'));

    }

    
}
