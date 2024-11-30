<?php

namespace App\Controllers;
use App\Controllers\BaseController;

class DashboardController extends BaseController {
   public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger){
        parent::initController($request, $response, $logger);
        if($this->session->get('logged_in') !== true){
            //$this->session->set_flashdata('msg', 'Sorry, you must have login first');
            $response->redirect(base_url());
        } 
    }
	public function index(){
	    echo view('Include/header');
	    echo view('dashboard');
	    echo view('Include/footer');
	     echo view('Include/sidebar');
	}
}
