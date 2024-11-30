<?php 
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\IncomeImportModel;
use App\Libraries\PayrollAdmin; 

class IncomeImportController extends BaseController {
    
      public $payrollAdmin;
    public $db;
    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger){
        parent::initController($request, $response, $logger);
        if($this->session->get('logged_in') !== true){
            //$this->session->set_flashdata('msg', 'Sorry, you must have login first');
            $response->redirect(base_url());
        } 
        
    }
    public function __construct() {
        $this->db = \Config\Database::connect();
        $this->payrollAdmin  = new PayrollAdmin(); 
    }
    public function index() {
        echo view('Include/header');
	    echo view('IncomeImport/IncomeImport');
	    echo view('Include/footer');
	    echo view('Include/sidebar');
    }
    
    
     public function uploadIncomeExcel(){
        $data=[];
        $query = $this->db->query("select * from mast_client order by mast_client_id asc");
        $data['client'] =  $query->getResultArray();
         echo view('Include/header');
	    echo view('IncomeImport');
	    echo view('Include/footer');
	     echo view('Include/sidebar');
    }
    
    
    
    public function saveExcelData(){
        $comp_id=1;
        $user_id=5;
        $clientid = $this->request->getPost('clientid');
	    if (!empty($_FILES['emp_file']['name'])) {
			 $ext = strtolower(end(explode('.',$_FILES['emp_file']['name'])));
			 $tmpName = $_FILES['emp_file']['tmp_name'];
             $errorMsg='';
             $excelData=array();
             $insertCnt=0;
			 if($ext === 'csv'){
        		if(($handle = fopen($tmpName, 'r')) !== FALSE) {
        		    $row = 0;
        		    while(($data = fgetcsv($handle, 1000, ',')) !== FALSE){
        			    /*if($row==0){
        				    $row++;
        				    continue;
        				 }*/
        				 $col_count = count($data);
        				 $firstName	      = preg_replace('/\s+/', ' ', trim($data[0]));
        				 echo $firstName;
        				 $middleName	      = preg_replace('/\s+/', ' ', trim($data[1]));
        				 $lastName	      = preg_replace('/\s+/', ' ', trim($data[2]));
        				 $gender	      = preg_replace('/\s+/', ' ', trim($data[3]));
        				 $birthDate	      = preg_replace('/\s+/', ' ', trim($data[4]));
        				 $joinDate	      = preg_replace('/\s+/', ' ', trim($data[5]));
        				 $dueDate	      = preg_replace('/\s+/', ' ', trim($data[6]));
        				 $leftDate	      = preg_replace('/\s+/', ' ', trim($data[7]));
        				 $pfDate	      = preg_replace('/\s+/', ' ', trim($data[8]));
        				 $pfNo	      = preg_replace('/\s+/', ' ', trim($data[9]));
        				 $esiStatus	      = preg_replace('/\s+/', ' ', trim($data[10]));
        				 $esiNo	      = preg_replace('/\s+/', ' ', trim($data[11]));
        				 $department	      = preg_replace('/\s+/', ' ', trim($data[12]));
        				 $categoryName	      = preg_replace('/\s+/', ' ', trim($data[13]));
        				 $qualification	      = preg_replace('/\s+/', ' ', trim($data[14]));
        				 $phoneNo	      = preg_replace('/\s+/', ' ', trim($data[15]));
        				 $payMode	      = preg_replace('/\s+/', ' ', trim($data[16]));
        				 $bankName	      = preg_replace('/\s+/', ' ', trim($data[17]));
        				 $bankAccNo	      = preg_replace('/\s+/', ' ', trim($data[18]));
        				 $comTicketNo	      = preg_replace('/\s+/', ' ', trim($data[19]));
        				 $panNo	      = preg_replace('/\s+/', ' ', trim($data[20]));
        				 $adharNo	      = preg_replace('/\s+/', ' ', trim($data[21]));
        				 $uan	      = preg_replace('/\s+/', ' ', trim($data[22]));
        				 $marriedStatus	      = preg_replace('/\s+/', ' ', trim($data[23]));
        				 $empAddress	      = preg_replace('/\s+/', ' ', trim($data[24]));
        				 $designation	      = preg_replace('/\s+/', ' ', trim($data[25]));
        				$desg_id = $this->payrollAdmin->getDesgIdNew($designation, $comp_id);
        				
                        $dept_id = $this->payrollAdmin->getDeptId($department, $comp_id);
                        $category_id = $this->payrollAdmin->getCategorytId($categoryName, $comp_id);
                        $qualif_id = $this->payrollAdmin->getQualifId($qualification, $comp_id);
                        $bank_id = $this->payrollAdmin->getBankId($bankName, $comp_id);
                        // Set default password
                        $password = 'chinmay123';
                        $user_name = $this->payrollAdmin->generateUsername($firstName);
                       //echo $category_id.'####'.$user_name;
                        $empid = $this->payrollAdmin->insertCSVWiseEmployee($comp_id,$user_id,$user_name,$password, $firstName,$middleName, 
                                   $lastName,$gender, $bdate,$joindate,$due_date,$leftdate,$pfdate,$pfno,$esistatus,$esino, $dept_id,   
                                   $category_id, $qualif_id, $mobile_no, $pay_mode,$bank_id,$bankacno,$comp_ticket_no,$panno, $adharno, 
                                   $uan,$married_status,$emp_add1,$desg_id,$clientid );
                    if($empid){
                        $recCnt++; 
                        $respf = $this->payrollAdmin->insertCSVWiseDeduct($comp_id, $empid, $user_id, $pfid, $esiid, $proftaxid, $lwfid);
                    }
                    $row++;
        			}
                       
                 }  

            }
	    }
    }
}
?>
