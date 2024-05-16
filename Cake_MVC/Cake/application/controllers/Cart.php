<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cart extends CI_Controller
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
        
        if($this->session->userdata('user')){
            $id= $this->session->userdata('user')['id'];
            $data['cartItem'] = $this->CartModel->getCart($id);
            $this->load->view('cart/index',$data);
        }else{
            $this->load->view('cart/index');

        }
		$this->load->view('template/footer');
    }


    
}
