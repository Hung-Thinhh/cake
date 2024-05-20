<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cart extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('CartModel');
        if(!$this->session->userdata('user')){
        redirect(base_url('/login'));

        }
    }

    public function index()
    {

        $this->load->view('template/header');
        
        if($this->session->userdata('user')){
            $id= $this->session->userdata('user')['id'];
            $data['cartItem'] = $this->CartModel->getCart($id);
            $this->load->view('cart/index',$data);
        }else{
            $this->load->view('cart/index');

        }
		$this->load->view('template/footer');
    }

    public function remove($id)
    {
        if($this->session->userdata('user')){
            $idUser= $this->session->userdata('user')['id'];
            $result = $this->CartModel->removeCart($id,$idUser);
            if ($result) {
                $response = array(
                    'status' => 'success',
                    'message' => 'Card removed successfully',
                    'id' => $id
                );
                echo json_encode($response);
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Card removed error',
                    'id' => $id
                );
                echo json_encode($response);
            }

        }else{
            $this->load->view('cart/index');
        }
    }

    public function removeAll()
    {
        if($this->session->userdata('user')){
            $idUser= $this->session->userdata('user')['id'];
            $result = $this->CartModel->removeAllCart($idUser);
            if ($result) {
                $response = array(
                    'status' => 'success',
                    'message' => 'Card removed successfully'
                );
                echo json_encode($response);
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Card removed error'
                );
                echo json_encode($response);
            }

        }else{
            $response = array(
                'status' => 'error',
                'message' => 'Card removed error'
            );
            echo json_encode($response);
        }
    }


    
}
