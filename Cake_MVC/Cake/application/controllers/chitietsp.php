<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Chitietsp extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('ProductModel');
        // if (!$this->session->userdata('user')) {
        //     redirect(base_url('/login'));
        // }
    }

    public function index($id)
    {

        $this->load->view('template/header');
        $result['product'] = $this->ProductModel->getProductById($id);
        $this->load->view('chitietsp/index',$result);
        
        $this->load->view('template/footer');
    }
   
}
