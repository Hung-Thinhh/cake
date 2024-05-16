<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Chitietsp extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('ProductModel');
        $this->load->model('CartModel');

        // if (!$this->session->userdata('user')) {
        //     redirect(base_url('/login'));
        // }
    }

    public function index($id)
    {

        $this->load->view('template/header');
        $result['product'] = $this->ProductModel->getProductById($id);
        $result['related'] = $this->ProductModel->getProductsByCategoryId($id,4);
        $this->load->view('chitietsp/index',$result);
        
        $this->load->view('template/footer');
    }
    public function addCard($id)
    {
        $count = $this->input->post('count');
        $iduser= $this->session->userdata('user')['id'];
        $result = $this->CartModel->addCart($id, $count,$iduser);
        if ($result) {
            $this->session->set_flashdata('message', 'add successful');
            $response = array(
                'status' => 'success',
                'message' => 'Card added successfully',
                'id' => $id
            );
        
            // Trả về phản hồi dưới dạng JSON
            echo json_encode($response);
            // redirect(base_url('chitietsp/'.$id));
        } else {
            $this->session->set_flashdata('error', 'Update error' );
            // redirect(base_url('chitietsp/'.$id));
            $response = array(
                'status' => 'error',
                'message' => 'Card added error',
                'id' => $id
            );
        
            // Trả về phản hồi dưới dạng JSON
            echo json_encode($response);

        }
    }
   
}
