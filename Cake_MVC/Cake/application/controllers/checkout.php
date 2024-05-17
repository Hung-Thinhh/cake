<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Checkout extends CI_Controller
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

        $this->load->view('template/header');
		$this->load->model('CartModel');
        $this->load->view('checkout/index');
		$this->load->view('template/footer');
    }


    
}
