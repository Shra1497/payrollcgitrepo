<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EmpOperModel;
use App\Libraries\PayrollAdmin; 
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class EmpOperController extends BaseController {
    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger){
        parent::initController($request, $response, $logger);
        if($this->session->get('logged_in') !== true){
            //$this->session->set_flashdata('msg', 'Sorry, you must have login first');
            $response->redirect(base_url());
        } 
        $this->user_id = $_SESSION['log_id'];
        $this->comp_id = $_SESSION['comp_id'];
    }
    public $payrollAdmin;
    public $db;
    public function __construct() {
        $this->db = \Config\Database::connect();
        $this->payrollAdmin  = new PayrollAdmin(); 
    }
    public function editAllEmployees(){
        $data=[];
        $query = $this->db->query("select * from mast_client order by mast_client_id asc");
        $data['client'] =  $query->getResultArray();
         echo view('Include/header');
	    echo view('EmpOper/editAllEmp/edit-all-employees',$data);
	    echo view('Include/footer');
	     echo view('Include/sidebar');
    }
    public function displayAllTabs(){
        $id = $this->request->getPost('id');
        $data['columns'] = $this->payrollAdmin->selectempstrdet($id);
        $data['resultIncome'] = $this->payrollAdmin->showIncomehead($this->comp_id);
        $data['resultdest'] = $this->payrollAdmin->showDeductionhead($this->comp_id);
        $data['advancetype'] = $this->payrollAdmin->getAdvanceType($this->comp_id);
        echo view('EmpOper/editAllEmp/display-all-tab',$data,['saveData' => true]);
    }
    public function displayAllEmp(){
        $data['clientid'] = $clientid = $this->request->getPost('cid');
        $data['fielda'] = $fielda = $this->request->getPost('fielda');
        $data['fieldb']= $fieldb = $this->request->getPost('fieldb');
        $data['fieldc'] = $fieldc = $this->request->getPost('fieldc');
        $data['fieldd'] = $fieldd = $this->request->getPost('fieldd'); 
        $data['limitfrom'] = $limitfrom = $this->request->getPost('limitfrom'); 
        $data['limitto'] = $limitto = $this->request->getPost('limitto');
        $data['res'] = $this->payrollAdmin->getEmpDataFromTo($clientid,$fielda,$fieldb,$fieldc,$fieldd,$limitfrom,$limitto);
        echo view('EmpOper/editAllEmp/display-emp-data',$data,['saveData' => true]);
    }
    public function updateAllEmp(){
        $emp_id = $this->request->getPost('emp_id');
        $fielda = $this->request->getPost('fielda');
        $fieldb = $this->request->getPost('fieldb');
        $fieldc = $this->request->getPost('fieldc');
        $fieldd = $this->request->getPost('fieldd'); 
        $texta = $this->request->getPost('texta');
        $textb = $this->request->getPost('textb');
        $textc = $this->request->getPost('textc');
        $textd = $this->request->getPost('textd'); 
         try {
            $rows=$this->payrollAdmin->updateAllemp($emp_id,$fielda,$fieldb,$fieldc,$fieldd,$texta,$textb,$textc,$textd,$this->comp_id,$this->user_id);
            $status = true;
            $message = 'Records Updated successfully';
         }catch(\Exception $e) {
            $status=false;
            $message  ="Something went wrong..Please try again";
          }
         return $this->response->setJSON( [
            'status' => $status,
            'message' => $message,
            'sql' => $rows
        ]);
    }
    public function displayIncomeData(){
         $comp_id=1;
        $user_id=5;
        $incomeid = $this->request->getPost('incomeid');
        $clientid = $this->request->getPost('clientid');
        $data['res'] = $this->payrollAdmin->incomeEmpData($incomeid,$clientid);
        $data['caltype'] = $this->payrollAdmin->incomeCalculationType();
        echo view('EmpOper/editAllEmp/display-emp-income-data',$data,['saveData' => true]);
    }
    public function updateEmpIncome(){
        $emp_ic_id=$this->request->getPost('emp_ic_id');
        $texta=$this->request->getPost('textaincome');
        $textc=$this->request->getPost('textcincome');
        $caltype=$this->request->getPost('caltype');
        try{
            $rows=$this->payrollAdmin->updateEmpIncome($emp_ic_id,$texta,$caltype,$textc,$this->comp_id,$this->user_id);
            $status = true;
            $message = 'Records Updated successfully';
         }catch(\Exception $e) {
            $status=false;
            $message  ="Something went wrong..Please try again";
          }
         return $this->response->setJSON( [
            'status' => $status,
            'message' => $message,
        ]);
    }
    
    public function displayDeductData(){
        $destid = $this->request->getPost('destid');
        $clientid = $this->request->getPost('clientid');
        $data['res'] = $this->payrollAdmin->deductEmpData($destid,$clientid);
        $data['caltype'] = $this->payrollAdmin->deductCalculationType();
        echo view('EmpOper/editAllEmp/display-emp-deduct-data',$data,['saveData' => true]);
    }
    public function updateEmpDeduct(){
        $emp_de_id=$this->request->getPost('emp_de_id');
        $textdeducta=$this->request->getPost('textdeducta');
        $textdeductc=$this->request->getPost('textdeductc');
        $caltype=$this->request->getPost('caltype');
        try{
            $rows=$this->payrollAdmin->updateEmpDeduct($emp_de_id,$textdeducta,$caltype,$textdeductc,$this->comp_id,$this->user_id);
            $status = true;
            $message = 'Records Updated successfully';
         }catch(\Exception $e) {
            $status=false;
            $message  ="Something went wrong..Please try again";
          }
         return $this->response->setJSON( [
            'status' => $status,
            'message' => $message,
        ]);
    }
    public function displayAdvanceData(){
        $advid = $this->request->getPost('advid');
        $clientid = $this->request->getPost('clientid');
        $advdate = $this->request->getPost('advdate');
       $data['advanceDetails'] =  $this->payrollAdmin->getAdvanceDetails($clientid,$advdate,$advid);
        echo view('EmpOper/editAllEmp/display-emp-advance-data',$data,['saveData' => true]);
    }
    public function updateEmpAdvance(){
        $emp_ic_id=$this->request->getPost('emp_ic_id');
        $texta=$this->request->getPost('textaincome');
        $textc=$this->request->getPost('textcincome');
        $caltype=$this->request->getPost('caltype');
        try{
            $rows=$this->payrollAdmin->updateEmpAdvance($emp_ic_id,$texta,$caltype,$textc,$this->comp_id,$this->user_id);
            $status = true;
            $message = 'Records Updated successfully';
         }catch(\Exception $e) {
            $status=false;
            $message  ="Something went wrong..Please try again";
          }
         return $this->response->setJSON( [
            'status' => $status,
            'message' => $message,
        ]);
    }
     public function displayOtherData(){
        $otherid = $this->request->getPost('otherid');
        $clientid = $this->request->getPost('clientid');
        $getiddata = explode('#',$otherid);
        $data['prid'] = $prid = $getiddata[0];
        $data['table'] = $table = $getiddata[1];
        $data['tableprid'] = $tableprid = $getiddata[2];
        $data['namefld'] = $namefld = $getiddata[3];
        if($table =="mast_bank"){
        	$data['expfld'] = $expfld = explode('|',$namefld);	
        	$data['selname'] = $selname = $table.".".$expfld[0].",".$table.".".$expfld[1];
        }else{
        	 $data['selname'] = $selname = $table.".".$namefld;
        }
       $data['res1'] =  $this->payrollAdmin->gettabdataOther($table,$this->comp_id,$this->user_id);
       $data['res'] =  $this->payrollAdmin->displayOtherFieldsData($selname,$table,$prid,$tableprid,$clientid,$this->comp_id,$this->user_id);
        echo view('EmpOper/editAllEmp/display-emp-other-data',$data,['saveData' => true]);
    }
    public function updateEmpAdvanveData(){
        
    }
    public function updateEmpOtherFields(){
        $otherid = $this->request->getPost('otherid');
        $fildt = explode('#',$otherid);
        $empid = $_POST['empid'];
        $fldv = $_POST[$fildt[1]];
         try{
            if($fildt[1]!='mast_bank'){
                $i=0;
                foreach($empid as $emp){
                    $this->payrollAdmin->updateEmpOtherData($fildt[0],$fldv[$i],$emp,$this->comp_id,$this->user_id);
                    $i++;  
                }
            }else{
                $i=0;
                $bank_no = $this->request->getPost('bank_no');
                foreach($empid as $emp){
                    $this->payrollAdmin->updateBankEmpOtherData($fildt[0],$fldv[$i],$bank_no[$i],$emp,$this->comp_id,$this->user_id);
                    $i++;  
                } 
            } 
            $status = true;
            $message = 'Records Updated successfully';
        }catch(\Exception $e) {
            $status=false;
            $message  ="Something went wrong..Please try again";
          }
         return $this->response->setJSON( [
            'status' => $status,
            'message' => $message,
        ]);
    }
    public function uploadEmployeeExcel(){
        $data=[];
        $query = $this->db->query("select * from mast_client order by mast_client_id asc");
        $data['client'] =  $query->getResultArray();
         echo view('Include/header');
	    echo view('EmpOper/Emp/import-emp',$data);
	    echo view('Include/footer');
	     echo view('Include/sidebar');
    }
   
    public function saveExcelData(){
        $res1 = $this->payrollAdmin->getEmpHeads($this->comp_id); 
        $headid = array();
        foreach ($res1 as $row1) {
            $headid[] = $row1['mast_deduct_heads_id'];
        }
        $pfid = $headid[0];
        $esiid = $headid[1];
        $proftaxid = $headid[2];
        $lwfid = $headid[3];
        $clientid = $this->request->getPost('clientid');
	    if (!empty($_FILES['emp_file']['name'])) {
			 $ext = strtolower(end(explode('.',$_FILES['emp_file']['name'])));
			 $tmpName = $_FILES['emp_file']['tmp_name'];
             $errorMsg='';
             $status = true;
             $excelData=array();
             $insertCnt=0;
			 if($ext === 'csv'){
        		if(($handle = fopen($tmpName, 'r')) !== FALSE) {
        		    $row = 0;
                    while(($emapDataOrg = fgetcsv($handle, 1000, ',')) !== FALSE){
                       if ($row == 0) {
                           $row++;
                            continue; // Skip the first row (header)
                        }
                        
                        $firstName  =  trim(addslashes($emapDataOrg[0])); // First name
                        $middleName = trim(addslashes($emapDataOrg[1])); // Middle name
                        $lastName   =   trim(addslashes($emapDataOrg[2])); // Last name
                        $gender     = trim(addslashes($emapDataOrg[3])); // Gender
                        $department = addslashes($emapDataOrg[12]); // Department
                        $categoryName = addslashes($emapDataOrg[13]); // Category
                        $qualif = addslashes($emapDataOrg[14]); // Qualification
                        $mobile_no  =   trim(addslashes($emapDataOrg[15]));
                        $pay_mode   =   trim(addslashes($emapDataOrg[16]));
                        $bank = addslashes($emapDataOrg[17]); // Bank
                        $designation = addslashes($emapDataOrg[25]); // Designation
                        $errorMsgTemp='';
                        if($firstName==""){
                          $errorMsgTemp.="<li>Employee Firstname should be required.</li>"; 
                        }
                        if($middleName==""){
                          $errorMsgTemp.="<li>Employee Middlename should be required.</li>"; 
                        }
                        if($lastName==""){
                          $errorMsgTemp.="<li>Employee Lastname should be required.</li>"; 
                        }
                        if($gender){
                                if($gender!='M' && $gender!='F' && $gender!='f' && $gender!='m'){         ;
                                  $errorMsgTemp.="<li>Employee Gender should be Male/Female -> <b>$gender</b></li>"; 
                                }
                          }
                        if($mobile_no){
                            if(strlen($mobile_no)!=10){
                             $errorMsgTemp.="<li>Employee Mobile Number Should be 10 digit -> <b>$mobile_no</b></li>"; 
                            }
                        }
                         if($pay_mode!=""){
                             if($pay_mode!='Cheque' && $pay_mode!='Transfer' && $pay_mode!='NEFT'){
                               $errorMsgTemp.="<li>Employee Pay Mode Should be (Cheque/Transfer/NEFT) -> <b>$pay_mode</b> </li>"; 
                             }
                         }
       
                        if($dept){
                             $dept_id = $this->payrollAdmin->getDeptId($department, $comp_id);
                             if(empty($dept_id)){
                                $errorMsgTemp.="<li>Incorrect Employee Department / Not Exist -> <b>$dept</b></li>";
                             }
                        }
                        if($category_name){
                             $category_id = $this->payrollAdmin->getCategorytId($categoryName, $comp_id);
                             if(empty($category_id)){
                                $errorMsgTemp.="<li>Incorrect Employee Category / Not Exist -><b>$category_name</b></li>";
                             }
                        }
                        if($qualif){
                            $qualif_id = $this->payrollAdmin->getQualifId($qualif, $comp_id);
                             if(empty($qualif_id)){
                                $errorMsgTemp.="<li>Incorrect Employee Qualification / Not Exist -> <b>$qualif</b></li>";
                             }
                        }
                        if($bank){
                             $bank_id = $this->payrollAdmin->getBankId($bankName, $comp_id);
                             if(empty($bank_id)){
                                $errorMsgTemp.="<li>Incorrect Employee Bank Name / Not Exist -> <b>$bank</b></li>";
                             }
                        }
                   
                         if($desg){
                                 $desg_id = $this->payrollAdmin->getDesgIdNew($designation, $comp_id);
                             if(empty($desg_id)){
                                $errorMsgTemp.="<li>Incorrect Employee Bank Name / Not Exist -> <b>$bank</b></li>";
                             }
                        }
                        if($errorMsgTemp){
                            $errorMsg.="<ul>".$row."</ul>";
                            $errorMsg.=$errorMsgTemp;
                        }
                        
                        $row++;
                    }
        		}
        		$row=0;
        		if($errorMsg==''){
                    $insertCnt =0;
                    $handle = fopen($tmpName, 'r');
        		    while(($data = fgetcsv($handle, 1000, ',')) !== FALSE){
        			    if($row==0){
        				    $row++;
        				    continue;
        				 }
        				 $col_count = count($data);
        				 $firstName	      = preg_replace('/\s+/', ' ', trim($data[0]));
        				 $middleName	  = preg_replace('/\s+/', ' ', trim($data[1]));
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
        				$desg_id = $this->payrollAdmin->getDesgIdNew($designation, $this->comp_id);
        				
                        $dept_id = $this->payrollAdmin->getDeptId($department, $this->comp_id);
                        $category_id = $this->payrollAdmin->getCategorytId($categoryName, $this->comp_id);
                        $qualif_id = $this->payrollAdmin->getQualifId($qualification, $this->comp_id);
                        $bank_id = $this->payrollAdmin->getBankId($bankName, $this->comp_id);
                        // Set default password
                        $password = 'chinmay123';
                        $user_name = $this->payrollAdmin->generateUsername($firstName);
                        $empid = $this->payrollAdmin->insertCSVWiseEmployee($this->comp_id,$this->user_id,$user_name,$password, $firstName,$middleName, 
                                   $lastName,$gender, $bdate,$joindate,$due_date,$leftdate,$pfdate,$pfno,$esistatus,$esino, $dept_id,   
                                   $category_id, $qualif_id, $mobile_no, $pay_mode,$bank_id,$bankacno,$comp_ticket_no,$panno, $adharno, 
                                   $uan,$married_status,$emp_add1,$desg_id,$clientid );
                        if($empid){
                            $recCnt++; 
                            $respf = $this->payrollAdmin->insertCSVWiseDeduct($this->comp_id, $empid, $this->user_id, $pfid, $esiid, $proftaxid, $lwfid);
                        }
                        $row++;
                        $insertCnt++;
        			}
        			$status = true;
        	        $errorMsg = $insertCnt.' records has been imported successfully';
			        
                 } 
                 if($errorMsg!=''){
                     $status = false;
                     $errorMsg = $errorMsg;
                 }

            }else{
                $status = false;
                $errorMsg = 'Please upload csv file';
            }
	    }
	    return $this->response->setJSON( [
            'status' => $status,
            'message' => $errorMsg,
        ]);
    }
    
    
    
     
    public function uploadIncomeExcel(){
        $data=[];
        $query = $this->db->query("select * from mast_client order by mast_client_id asc");
        $data['client'] =  $query->getResultArray();
        $data['caltype'] = $this->payrollAdmin->incomeCalculationType();
        $data['resultIncome'] = $this->payrollAdmin->showIncomehead($this->comp_id);
         echo view('Include/header');
	    echo view('EmpOper/Emp/import-emp-income',$data);
	    echo view('Include/footer');
	     echo view('Include/sidebar');
    }
    public function getExcelTemplate($clientId){
        $filename = "employee_IncomeDeduct_Template.xls";			
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        $setRec=$this->payrollAdmin->getEmpDetails_import($this->comp_id,$this->user_id,$clientId);
        $setCounter = count($setRec);
        $columnCounter= count($setRec[0]);
        $setMainHeader="";
        $setData="";
        for ($i = 0; $i < $columnCounter/2; $i++) {
                $setMainHeader .= $setRec[0][$i]."\t";
        }
        $setMainHeader ="Emp_id\tfirst_name\tmiddle_name\tlast_name\tStd_amt\tRemark\t";
        foreach($setRec as $rec){
            $rowLine = '';
            $j=0;
            foreach($rec as $value)       {
                if(!isset($value) || $value == "")  {
                    $value = "\t";
                }   else  {
        //It escape all the special charactor, quotes from the data.
                    $value = strip_tags(str_replace('"', '""', $value));
                    if($j>3) {
                        $value = '" "' . "\t";
                    } else{
                        $value = '"' . $value . '"' . "\t";
                    }
             $j++;
                }
                $rowLine .= $value;
            }
            $setData .= trim($rowLine)."\n";
        }
        $setData = str_replace("\r", "", $setData);
        if ($setData == "") {
           // $setData = "\nno matching records found\n";
        }
       echo ucwords($setMainHeader)."\n".$setData."\n";
    }
    
    
    public function saveExcelIncomeData(){
        $status = true;
        $message='';
        $clientid = $this->request->getPost('clientid'); 
        $incomeid = $this->request->getPost('incomeid');
        $caltype = $this->request->getPost('caltype');
        if (!empty($_FILES['emp_income_file']['name'])) {
			 $ext = strtolower(end(explode('.',$_FILES['emp_income_file']['name'])));
			 $tmpName = $_FILES['emp_income_file']['tmp_name'];
             $errorMsg='';
             $excelData=array();
             $insertCnt=0;
		     if($ext === 'csv'){
        		if(($handle = fopen($tmpName, 'r')) !== FALSE) {
        		    $row = 0;
        		    while(($data = fgetcsv($handle, 1000, ',')) !== FALSE){
            			if($row==0){
            			   $row++;
            			    continue;
            			 }
            			$col_count = count($data);
            		    $emp_id	      = preg_replace('/\s+/', ' ', trim($data[0]));
            			$countch=$this->payrollAdmin->countEmpIncome($emp_id,$incomeid);
    			        $std_amt=preg_replace('/\s+/', ' ', trim($data[4]));
    			        $remark=preg_replace('/\s+/', ' ', trim($data[5]));
    			        $result=$this->payrollAdmin->importEmpIncome($std_amt,$caltype,$remark,$emp_id,$incomeid,$this->comp_id,$this->user_id,$countch);
    			        $insertCnt++;
			        }
			      $status = true;
			            $message = $insertCnt.' records has been imported successfully';
			       
			    }
		    }else{
		        $status = false;
		        $message = 'Please upload csv file';
		    }
        }
         return $this->response->setJSON( [
            'status' => $status,
            'message' => $message,
        ]);
    }
    public function saveExcelDeductData(){
        $clientid = $this->request->getPost('clientid'); 
        $deductid = $this->request->getPost('deductid');
        $caltype = $this->request->getPost('caltype');
        if (!empty($_FILES['emp_deduct_file']['name'])) {
			 $ext = strtolower(end(explode('.',$_FILES['emp_deduct_file']['name'])));
			 $tmpName = $_FILES['emp_deduct_file']['tmp_name'];
             $errorMsg='';
             $excelData=array();
             $insertCnt=0;
		     if($ext === 'csv'){
        		if(($handle = fopen($tmpName, 'r')) !== FALSE) {
        		    $row = 0;
        		    while(($data = fgetcsv($handle, 1000, ',')) !== FALSE){
            			if($row==0){
            			   $row++;
            			continue;
            			 }
            			$col_count = count($data);
            		    $emp_id	      = preg_replace('/\s+/', ' ', trim($data[0]));
            			$countch=$this->payrollAdmin->countEmpDeduct($emp_id,$deductid);
    			        $std_amt=preg_replace('/\s+/', ' ', trim($data[4]));
    			        $remark=preg_replace('/\s+/', ' ', trim($data[5]));
    			        $result=$this->payrollAdmin->importEmpDeduct($std_amt,$caltype,$remark,$emp_id,$deductid,$this->comp_id,$this->user_id,$countch);
    			        $insertCnt++;
			        }
			    }
			   
			        $status=true;
			        $message = $insertCnt.' records has been imported successfully';
			    
		    }else{
		         $status = false;
		        $message = 'Please upload csv file';
		    }
        }
         return $this->response->setJSON( [
            'status' => $status,
            'message' => $message,
        ]);
    }
      public function uploadDeductExcel(){
        $data=[];
        $query = $this->db->query("select * from mast_client order by mast_client_id asc");
        $data['client'] =  $query->getResultArray();
        $data['caltype'] = $this->payrollAdmin->deductCalculationType();
        $data['resultDeduct'] = $this->payrollAdmin->showDeductionhead($this->comp_id);
         echo view('Include/header');
	    echo view('EmpOper/Emp/import-emp-deduct',$data);
	    echo view('Include/footer');
	     echo view('Include/sidebar');
    }
}