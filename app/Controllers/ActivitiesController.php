<?php
namespace App\Controllers;
require './vendor/autoload.php';

use App\Controllers\BaseController;
use App\Libraries\PayrollAdmin; 
//use PhpOffice\PhpSpreadsheet\Spreadsheet;
//use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

use App\Libraries\phpExcelReader\excel_reader2;
use APP\Libraries\SpreadsheetReader;

class ActivitiesController extends BaseController {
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
    public function tranDays() {
        $data=array();
        $data['client'] = $this->payrollAdmin->showClient1($this->comp_id,$this->user_id);
        echo view('Include/header');
	    echo view('Activities/tran-days',$data);
	    echo view('Include/footer');
	    echo view('Include/sidebar');
    }
     public function displayTranDaysData() {
        $data['id'] = $id = $this->request->getPost('id');
        $data['lmt'] = $lmt =$this->request->getPost('lmt');
        $data['result'] = $result = $this->payrollAdmin->displayemployeeClientlmt($id,$lmt);
       $data['result2'] = $this->payrollAdmin->displayClient($id);
        $data['datewisedetailsInput']="";
        $data['datewisedetailsInputClass']="";
        if($result2['daywise_details']=='Y'){
            $data['datewisedetailsInput']="readonly";
            $data['datewisedetailsInputClass']="daysdetailsAvailable";
        }
        $data['count'] = $count = count($result);
        $headrow= $this->payrollAdmin->displayCompany($this->comp_id);
        $data['head'] = $headrow[0]['td_string'];
        echo  $count.'$$$'.view('Activities/display-tran-days',$data,['saveData' => true]);
     }
     
     public function saveTranDaysData(){
         $client=$this->request->getPost('client');
         $tr_id=$this->request->getPost('tr_id');
         $emp=$this->request->getPost('emp_id');
        $smonth=$this->request->getPost('cm');
        $smonth = date("Y-m-t",strtotime($smonth)); 
         $fp=$this->request->getPost('fp');
        $hp=$this->request->getPost('hp');
        $lw=$this->request->getPost('lw');
        $wo=$this->request->getPost('wo');
        $pr=$this->request->getPost('pr');
        $ab=$this->request->getPost('ab');
        $pl=$this->request->getPost('pl');
        $sl=$this->request->getPost('sl');
        $cl=$this->request->getPost('cl');
        $ol=$this->request->getPost('ol');
        $ph=$this->request->getPost('ph');
        $add=$this->request->getPost('add');
        $oh=$this->request->getPost('oh');
        $ns=$this->request->getPost('ns');
        $extra_inc1=$this->request->getPost('extra_inc1');
        $extra_ded1=$this->request->getPost('extra_ded1');
        $extra_ded2=$this->request->getPost('extra_ded2');
        $extra_inc2=$this->request->getPost('extra_inc2');
        $leave_encash =$this->request->getPost('leave_encash');
        $reward =$this->request->getPost('reward');
        $wagediff=$this->request->getPost('wagediff');
        $Allow_arrears=$this->request->getPost('Allow_arrears');
        $Ot_arrears=$this->request->getPost('Ot_arrears');
        
        $leftdate=$this->request->getPost('leftdate');
        $income_tax=$this->request->getPost('incometax');
        $society=$this->request->getPost('society');
        $canteen=$this->request->getPost('canteen');
        $remarks=$this->request->getPost('remarks');
        $invalid=$this->request->getPost('invalid');
         try {
             $result=$this->payrollAdmin->insertTranday($client,$tr_id,$emp,$smonth,$fp,$hp,$lw,$wo,$pr,$ab,$pl,$sl,$cl,$ol,$ph,
                         $add,$oh,$ns,$extra_inc1,$extra_inc2,$leave_encash,$reward,$extra_ded1,$extra_ded2,$leftdate,$invalid,$comp_id,
                         $user_id,$wagediff,$Allow_arrears,$Ot_arrears,$income_tax,$society,$canteen,$remarks);
            
            $status = true;
            $message = 'Transactions Updated successfully!';
         }catch(\Exception $e) {
            $status=false;
            $message  ="Failed to update transactions";
          }
         return $this->response->setJSON( [
            'status' => $status,
            'message' => $message,
        ]);
    }
    public function datewiseDetails(){
        $data=array();
        $data['client'] = $this->payrollAdmin->showClient1($this->comp_id,$this->user_id);
        echo view('Include/header');
	    echo view('Activities/datewise-details',$data);
	    echo view('Include/footer');
	    echo view('Include/sidebar');
    }
    
