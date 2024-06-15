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
    }
    public function edit($id)
    {
        $this->load->view('dashboard/header');
        $result['product'] = $this->ProductModel->getProductById($id);
        $result['loai'] = $this->ProductModel->getCategory();

        $this->load->view('product/edit', $result);
    }
    public function viewcreate()
    {
        $this->load->view('dashboard/header');
        $result['loai'] = $this->ProductModel->getCategory();

        $this->load->view('product/create', $result);
    }
    public function create()
    {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('name', 'name', 'required', ['required' => 'error']);
        $this->form_validation->set_rules('gia', 'gia', 'required', ['required' => 'error']);
        $this->form_validation->set_rules('id_loai', 'id_loai', 'required', ['required' => 'error']);
        $this->form_validation->set_rules('mota', 'mota', 'required', ['required' => 'error']);

        if ($this->form_validation->run()) {
            $ori_filename = $_FILES['image']['name'];
            $new_name = time() . "" . str_replace(' ', '-', $ori_filename);
            $config = [
                'upload_path' => './public/img/img',
                'allowed_types' => 'gif|jpg|png|jpeg',
                'file_name' => $new_name,
            ];
            $this->load->library('upload', $config);
            if (!$this->upload->do_upload('image')) {
                $error = array('error' => $this->upload->display_errors());
                $this->session->set_flashdata('message', 'Không thể tải ảnh lên !!');
                $this->load->view('dashboard/header');
                $result['loai'] = $this->ProductModel->getCategory();
                $this->load->view('product/create', $result);
            } else {
                $product_filename = $this->upload->data('file_name');
                $data = [
                    'ten_sp' => $this->input->post('name'),
                    'gia' => $this->input->post('gia'),
                    'id_loai' => $this->input->post('id_loai'),
                    'mota' => $this->input->post('mota'),
                    'anh' => $product_filename

                ];
                $result = $this->ProductModel->createProduct($data);

                if ($result) {
                    $this->session->set_flashdata('message', 'Update successful');
                    redirect(base_url('product'));
                } else {
                    $this->session->set_flashdata('error', 'Update error');
                    redirect(base_url('product'));
                }
            }
        } else {
            $this->session->set_flashdata('message', 'Không được bỏ trống thông tin!');
            redirect(base_url('product/create'));
        }
    }

    public function update($id)
    {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('name', 'name', 'required', ['required' => 'error']);
        $this->form_validation->set_rules('gia', 'gia', 'required', ['required' => 'error']);
        $this->form_validation->set_rules('mota', 'mota', 'required', ['required' => 'error']);
        $this->form_validation->set_rules('id_loai', 'id_loai', 'required', ['required' => 'error']);

        if ($this->form_validation->run()) {
            if (!empty($this->input->post('image'))) {


                $ori_filename = $_FILES['image']['name'];
                $new_name = time() . "" . str_replace(' ', '-', $ori_filename);
                $config = [
                    'upload_path' => './public/img/img',
                    'allowed_types' => 'gif|jpg|png|jpeg',
                    'file_name' => $new_name,
                ];
                $this->load->library('upload', $config);
                if (!$this->upload->do_upload('image')) {
                    $error = array('error' => $this->upload->display_errors());
                    $this->session->set_flashdata('message', 'Không thể tải ảnh lên !!');
                    $this->load->view('dashboard/header');
                    $result['loai'] = $this->ProductModel->getCategory();
                    $this->load->view('product/create', $result);
                } else {
                    $product_filename = $this->upload->data('file_name');
                    $data = [
                        'ten_sp' => $this->input->post('name'),
                        'gia' => $this->input->post('gia'),
                        'id_loai' => $this->input->post('id_loai'),
                        'mota' => $this->input->post('mota'),
                        'anh' => $product_filename

                    ];
                    $result =  $this->ProductModel->updateProduct($id, $data);

                    if ($result) {
                        $this->session->set_flashdata('message', 'Update successful');
                        redirect(base_url('product'));
                    } else {
                        $this->session->set_flashdata('error', 'Update error');
                        redirect(base_url('product'));
                    }
                }
            }
             else {


                $data = [
                    'ten_sp' => $this->input->post('name'),
                    'gia' => $this->input->post('gia'),
                    'id_loai' => $this->input->post('id_loai'),
                    'mota' => $this->input->post('mota'),
                ];
                $result = $this->ProductModel->updateProduct($id, $data);

                if ($result) {
                    $this->session->set_flashdata('message', 'Update successful');
                    redirect(base_url('product'));
                } else {
                    $this->session->set_flashdata('error', 'Update error');
                    redirect(base_url('product/edit/' . $id));
                }
            }
        } else {
            $this->index();
        }
    }
    public function ban($id)
    {


        $result = $this->ProductModel->banProduct($id);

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
    public function unban($id)
    {


        $result = $this->ProductModel->unbanProduct($id);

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
