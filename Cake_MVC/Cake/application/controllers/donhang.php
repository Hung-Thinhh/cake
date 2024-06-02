<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Donhang extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('DonhangModel');
        if (!$this->session->userdata('user')) {
            redirect(base_url('/login'));
        }
    }

    public function index()
    {

        $this->load->view('dashboard/header');
        $result['donhang'] = $this->DonhangModel->getdonhang();
        $this->load->view('donhang/index', $result);
    }
    public function edit($id)
    {
        $this->load->view('dashboard/header');
        $result['donhang'] = $this->DonhangModel->getdonhangById($id);
        $this->load->view('donhang/edit', $result);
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
    public function duyet($id)
    {
       
           
            $result = $this->DonhangModel->duyetDon($id);

            if ($result) {
                $response = array(
                    'status' => 'success',
                    'message' => 'Ban successfully'
                );
                echo json_encode($response);
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Ban error'
                );
                echo json_encode($response);
            }
        
    }
    public function kduyet($id)
    {
       
           
            $result = $this->DonhangModel->kduyetDon($id);

            if ($result) {
                $response = array(
                    'status' => 'success',
                    'message' => 'Unban successfully'
                );
                echo json_encode($response);
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Unban error'
                );
                echo json_encode($response);
            }
        
    }
}