    public function downloadExcelFormats($flag){
         $clientid=$_SESSION['client_id'];
         $result = $this->payrollAdmin->displayemployeeClientbyID($clientid);
        $result2= $this->payrollAdmin->displayClient($clientid);
        $heading=array('Day1', 'Day2', 'Day3', 'Day4', 'Day5', 'Day6', 'Day7', 'Day8', 'Day9', 'Day10', 'Day11', 'Day12', 'Day13', 'Day14', 'Day15', 'Day16', 'Day17', 'Day18', 'Day19', 'Day20', 'Day21', 'Day22', 'Day23', 'Day24', 'Day25', 'Day26', 'Day27', 'Day28', 'Day29', 'Day30', 'Day31', 'Ot1', 'Ot2', 'Ot3', 'Ot4', 'Ot5', 'Ot6', 'Ot7', 'Ot8', 'Ot9', 'Ot10', 'Ot11', 'Ot12', 'Ot13', 'Ot14', 'Ot15', 'Ot16', 'Ot17', 'Ot18', 'Ot19', 'Ot20', 'Ot21', 'Ot22', 'Ot23', 'Ot24', 'Ot25', 'Ot26', 'Ot27', 'Ot28', 'Ot29', 'Ot30', 'Ot31');
        $detailsData=[];
        $WoDays=$result2['weekly_off'];
        $WoDaysarray=explode(",",$WoDays);
        $wodaysstr='WO';
        $num_days = date("d", strtotime($result2['current_month']));
        $for_month = date("m",strtotime($result2['current_month']));
        $for_year = date("Y",strtotime($result2['current_month']));
        //echo '<pre>';
        if(!empty($result)){ 
            $count=0;
            foreach($result as $res1){
                $count++;
                $detailsData[] = array(
        	        'Sr No' 			=> $res1['emp_id'],
        	        'Employee'          => $res1['first_name'].' '.$res1['middle_name'].' '.$res1['last_name'],
        	        'Sal Month'         => date("M Y", strtotime($result2['current_month'])),
        	    );
            }
        }
        
        $fileName = "Datewise-Employee-Details(". $result2['client_name'] ."_"  . date("M Y", strtotime($result2['current_month'])) .  ").xls";
     header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$fileName\"");
        header("Pragma: no-cache");
        header("Expires: 0");
        $show_coloumn = false;
        if(!empty($detailsData)) {
          foreach($detailsData as $record) {
        	if(!$show_coloumn) {
        	  echo implode("\t", array_keys($record))."\t".implode("\t", array_values($heading)) . "\n";
        	  $show_coloumn = true;
        	}
        	if($flag==1){
        	    echo implode("\t", array_values($record)) . "\n";
        	}else if($flag==2){
        	    echo implode("\t", array_values($record))."\t";
        	    for($i=1;$i<=31;$i++){
                    $dayname=strtolower(date('l',strtotime(date("$for_year-$for_month-$i"))));
                    if (in_array($dayname, $WoDaysarray)) {
                          echo '"' . $wodaysstr . '"' . "\t";
                    }else{
                        echo '"PP"' . "\t";
                    }
               }
               echo "\n";
        	}else if($flag==3){
        	    echo implode("\t", array_values($record));
        	    for($i=0;$i<count($result);$i++){
            	    $empDataRes = $this->payrollAdmin->exportTDDEmpData(array_values($record)[$i],$result2['current_month']);
                    $current_month='';
                    if(!empty($empDataRes) && count($empDataRes)>0){
                        echo "\t";
                	    for($i=1;$i<=31;$i++){
                           echo '"' . $empDataRes['day'.$i] . '"' . "\t";
                       }
                       for($i=1;$i<=31;$i++){
                           echo $empDataRes['ot'.$i] . '"' . "\t";
                       }
                       //echo "\n";
                    }
        	    }
        	   echo "\n";
             }
          }
        }
        exit;
    }
    public function setClientSession(){
       $_SESSION['client_id'] = $this->request->getPost('client_id');
       echo $_SESSION['client_id'];
    }
    public function importTransactions(){
         $data=array();
        $data['client'] = $this->payrollAdmin->showClient1($this->comp_id,$this->user_id);
        echo view('Include/header');
	    echo view('Activities/import-transactions',$data);
	    echo view('Include/footer');
	    echo view('Include/sidebar');
    }

   
}