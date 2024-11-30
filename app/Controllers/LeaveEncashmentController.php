<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LeaveEncashment;
use App\Libraries\PayrollAdmin; 

class LeaveEncashmentController extends BaseController {
    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger){
        parent::initController($request, $response, $logger);
        if($this->session->get('logged_in') !== true){
            //$this->session->set_flashdata('msg', 'Sorry, you must have login first');
            $response->redirect(base_url());
        } 
        
    }
    public $payrollAdmin;
    public $db;
    public function __construct() {
        $this->db = \Config\Database::connect();
        $this->payrollAdmin  = new PayrollAdmin(); 
    }
    public function LeaveEncashment(){
        $data=[];
        $query = $this->db->query("select * from mast_client order by mast_client_id asc");
        $data['client'] =  $query->getResultArray();
         echo view('Include/header');
	    echo view('LeaveEncashment/LeaveEncashment',$data);
	    echo view('Include/footer');
	     echo view('Include/sidebar');
    }
   public function LeaveEncashmentDetails(){
        $data=[];
        $query = $this->db->query("select * from mast_client order by mast_client_id asc");
        $data['client'] =  $query->getResultArray();
         echo view('Include/header');
	    echo view('LeaveEncashment/LeaveEncashmentDetails',$data);
	    echo view('Include/footer');
	     echo view('Include/sidebar');
    }
    
}
?>