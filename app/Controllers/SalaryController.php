<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SalaryModel;
use App\Libraries\PayrollAdmin; 

class SalaryController extends BaseController {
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
    public function Salary(){
        $data=[];
        $query = $this->db->query("select * from mast_client order by mast_client_id asc");
        $data['client'] =  $query->getResultArray();
         echo view('Include/header');
	    echo view('Salary/Salary',$data);
	    echo view('Include/footer');
	     echo view('Include/sidebar');
    }
   
     public function displaySalaryTabs() {
   
        echo view('Salary/display-salary-tabs');
    }
    public function displayemp() {
        $type = $this->request->getPost('type'); // 'all' or 'random'
        $name = strtoupper($this->request->getPost('name', FILTER_SANITIZE_STRING));
        $id = $this->input->post('id');
    $month = $this->input->post('month');
    $clientid = $this->input->post('clientid');
    $clientGroup = $this->input->post('clientGroup');
    $fromDate = $this->input->post('fromDate');
echo "Type: " . $type . "<br>";
echo "Name: " . $name . "<br>";
echo "Company ID: " . $comp_id . "<br>";
echo "Client ID: " . $client_id . "<br>";
        $data = [];

        if ($type === 'all') {
            $data['employees'] = $this->payrollAdmin->SearchEmployee($comp_id, '', $client_id);
        } elseif ($type === 'random' && $name !== '') {
            $data['employees'] = $this->payrollAdmin->SearchEmployee($comp_id, $name, $client_id);
        } else {
            $data['error'] = "Please enter a valid name.";
        }

        return view('Salary/display-employee-list', $data); // A new partial view for employee results
    }


}
?>