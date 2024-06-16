<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Checkout extends CI_Controller
{
    public function __construct()
    {

        parent::__construct();
        $this->load->model('CheckoutModel');

        if (!$this->session->userdata('user')) {
            redirect(base_url('/login'));
        }
    }

    public function index()
    {
        $id=$this->session->userdata('user')['id'];
        $result['Info'] = $this->CheckoutModel->Getinfo($id);
        $this->load->view('template/header');
        $this->load->view('checkout/index', $result);
        $this->load->view('template/footer');
    }
    public function succsess()
    {

        $this->load->view('template/header');
        $this->load->view('checkout/succsess');
        $this->load->view('template/footer');
    }

    public function order()
    {
        $idUser = $this->session->userdata('user')['id'];
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        $data = array(
            'diachi' => $this->input->post('diachi'),
            'id_kh' => $idUser,
            'SDT' => $this->input->post('sdt'),
            'tinhtrang' => 'Chờ duyệt',
            'Tongtien' => $this->input->post('tongcong'),
            'hoten' => $this->input->post('hoten'),
            'Ngaydathang' => date('Y-m-d H:i:s')
        );
        $insertedId = $this->CheckoutModel->addOrder($data);
        if ($insertedId) {
            $productInfo = json_decode($this->input->post('info_item'), true);
            if (count($productInfo) >= 1) {
                $success = true;
                foreach ($productInfo as $item) {
                    $data = array(
                        'id_hd' => $insertedId,
                        'id_sp' => $item['id'],
                        'soluong' => $item['count']
                    );
                    $result = $this->CheckoutModel->addDetailOrder($data);
                    if (!$result) {
                        $success = false;
                        break;
                    }
                }
                if ($success) {
                    $this->load->model('CartModel');
                    $result = $this->CartModel->removeAllCart($idUser);
                    if ($result) {
                        $response = array(
                            'status' => 'success',
                            'message' => 'successfully'
                        );
                        echo json_encode($response);
                        redirect('checkout/success', 'refresh');
                    }else{
                        $response = array(
                            'status' => 'error',
                            'message' => 'k xoá dc'
                        );
                        echo json_encode($response);
                    }
                } else {
                    $response = array(
                        'status' => 'error',
                        'message' => 'error'
                    );
                    echo json_encode($response);
                }
            }
        }
    }
}
