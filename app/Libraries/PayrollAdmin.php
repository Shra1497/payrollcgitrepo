<?php 
namespace App\Libraries;


class PayrollAdmin{
    public $db;
    public function __construct() {
        $this->db  = \Config\Database::connect();
    }
    public function selectempstrdet(){
        $query = $this->db->query("SHOW COLUMNS FROM employee");
        return $query->getResultArray();
    }
    function showEployeedetails($id){
       $query =$this->db->query("select * from employee WHERE emp_id='".$id."'");
       return $query->getResultArray();
    }
     function showEployeeincome($id){
         $query = $this->db->query("select * from `emp_income` WHERE emp_id='".$id."'");
       return $query->getResultArray();
    }
    function showEployeededuct($id){
         $query = $this->db->query("select * from `emp_deduct` WHERE emp_id='".$id."'");
       return $query->getResultArray();
    }
    function showEployeeAdv($id){
       $query = $this->db->query("select * from `emp_leave` WHERE emp_id='".$id."'");
      return $query->getResultArray();
    }
    function showEmployeeAdvance($id){
       $query = $this->db->query("select * from `emp_advnacen` WHERE emp_id='".$id."'");
      return $query->getResultArray();
    }

	function showDesignation($comp_id){
      $query = $this->db->query("select * from mast_desg where comp_id ='".$comp_id."' ORDER BY `mast_desg_id` DESC");
      return $query->getResultArray();
    }
    function showDepartment($comp_id){
        $query = $this->db->query("select * from mast_dept where comp_id ='".$comp_id."' ORDER BY `mast_dept_name` DESC");
        return $query->getResultArray();
    }
    function showQualification($comp_id){
        $query = $this->db->query("select * from mast_qualif where comp_id ='".$comp_id."' ORDER BY `mast_qualif_name` ASC");
        return $query->getResultArray();
    }
    function showBank($comp_id){
       $query = $this->db->query("select * from mast_bank where comp_id ='".$comp_id."' ORDER BY `bank_name` ASC");
	   return $query->getResultArray();
    }
    function showLocation($comp_id){
       $query = $this->db->query("select * from mast_location where comp_id ='".$comp_id."' ORDER BY `mast_location_id` DESC");
        return $query->getResultArray();
    }
    function showPayscalecode($comp_id){
      $query = $this->db->query("select * from mast_paycode where comp_id ='".$comp_id."' ORDER BY `mast_paycode_id` DESC");
       return $query->getResultArray();
    }
    function showIncomehead($comp_id){
      $query =$this->db->query("select * from mast_income_heads where comp_id ='".$comp_id."' ORDER BY mast_income_heads_id ASC ");
       return $query->getResultArray();
    }
    function showDeductionhead($comp_id){
       $query = $this->db->query("select * from mast_deduct_heads where comp_id ='".$comp_id."' ORDER BY `mast_deduct_heads_id` ASC");
       return $query->getResultArray();
    }
    function showLeavetype($comp_id){
      $query = $this->db->query("select * from mast_leave_type where comp_id ='".$comp_id."' ORDER BY `mast_leave_type_id` DESC");
      return $query->getResultArray();
   }
   function showAdvancetype($comp_id){
     $query = $this->db->query("select * from mast_advance_type where comp_id ='".$comp_id."' ORDER BY `mast_advance_type_id` DESC");
      return $query->getResultArray();
   }
   function showClient1($comp_id,$user_id){
       $query = $this->db->query("select * from mast_client where comp_id ='".$comp_id."' AND  valid_users like '%".$user_id."%'   ORDER BY `mast_client_id` DESC");
        return $query->getResultArray();
   	}
   	public function getAdvanceType($comp_id){
        $query = $this->db->query("SELECT * FROM mast_advance_type where comp_id=".$comp_id);
        return $query->getResultArray();
    } 
    public function getEmpDataFromTo($clientid,$fielda,$fieldb,$fieldc,$fieldd,$limitfrom,$limitto){
        $query = $this->db->query("SELECT $fielda,$fieldb,$fieldc,$fieldd,emp_id,first_name as fn,middle_name as mn,last_name as ln FROM `employee` where client_id='".$clientid."' AND job_status!='L' order by emp_id limit $limitto offset $limitfrom"); 
        return $query->getResultArray();
    }
    public function updateAllemp($empid,$fielda,$fieldb,$fieldc,$fieldd,$texta,$textb,$textc,$textd,$comp_id,$user_id){
        $i = 0;
        foreach($empid as $id1) {
            $sql = "UPDATE employee SET `comp_id`='".$comp_id."',`user_id`='".$user_id."',db_update=NOW()";
            if($texta[$i]!=''){
                $sql .= ",$fielda='$texta[$i]'";
            }
            if($textb[$i]!=''){
                $sql .= ",$fieldb='$textb[$i]'";
            }
            if($textc[$i]!=''){
                $sql .= ",$fieldc='$textc[$i]'";
            }
            if($textd[$i]!=''){
                $sql .= ",$fieldd='$textd[$i]'";
            }
            $sql .= " WHERE emp_id='" . $empid[$i] . "'";
            $query = $this->db->query($sql);
            $i++;
        }
        return $i;
    }
    public function incomeCalculationType(){		
 		$query = $this->db->query("select * from caltype_income"); 
		return $query->getResultArray();
	}
	public function incomeEmpData($incomeid,$clientid){
	    //echo "SELECT emp.emp_id,emp_in.`std_amt`,emp_in.`calc_type`,emp_in.`remark`,emp_in.emp_income_id,emp.first_name as fn,emp.middle_name as mn,emp.last_name as ln FROM `employee` emp,emp_income emp_in where emp_in.head_id='".$incomeid."' AND emp_in.emp_id=emp.emp_id AND emp.client_id='".$clientid."' AND emp.job_status!='L' order by emp.emp_id";
       $query = $this->db->query("SELECT emp.emp_id,emp_in.`std_amt`,emp_in.`calc_type`,emp_in.`remark`,emp_in.emp_income_id,emp.first_name as fn,emp.middle_name as mn,emp.last_name as ln FROM `employee` emp,emp_income emp_in where emp_in.head_id='".$incomeid."' AND emp_in.emp_id=emp.emp_id AND emp.client_id='".$clientid."' AND emp.job_status!='L' order by emp.emp_id");
        return $query->getResultArray();
    }  
    public function deductCalculationType(){		
		$query = $this->db->query("select * from caltype_deduct"); 
	    return $query->getResultArray();
	}
	public function deductEmpData($destid,$clientid){
        $query = $this->db->query("SELECT DISTINCTROW emp_de.`std_amt`,emp_de.`calc_type`,emp_de.`remark`,emp_de.emp_deduct_id,emp.first_name as fn,emp.middle_name as mn,emp.last_name as ln,emp.emp_id FROM `employee` emp,emp_deduct emp_de where emp_de.head_id='".$destid."' AND emp_de.emp_id=emp.emp_id AND emp.client_id='".$clientid."' AND emp.job_status!='L' order by emp.emp_id");
        return $query->getResultArray();
    }
    public function getAdvanceDetails($cid,$advdate,$advid){
        $sql = "SELECT emp.first_name,emp.middle_name,emp.last_name,emp.emp_id,adv_amount,adv_installment,closed_on,emp_advnacen_id,received_amt from emp_advnacen emp_adv right join employee emp on emp.emp_id= emp_adv.emp_id  where emp_adv.advance_type_id=".$advid." and emp.client_id=".$cid." AND emp.job_status!='L'";
        if($avddate!=''){
            $sql .= " and emp_adv.date='".$date."'";
        }
        $sql .= " order by emp.emp_id";
        //echo $sql;
		$query = $this->db->query($sql);
		return $query->getResultArray();
	}
	public function updateEmpIncome($emp_ic_id,$texta,$caltype,$textc,$comp_id,$user_id){
        $i = 0;
        foreach ($emp_ic_id as $id1) {
             $sql = "UPDATE `emp_income` SET `comp_id`='".$comp_id."',`user_id`='".$user_id."',std_amt='$texta[$i]',calc_type='$caltype[$i]',remark='$textc[$i]',db_update=NOW()  WHERE emp_income_id='" . $emp_ic_id[$i] . "' ";
             $query = $this->db->query($sql);
            $i++;
        }
        return $i;

    }
    public function updateEmpDeduct($emp_de_id,$texta,$caltype,$textc,$comp_id,$user_id){
      $i = 0;
        foreach ($emp_de_id as $id1) {
            $sql = "UPDATE `emp_deduct` SET `comp_id`='".$comp_id."',`user_id`='".$user_id."',std_amt='$texta[$i]',calc_type='$caltype[$i]',remark='$textc[$i]',db_update=NOW()  WHERE emp_deduct_id='" . $emp_de_id[$i] . "' ";
            $query = $this->db->query($sql);
            $i++;
        }
        return $i;
    }
    public function gettabdataOther($table,$comp_id,$user_id){
	     $sqldataall = "select * from ".$table." where    comp_id='".$comp_id."' AND user_id='".$user_id."' ";
		$res1 = $this->db->query($sqldataall);
		return $res1->getResultArray();
	}
    public function displayOtherFieldsData($selname,$table,$prid,$tableprid,$client_id,$comp_id,$user_id){ 
	     $sql = "SELECT e.emp_id,e.first_name as fn,e.middle_name as mn,e.last_name as ln,".$selname.",".$prid." ,bankacno FROM employee e right join $table on e.".$prid."=".$table.".".$tableprid."
         where e.client_id='".$client_id."' AND e.job_status!='L'  and  e.comp_id='".$comp_id."' AND e.user_id='".$user_id."'  order by e.emp_id"; 
         $res1 = $this->db->query($sql);
		return $res1->getResultArray();
	}
    public function updateEmpOtherData($fld,$fldid,$emp_id,$comp_id,$user_id){
	      $sqldataall = "update employee set $fld='".$fldid."' where emp_id='".$emp_id."'  and  comp_id='".$comp_id."' AND user_id='".$user_id."' ";
		$res1 = $this->db->query($sqldataall);
	}
	
