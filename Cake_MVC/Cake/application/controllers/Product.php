<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Product extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('ProductModel');
        if (!$this->session->userdata('user')) {
            redirect(base_url('/login'));
        }
    }

    public function index()
    {

        $this->load->view('dashboard/header');
        $result['product'] = $this->ProductModel->getProduct();
        $this->load->view('product/index', $result);
        $this->load->view('product/create');
        $this->load->view('template/footer');
    }
    public function edit($id)
    {
        $this->load->view('dashboard/header');
        $result['product'] = $this->ProductModel->getProductById($id);
        $this->load->view('product/edit', $result);
        $this->load->view('template/footer');
    }
    public function update($id)
    {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('name', 'name', 'required', ['required' => 'error']);
        $this->form_validation->set_rules('gia', 'gia', 'required', ['required' => 'error']);

        if ($this->form_validation->run()) {
            $data = [
                'ten_sp' => $this->input->post('name'),
                'gia' => $this->input->post('gia'),
            ];
            $result = $this->ProductModel->updateProduct($id, $data);

            if ($result) {
                $this->session->set_flashdata('message', 'Update successful');
                redirect(base_url('product'));
            } else {
                $this->session->set_flashdata('error', 'Update error' );
                redirect(base_url('product/edit/'.$id));
            }
        } else {
            $this->index();
        }
    }
}
