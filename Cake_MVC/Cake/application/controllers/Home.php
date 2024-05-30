<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

	
	public function index()
	{
		
		// var_dump($data);
		$this->load->view('template/header');
		// $this->load->view('home/slider');
		$this->load->model('HomeModel');
		$data['getnewsp'] = $this->HomeModel->getcc(1,8);
		$data['getSpBanchay'] = $this->HomeModel->getTopRated();
		$data['getSpHangdau'] = $this->HomeModel->getSelling();
		$this->load->view('home/index',$data);
		$this->load->view('template/footer');
	}
}