	public function updateBankEmpOtherData($fld,$fldid,$bank_no,$emp_id,$comp_id,$user_id){
	     $sqldataall = "update employee set $fld='".$fldid."', bankacno='".$bank_no."' where emp_id='".$emp_id."'  and  comp_id='".$comp_id."' AND user_id='".$user_id."' ";
		$res1 = $this->db->query($sqldataall);
	}
	public function getDeptId($dept,$comp_id){
        $sql = "select mast_dept_id from mast_dept WHERE mast_dept_name Like '".$dept."' and comp_id = '".$comp_id."'  ";
    	$res1 = $this->db->query($sql);
    	$res1->getRowArray()['mast_dept_id'];
    }
    public function getQualifId($qualif,$comp_id){
        $sql = "select mast_qualif_id from mast_qualif WHERE mast_qualif_name Like '".$qualif."' and comp_id = '".$comp_id."' ";
       	$res1 = $this->db->query($sql);
    	$res1->getRowArray()['mast_qualif_id'];
        
    }
    public function getDesgIdNew($desg_name,$comp_id){
        $sql = "select mast_desg_id from mast_desg WHERE mast_desg_name Like '".$desg_name."' and comp_id = '".$comp_id."'";
        	$res1 = $this->db->query($sql);
    	$res1->getRowArray()['mast_desg_id'];
        
    }
    public function getBankId($bank,$comp_id){
        $sql = "select mast_bank_id from mast_bank WHERE bank_name Like '".$bank."' and comp_id = '".$comp_id."'";
       	$res1 = $this->db->query($sql);
    	$res1->getRowArray()['mast_bank_id'];
        
    }
    function getCategorytId($mast_category_name,$comp_id){
       $sql = "select mast_category_id from mast_category WHERE mast_category_name Like '%".$mast_category_name."%' and comp_id = '".$comp_id."'  ";
       $res1 = $this->db->query($sql);
    	$res1->getRowArray()['mast_category_id'];
        
    }
    public function insertCSVWiseEmployee(
        $comp_id, $user_id, $user_name, $password, 
        $first_name, $middle_name, $last_name, 
        $gender, $bdate, $joindate, $due_date, $leftdate, 
        $pfdate, $pfno, $esistatus, $esino,
        $dept_id, $category_id, $qualif_id, 
        $mobile_no, $pay_mode, $bank_id, $bankacno, 
        $comp_ticket_no, $panno, $adharno, $uan, 
        $married_status, $emp_add1, $desg_id, $clientid
    ) {
        // SQL query
       $sql = "INSERT INTO `employee` (
           `comp_id`, `user_id`, `user_name`, `password`, `first_name`, `middle_name`, `last_name`,
           `gender`, `bdate`, `joindate`, `due_date`, `leftdate`, `pfdate`, `pfno`, `esistatus`, `esino`,
           `dept_id`, `category_id`, `qualif_id`, `mobile_no`, `pay_mode`, `bank_id`, `bankacno`, `comp_ticket_no`, `panno`,
           `adharno`, `uan`, `married_status`, `emp_add1`, `desg_id`, `client_id`,`role`
       ) VALUES (
           '$comp_id', '$user_id', '$user_name', '$password', '$first_name', '$middle_name', '$last_name',
           '$gender', '$bdate', '$joindate', '$due_date', '$leftdate', '$pfdate', '$pfno', '$esistatus', '$esino',
           '$dept_id', '$category_id', '$qualif_id', '$mobile_no', '$pay_mode', '$bank_id', '$bankacno', '$comp_ticket_no', '$panno',
           '$adharno', '$uan', '$married_status', '$emp_add1', '$desg_id', '$clientid','5'
       )";
        try {
            $res1 = $this->db->query($sql);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function insertCSVWiseDeduct($comp_id,$empid,$user_id,$pfid,$esiid,$proftaxid,$lwfid){
        $sql = "insert into emp_deduct(comp_id,emp_id,user_id,head_id,calc_type,std_amt) values('".$comp_id."','".$empid."','".$user_id."','".$pfid."',7,0) ";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute();
		
		$sql2 = "insert into emp_deduct(comp_id,emp_id,user_id,head_id,calc_type,std_amt) values('".$comp_id."','".$empid."','".$user_id."','".$esiid."',7,0) ";
        $stmt2 = $this->connection->prepare($sql2);
        $stmt2->execute();
		
		$sql3 = "insert into emp_deduct(comp_id,emp_id,user_id,head_id,calc_type,std_amt) values('".$comp_id."','".$empid."','".$user_id."','".$proftaxid."',7,0) ";
        $stmt3 = $this->connection->prepare($sql3);
        $stmt3->execute();
		
		$sql4 = "insert into emp_deduct(comp_id,emp_id,user_id,head_id,calc_type,std_amt) values('".$comp_id."','".$empid."','".$user_id."','".$lwfid."',7,0) ";
        $stmt4 = $this->db->query($sql4);
	}
	public function generateUsername($first_Name) {
        $first_Name = trim($first_Name);
        $numbers = '0123456789';
        $randomNumbers = '';
        for ($i = 0; $i < 4; $i++) {
            $randomNumbers .= $numbers[rand(0, strlen($numbers) - 1)];
        }
        $username = $first_Name . $randomNumbers;
        return $username;
    }
    
    
    
    public function getEmpDetails_import($comp_id,$user_id,$clint_id){
       // $setSql= "SELECT emp_id as 'Employee ID',`first_name` as 'First Name',`middle_name` as 'Middle Name',`last_name` as 'Last Name','0','0' FROM `employee` WHERE  `comp_id`='".$comp_id."' AND`user_id`='".$user_id."' AND employee.client_id='".$clint_id."' and employee.job_status != 'L' order by emp_id";
        $setSql= " SELECT distinct emp_id as 'Employee ID',`last_name` as 'Last Name',`first_name` as 'First Name',`middle_name` as 'Middle Name' FROM `employee` WHERE  `comp_id`='".$comp_id."' AND`user_id`='".$user_id."' AND employee.client_id='".$clint_id."' and employee.job_status != 'L' order by emp_id";
        $res1 = $this->db->query($setSql);
        return $res1->getResultArray();
	}
    
    public function SearchEmployee3($comp_id,$name,$clientid)
    {
       $sql = "select DISTINCT * from employee WHERE comp_id='".$comp_id."' AND (first_name like '%$name%' OR  middle_name like '%$name%' OR last_name like '%$name%') AND client_id ='".$clientid."'";
       $stmt = $this->db->query($sql);
       return $stmt->getResultArray();
	}
    public function displayClient($cid)
    {
       $sql = "select * from mast_client WHERE mast_client_id='".$cid."'";
       $stmt = $this->db->query($sql);
       return $stmt->getRowArray();
        
	}
	public function countEmpIncome($empid,$incomeid){
        $setSql= "SELECT * FROM `emp_income` WHERE `emp_id`='".$empid."' AND `head_id`='".$incomeid."' ";
        $stmt = $this->db->query($setSql);
       return $stmt->getRowArray();
	
	}
    public function importEmpIncome($std_amt,$ct,$remark,$emp_id,$incomeid,$comp_id,$user_id,$countch){
        if($countch>0) {
            $sql = "update emp_income set std_amt = '$std_amt',`calc_type`='$ct',remark='$remark' where `emp_id`='$emp_id' AND `head_id`='$incomeid'";
        }else{								
            $sql = "INSERT INTO `emp_income`(`comp_id`, `user_id`,`emp_id`,`head_id`, `calc_type`, `std_amt`, `remark`, `db_addate`, `db_update`) VALUES ('$comp_id','$user_id','$emp_id','$incomeid','$ct','$std_amt','$remark',Now(),Now())";
        }
      $stmt = $this->db->query($sql);
	}
	function countEmpDeduct($empid,$deductid){
      $setSql= "SELECT * FROM `emp_deduct` WHERE `emp_id`='".$empid."' AND `head_id`='".$deductid."'";
       $stmt = $this->db->query($setSql);
       return $stmt->getRowArray();
	
	}
    function importEmpDeduct($std_amt,$ct,$remark,$emp_id,$deductid,$comp_id,$user_id,$countch){
        if($countch>0) {
            $sql = "update emp_deduct set std_amt = '$std_amt',`calc_type`='$ct',remark='$remark' where `emp_id`='$emp_id' AND `head_id`='$deductid'";
        }else{								
            $sql = "INSERT INTO `emp_deduct`(`comp_id`, `user_id`,`emp_id`,`head_id`, `calc_type`, `std_amt`, `remark`, `db_addate`, `db_update`) VALUES ('$comp_id','$user_id','$emp_id','$deductid','$ct','$std_amt','$remark',Now(),Now())";
        }
       $stmt = $this->db->query($sql);
	
	}
    function showCompdetailsById($comp_id){
        $sql = "SELECT * FROM mast_company WHERE comp_id ='".$comp_id."'";
        $stmt = $this->db->query($sql);
        return $stmt->getRowArray();
    }
    
    public function showEmployeereport($comp_id,$user_id){
       
        $sql = "select * from employee where comp_id ='".$comp_id."' AND user_id='".$user_id."' ORDER BY Client_id,last_name,first_name,middle_name,Joindate ASC";
        // echo $sql;
        $stmt = $this->db->query($sql);
        return $stmt->getResultArray();
    }
    public function showEployeedetailsQ($id){
      
       $sql = "select emp.*,md.mast_desg_name from employee emp inner join mast_desg md on emp.desg_id = md.mast_desg_id WHERE emp.emp_id='".$id."'";
    //   echo $sql;
        $stmt = $this->db->query($sql);
        return  $stmt->getResultArray();
        
    }
   public function getEmployeeDetailsByClientIdAppont($clientid,$cmonth){
		$sql ="select emp.first_name,emp.middle_name,emp.last_name,emp.gender,emp.esistatus,emp.emp_add1,emp.pin_code,emp.emp_id,emp.joindate,md.mast_desg_name ,emp.due_date from employee emp	 inner join mast_desg md on md.mast_desg_id = emp.desg_id where emp.client_id='$clientid' and year(emp.joindate) = year('$cmonth') and month(emp.joindate) = month('$cmonth') ";
		$stmt = $this->db->query($sql);
        return $stmt->getResultArray();
	}
    
     public function getEmployeeIncome($empid){		
        $sql ="select eimc.std_amt,eimc.calc_type, eimc.head_id,inchd.income_heads_name from emp_income eimc inner join mast_income_heads inchd on eimc.head_id = inchd.mast_income_heads_id where emp_id ='".$empid."'";
        $stmt = $this->db->query($sql);
        return $stmt->getResultArray();
    }
    public function getEmpHeads($comp_id){
        $sql = "select mast_deduct_heads_id from mast_deduct_heads where (deduct_heads_name LIKE 'P.F.' OR deduct_heads_name LIKE 'E.S.I.' OR deduct_heads_name LIKE 'PROF. TAX' OR deduct_heads_name LIKE 'L.W.F.') and comp_id ='".$comp_id."' GROUP by deduct_heads_name ";
        $stmt = $this->db->query($sql);
        return $stmt->getResultArray();
      
    }
    public function showClient($comp_id,$user_id){
       $sql = "select * from mast_client where comp_id ='".$comp_id."' AND FIND_IN_SET('$user_id',valid_users) ORDER BY `mast_client_id` DESC";
       $stmt = $this->db->query($sql);
        return $stmt->getResultArray();
   	}
   	
   	public function displayemployeeClientlmt($cid,$lmt){
        $sql = "select e.*,t.trd_id,t.sal_month,t.fullpay,t.halfpay,t.leavewop,t.present,t.absent,t.weeklyoff,t.pl,t.sl,t.cl,t.otherleave,t.paidholiday,t.additional,t.othours,t.nightshifts,t.extra_inc1,t.extra_inc2,t.leave_encash,t.reward,t.extra_ded1,t.extra_ded2,t.leftdate,t.wagediff,t.Allow_arrears,t.Ot_arrears,t.society,t.incometax,t.canteen,t.plbal,t.clbal,t.remarks,t.invalid from employee e right join tran_days t on t.emp_id=e.emp_id WHERE e.client_id='".$cid."' order by e.emp_id limit $lmt";
      // echo $sql;
       $stmt = $this->db->query($sql);
        return $stmt->getResultArray();
   	}       
   public function displayTranday($id){
        $sql = "SELECT * FROM `tran_days` WHERE emp_id='".$id."'";
       $stmt = $this->db->query($sql);
        return $stmt->getResultArray();
   	}   
   	 public function displayCompany($id){
        $sql = "select * from mast_company WHERE `comp_id`='".$id."'";
       $stmt = $this->db->query($sql);
        return $stmt->getResultArray();
    }
   	public function insertTranday($client,$tr_id,$emp,$smonth,$fp,$hp,$lw,$wo,$pr,$ab,$pl,$sl,$cl,$ol,$ph,$add,$oh,$ns,$extra_inc1,$extra_inc2,$leave_encash,$reward,$extra_ded1,$extra_ded2,$leftdate,$invalid,$comp_id,$user_id,$wagediff,$Allow_arrears,$Ot_arrears,$income_tax,$society,$canteen,$remarks){
        $i=0;
        foreach($emp as $e) {
          if($tr_id[$i]!=''){
		    $sql = "UPDATE `tran_days` SET `user_id`='".$user_id."',`comp_id`='".$comp_id."',extra_inc1='" . $extra_inc1[$i] . "',extra_inc2='" . $extra_inc2[$i] . "',leave_encash='" . $leave_encash[$i] . "',reward='" . $reward[$i] . "', extra_ded1='" . $extra_ded1[$i] . "',extra_ded2='" . $extra_ded2[$i] . "',leftdate='" . $leftdate[$i] . "',invalid='" . $invalid[$i] . "', `comp_id`='".$comp_id."',`user_id`='".$user_id."',`emp_id`='".$emp[$i]."',`client_id`='".$client."',`sal_month`='".$smonth."',`fullpay`='".$fp[$i]."',`halfpay`='".$hp[$i]."',`leavewop`='".$lw[$i]."',`present`='".$pr[$i]."',`absent`='".$ab[$i]."',`weeklyoff`='".$wo[$i]."',`pl`='".$pl[$i]."',`sl`='".$sl[$i]."',`cl`='".$cl[$i]."',`otherleave`='".$ol[$i]."',`paidholiday`='".$ph[$i]."',`additional`='".$add[$i]."',`othours`='".$oh[$i]."',`nightshifts`='".$ns[$i]."',`db_update`=NOW(),`updated_by`='".$user_id."',`wagediff`='".$wagediff[$i]."',`Allow_arrears`='".$Allow_arrears[$i]."',`Ot_arrears` ='".$Ot_arrears[$i]."',`incometax` ='".$income_tax[$i]."',`society` ='".$society[$i]."',`canteen` ='".$canteen[$i]."',`remarks` ='".$remarks[$i]."' WHERE `trd_id`='".$tr_id[$i]."' ";
            $stmt = $this->db->query($sql);
          } else {
            $sql = "INSERT INTO `tran_days`(`user_id`,`client_id`, `comp_id`, `emp_id`, `sal_month`, `fullpay`, `halfpay`, `leavewop`,`present`, `absent`, `weeklyoff`, `pl`, `sl`, `cl`, `otherleave`, `paidholiday`, `additional`, `othours`,`nightshifts`, `extra_inc1`, `extra_inc2`,leave_encash,reward, `extra_ded1`, `extra_ded2`, `leftdate`, `invalid`,`db_adddate`, `db_update`,`updated_by`,`wagediff`, `Allow_arrears`, `Ot_arrears`,incometax,society,canteen,remarks) VALUES('" . $user_id . "','" . $client . "','" .$comp_id  . "','" . $emp[$i]. "','" . $smonth . "','" . $fp[$i] . "','" . $hp[$i] . "','" . $lw[$i] . "','" . $pr[$i] . "','" . $ab[$i] . "','" . $wo[$i] . "','" . $pl[$i] . "','" . $sl[$i] . "','" . $cl[$i] . "','" . $ol[$i] . "','" . $ph[$i] . "','" . $add[$i] . "','" . $oh[$i] . "','" . $ns[$i] . "','" . $extra_inc1[$i] . "','" . $extra_inc2[$i] . "','" . $leave_encash[$i]. "','" . $reward[$i]. "','" . $extra_ded1[$i] . "','" . $extra_ded2[$i] . "','" . $leftdate[$i] . "','" . $invalid[$i] . "',NOW(),NOW(),'".$user_id."','".$wagediff[$i]."','".$Allow_arrears[$i]."','".$Ot_arrears[$i]."','".$income_tax[$i]."','".$society[$i]."','".$canteen[$i]."','".$remarks[$i]."')";
            $stmt = $this->db->query($sql);
            }
            $i++;
        }
        return $i;
      
    }
    
    public function displayemployeeClientbyID($cid){
      $sql = "select * from employee WHERE client_id='".$cid."' AND job_status!='L' order by emp_id, first_name,middle_name,last_name";
         $stmt = $this->db->query($sql);
        return $stmt->getResultArray();
    }
    
    public function exportTDDEmpData($emp_id,$sal_month){
	 $sql = "select * from tran_days_details where emp_id ='".$emp_id."' AND sal_month='".$sal_month."' "; 
	   $stmt = $this->db->query($sql);
        return $stmt->getResultArray();
	}
   	
    function convertNumberTowords($number)
    {
        $no = round($number);
        $point = round($number - $no, 2) * 100;
        $hundred = null;
        $digits_1 = strlen($no);
        $i = 0;
        $str = array();
        $words = array('0' => '', '1' => 'one', '2' => 'two',
        '3' => 'three', '4' => 'four', '5' => 'five', '6' => 'six',
        '7' => 'seven', '8' => 'eight', '9' => 'nine',
        '10' => 'ten', '11' => 'eleven', '12' => 'twelve',
        '13' => 'thirteen', '14' => 'fourteen',
        '15' => 'fifteen', '16' => 'sixteen', '17' => 'seventeen',
        '18' => 'eighteen', '19' =>'nineteen', '20' => 'twenty',
        '30' => 'thirty', '40' => 'forty', '50' => 'fifty',
        '60' => 'sixty', '70' => 'seventy',
        '80' => 'eighty', '90' => 'ninety');
        $digits = array('', 'hundred', 'thousand', 'lakh', 'crore');
        while ($i < $digits_1) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += ($divider == 10) ? 1 : 2;
        if ($number) {
        $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
        $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
        $str [] = ($number < 21) ? $words[$number] .
        " " . $digits[$counter] . $plural . " " . $hundred
        :
        $words[floor($number / 10) * 10]
        . " " . $words[$number % 10] . " "
        . $digits[$counter] . $plural . " " . $hundred;
        } else $str[] = null;
        }
        $str = array_reverse($str);
        $result = implode('', $str);
        $points = ($point) ?
        "." . $words[$point / 10] . " " . 
        $words[$point = $point % 10] : '';
        return  $result . " " . $points;
    }
    
    function SearchEmployee($comp_id,$name,$client_id)
    {
        $sql = "select DISTINCT * from employee WHERE comp_id='".$comp_id."' AND client_id= '".$client_id."' AND (first_name like '%$name%' OR  middle_name like '%$name%' OR last_name like '%$name%') ";
      echo $sql;
       $stmt = $this->db->query($sql);
        return $stmt->getResultArray();
	}
    
    
   
} 