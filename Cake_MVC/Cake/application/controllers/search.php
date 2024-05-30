<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Search extends CI_Controller
{
    public function __construct()
    {

        parent::__construct();
        $this->load->model('ProductModel');
    }

    public function index()
    {
        //custom config link

        $config = array();
        $config["base_url"] = base_url() . '/search';
        $config['reuse_query_string'] = TRUE;
        $config['total_rows'] = ceil($this->ProductModel->countAllProduct()); //đếm tất cả sản phẩm //8 //hàm ceil làm tròn phân trang 
        $config["per_page"] = 9; //từng trang 3 sản phẩn
        $config["uri_segment"] = 2; //lấy số trang hiện tại
        $config['use_page_numbers'] = TRUE; //trang có số
        $config['full_tag_open'] = '<ul class="pagination pagination-circle">';
        $config['full_tag_close'] = '</ul>';
        $config['first_link'] = 'First';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_link'] = 'Last';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';

        $config['num_tag_open'] = ' <li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';

        $config['cur_tag_open'] = '<li class="page-item act" ';
        $config['cur_tag_close'] = '</li>';
        //end custom config link
        $this->pagination->initialize($config); //tự động tạo trang
        $this->page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1; //current page active 
        $this->data["links"] = $this->pagination->create_links(); //tự động tạo links phân trang dựa vào trang hiện tại
        if ($this->input->get('keyword')) {

            if ($this->input->get('gia')) {
              $this->data['searchsp'] = $this->ProductModel->searchProductByCatePaginationGia($this->input->get('gia'),$this->input->get('keyword'),  $config["per_page"], (intval($this->page) - 1) * $config["per_page"]);
            } else {
                echo 'URL không có parameter gia';
                $this->data['searchsp'] = $this->ProductModel->getSearchSP($this->input->get('keyword'),$config["per_page"], (intval($this->page) - 1) * $config["per_page"]);

            }
        }else {
            echo 'URL không có parameter';
            $this->data['searchsp'] = $this->ProductModel->getSearchSP($this->input->get('keyword'), $config["per_page"], (intval($this->page) - 1) * $config["per_page"]);
        }
        //pagination
        $this->data['getCate'] = ($this->ProductModel->getCategory());

        $this->load->view('template/header');
        $this->load->view('search/index', $this->data);
        $this->load->view('template/footer');
    }
    
}
