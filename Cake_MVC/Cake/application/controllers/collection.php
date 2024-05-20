<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Collection extends CI_Controller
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
        $config["base_url"] = base_url() . '/collection';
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

        $config['cur_tag_open'] = '<li class="page-item active" ';
        $config['cur_tag_close'] = '</li>';
        //end custom config link
        $this->pagination->initialize($config); //tự động tạo trang
        $this->page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1; //current page active 
        $this->data["links"] = $this->pagination->create_links(); //tự động tạo links phân trang dựa vào trang hiện tại
        $this->data['getallsp'] = $this->ProductModel->getAllProductPagination($config["per_page"], (intval($this->page)-1)*$config["per_page"]);
        //pagination
        $this->load->view('template/header');
        $this->load->view('collection/index', $this->data);
        $this->load->view('template/footer');
    }

    public function sort()
    {
        //custom config link
        $config = array();
        $config["base_url"] = base_url() . '/collection';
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

        $config['cur_tag_open'] = '<li class="page-item active" ';
        $config['cur_tag_close'] = '</li>';
        //end custom config link
        $this->pagination->initialize($config); //tự động tạo trang
        $this->page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1; //current page active 
        $this->data["links"] = $this->pagination->create_links(); //tự động tạo links phân trang dựa vào trang hiện tại
        $sort = $this->input->get('sort');
        switch ($sort) {
            case '1':
                $this->data['getallsp'] = $this->ProductModel->getAllProductSortLowPagination($config["per_page"], (intval($this->page)!==0?intval($this->page)-1:intval($this->page))*$config["per_page"]);
                break;
            case '2':
                $this->data['getallsp'] = $this->ProductModel->getAllProductSortLowPagination($config["per_page"], $this->page);
                break;
            default:
                // Xử lý mặc định nếu không khớp với bất kỳ trường hợp nào
        }
        $data['layout'] = 3;
        $data['data'] = $this->data['getallsp'];
        ob_start();
        $this->load->view('component/listProduct', $data);
        $view_content = ob_get_clean(); // Lấy nội dung view từ output buffer và gán vào biến

        $response = array(
            'status' => 'success',
            'data' => $view_content,
            'links' => $this->data["links"],
            'pro' => $this->data['getallsp'],
        );
        echo json_encode($response);
        //pagination

    }
}
