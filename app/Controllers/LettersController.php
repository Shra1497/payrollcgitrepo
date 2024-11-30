<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LettersModel;
use App\Libraries\PayrollAdmin; 

class LettersController extends BaseController {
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
    public function Letters(){
        $data=[];
        $query = $this->db->query("select * from mast_client order by mast_client_id asc");
        $data['client'] =  $query->getResultArray();
         echo view('Include/header');
	    echo view('Letters/ListLettrs',$data);
	    echo view('Include/footer');
	     echo view('Include/sidebar');
    }
    
    // to display employee in search box
public function displayAppointEmployee() {
    $name = strtoupper($this->request->getPost('name'));
    if ($name != '') {
        $clientid = $this->request->getPost('clientid');
        $res = $this->payrollAdmin->SearchEmployee3(1, $name, $clientid);
        $count = sizeof($res);

        if ($count != 0) {
            foreach ($res as $rows) {
                $rest = $this->payrollAdmin->displayClient($rows['client_id']);
                $cname = $rest['client_name'] != '' ? $rest['client_name'] : '-';

                // Pass emp_id and employee full name to the onclick event
                echo "<div class='searchli' onclick=\"showTabdata('{$rows['emp_id']}', '{$rows['first_name']} {$rows['middle_name']} {$rows['last_name']}')\" style='padding: 10px; cursor: pointer;'>";
                echo "{$rows['first_name']} {$rows['middle_name']} {$rows['last_name']} [{$rows['emp_id']}] ($cname)";
                echo "</div>";
            }
        } else {
            echo "<span class='spanclass'>Please Enter the Valid Name</span>";
        }
    } else {
        echo "<span class='spanclass'>Please Enter the Name</span>";
    }
}

    // display Employee
  public function ReportLettersAppoinmentPage() {
    error_reporting(0); // Consider enabling error reporting during development for debugging

   $data['clientid']= $clientid = $this->request->getPost('clientid');
    $data['employeeType']=$employeeType = $this->request->getPost('employeeType');
   $data['emp']= $emp = $this->request->getPost('emp'); // This should be the employee ID
   $data['typeapp']= $typeapp = $this->request->getPost('typeapp');
    
    $comp_id = 1; // Adjust as necessary
    $user_id = 5; // Adjust as necessary
    
    $data['compdetails'] = $this->payrollAdmin->showCompdetailsById($comp_id);
    $data['res'] = $this->payrollAdmin->showEmployeereport($comp_id, $user_id);
    $data['resclt'] =$resclt= $this->payrollAdmin->displayClient($clientid);
    
    $data['cmonth']=$cmonth = $data['cmonth'] = $resclt['current_month'];

    if ($employeeType == 1) {
        $data['res1'] = $this->payrollAdmin->showEployeedetailsQ($emp);
    } else {
        $data['res1'] = $this->payrollAdmin->getEmployeeDetailsByClientIdAppont($clientid, $cmonth);
      
    }
    $data['stringmoney']=$stringmoney=$this->payrollAdmin->convertNumberTowords($money);
    $data['res2']=$res2 = $this->payrollAdmin->getEmployeeIncome($emp);	
    echo view('Letters/ReportLettersAppoinmentPage', $data);
    
    
}
  
//   ######Display Employe Resignation ########
  public function displayResignationEmployee(){
 $name = strtoupper($this->request->getPost('name'));
 

if($name!=''){
$arr=explode(" ",$name);

	
 $clientid = $this->request->getPost('clientid');
 $comp_id = 1; // Adjust as necessary
    $user_id = 5; // Adjust as necessary
$res = $this->payrollAdmin->SearchEmployee3($comp_id,$name,$clientid);

$name = strtoupper($this->request->getPost('name'));
$count = sizeof($res);
if($count!=0) {
    foreach($res as $rows)
    {
        $rest=$this->payrollAdmin->displayClient($rows['client_id']);
        if($rest['client_name']!='') {
            $cname = $rest['client_name'];
        }
        else {
            $cname = '-';
        }
        
         echo "<div class='searchlii' onclick=\"showTabdata1('{$rows['emp_id']}', '{$rows['first_name']} {$rows['middle_name']} {$rows['last_name']}')\" style='padding: 10px; cursor: pointer;'>";
                echo "{$rows['first_name']} {$rows['middle_name']} {$rows['last_name']} [{$rows['emp_id']}] ($cname)";
                echo "</div>";
    
    }
}
else{
    echo "<span class='spanclass'>Please Enter the Valid Name</span>";
}
}
else{
    echo "<span class='spanclass'>Please Enter the Name</span>";
}


    }
    

public function ReportResignationPage(){
    $data['clientid'] = $clientid = $this->request->getPost('clientid');
    $comp_id = 1; // Adjust as necessary
    $user_id = 5; // Adjust as necessary

    // Assuming $resclt['current_month'] has been defined elsewhere
    $resclt = $this->payrollAdmin->displayClient($clientid);
    $data['cmonth'] = $cmonth = $resclt['current_month'];

    // Get the employee ID from POST request
    if (isset($emp)) {
        $data['empid'] = $emp = $this->request->getPost('emp');
    } else {
        $emp = 1; // Default value if 'emp' is not set
    }

    $data['resclt'] = $resclt;
    $data['comapnydtl'] = $this->payrollAdmin->showCompdetailsById($comp_id);

    // Debugging info (remove in production)
    // echo "client id=".$clientid." emp id=".$emp." cmonth=".$cmonth;
    if($emp==1){
	$data['res1'] = $this->payrollAdmin->showEployeedetailsQ($emp);
	}else{
	//$res1 = $payrollAdmin->getEmployeeDetailsByClientIdAppont($clientid);	
	}

    // Render the view
    echo view('Letters/ResignationPage', $data);
}

    
    
}
?>