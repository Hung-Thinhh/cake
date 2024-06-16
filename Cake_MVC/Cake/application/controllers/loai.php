<?php
defined('BASEPATH') or exit('No direct script access allowed');

class loai extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('LoaiModel');
        if (!$this->session->userdata('user')) {
            redirect(base_url('/login'));
        }
    }

    public function index()
    {

        $this->load->view('dashboard/header');
        $result['loai'] = $this->LoaiModel->getloai();
        $this->load->view('loai/index', $result);
    }
    public function edit($id)
    {
        $this->load->view('dashboard/header');
        $result['loai'] = $this->LoaiModel->getloaiById($id);
        $this->load->view('loai/edit', $result);
    }
    public function update($id)
    {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('name', 'name', 'required', ['required' => 'error']);

        if ($this->form_validation->run()) {
            $chuoi = $this->input->post('name');
            $chuoi = str_replace(array(' ', 'á', 'à', 'ả', 'ã', 'ạ', 'â', 'ấ', 'ầ', 'ẩ', 'ẫ', 'ậ', 'ă', 'ắ', 'ằ', 'ẳ', 'ẵ', 'ặ', 'đ', 'é', 'è', 'ẻ', 'ẽ', 'ẹ', 'ê', 'ế', 'ề', 'ể', 'ễ', 'ệ', 'í', 'ì', 'ỉ', 'ĩ', 'ị', 'ó', 'ò', 'ỏ', 'õ', 'ọ', 'ô', 'ố', 'ồ', 'ổ', 'ỗ', 'ộ', 'ơ', 'ớ', 'ờ', 'ở', 'ỡ', 'ợ', 'ú', 'ù', 'ủ', 'ũ', 'ụ', 'ư', 'ứ', 'ừ', 'ử', 'ữ', 'ự', 'ý', 'ỳ', 'ỷ', 'ỹ', 'ỵ'), array('', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'd', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'i', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'y', 'y', 'y', 'y', 'y'), strtolower($chuoi));

            $data = [
                'ten_loai' => $this->input->post('name'),
                "mota" => $chuoi
            ];
            $result = $this->LoaiModel->updateLoai($id, $data);

            if ($result) {
                $this->session->set_flashdata('message', 'Update successful');
                redirect(base_url('loai'));
            } else {
                $this->session->set_flashdata('error', 'Update error');
                redirect(base_url('loai/edit/' . $id));
            }
        } else {
            $this->index();
        }
    }
    // public function edit($id)
    // {
    //     $this->load->view('dashboard/header');
    //     $result['product'] = $this->ProductModel->getProductById($id);
    //     $this->load->view('product/edit', $result);
    //     $this->load->view('template/footer');
    // }
    public function viewcreate()
    {
        $this->load->view('dashboard/header');

        $this->load->view('loai/create');
    }
    public function create()
    {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('name', 'name', 'required', ['required' => 'error']);

        if ($this->form_validation->run()) {
            $chuoi = $this->input->post('name');
            $chuoi = str_replace(array(' ', 'á', 'à', 'ả', 'ã', 'ạ', 'â', 'ấ', 'ầ', 'ẩ', 'ẫ', 'ậ', 'ă', 'ắ', 'ằ', 'ẳ', 'ẵ', 'ặ', 'đ', 'é', 'è', 'ẻ', 'ẽ', 'ẹ', 'ê', 'ế', 'ề', 'ể', 'ễ', 'ệ', 'í', 'ì', 'ỉ', 'ĩ', 'ị', 'ó', 'ò', 'ỏ', 'õ', 'ọ', 'ô', 'ố', 'ồ', 'ổ', 'ỗ', 'ộ', 'ơ', 'ớ', 'ờ', 'ở', 'ỡ', 'ợ', 'ú', 'ù', 'ủ', 'ũ', 'ụ', 'ư', 'ứ', 'ừ', 'ử', 'ữ', 'ự', 'ý', 'ỳ', 'ỷ', 'ỹ', 'ỵ'), array('', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'd', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'i', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'y', 'y', 'y', 'y', 'y'), strtolower($chuoi));

            $data = [
                'ten_loai' => $this->input->post('name'),
                "mota" => $chuoi
            ];
            $result = $this->LoaiModel->createLoai($data);

            if ($result) {
                $this->session->set_flashdata('message', 'Update successful');
                redirect(base_url('/loai'));
            } else {
                $this->session->set_flashdata('error', 'Update error');
                redirect(base_url('/loai'));
            }
        } else {
            $this->index();
        }
    }
}
