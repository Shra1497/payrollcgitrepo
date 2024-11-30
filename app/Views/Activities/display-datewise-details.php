<?php
echo 'Hiiiiiiiiiiiiii';
        $fileName = "Datewise-Employee-Details.xls";
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$fileName\"");
       
/*$dt=$result2['current_month'];
$current_month=date("M Y", strtotime($dt));
if($flag!='2' && $flag!='3'){
    foreach($result as $key=>$rec){
        $rowLine = '';
        if($rec['emp_id'] || $rec['emp_id'] != "")  {
       
              //It escape all the special charactor, quotes from the data.
               $value1 = $rec['first_name']." ".$rec['middle_name']." ".$rec['last_name'];
               $value1 = strip_tags(str_replace('"', '""', $value1));
               $value1 = '"' . $value1 . '"' . "\t";
            
               $value2=$rec['emp_id'];
               $value2 = strip_tags(str_replace('"', '""', $value2));
               $value2 = '"' . $value2 . '"' . "\t";
               
               $value3 = '"' . $current_month . '"' . "\t";
               
               $rowLine .= $value3.$value2.$value1;
               $setData .= trim($rowLine)."\n";
        }
    }
}elseif($flag=='1'){
   
    $WoDays=$result2['weekly_off'];
    $WoDaysarray=explode(",",$WoDays);
   // print_r($WoDaysarray);
    $wodaysstr='WO';
    $num_days = date("d", strtotime($result2['current_month']));
    $for_month = date("m",strtotime($result2['current_month']));
    $for_year = date("Y",strtotime($result2['current_month']));
   
   foreach($result as $key=>$rec){
        $rowLine = '';
        if($rec['emp_id'] || $rec['emp_id'] != "")  {
       
                $value3 = '"' . $current_month . '"' . "\t";
                
               $value1 = $rec['first_name']." ".$rec['middle_name']." ".$rec['last_name'];
               $value1 = strip_tags(str_replace('"', '""', $value1));
               $value1 = '"' . $value1 . '"' . "\t";
            
               $value2=$rec['emp_id'];
               $value2 = strip_tags(str_replace('"', '""', $value2));
               $value2 = '"' . $value2 . '"' . "\t";
               $rowLine .= $value3.$value2.$value1;
               for($i=1;$i<=31;$i++){
                $dayname=strtolower(date('l',strtotime(date("$for_year-$for_month-$i"))));
                if (in_array($dayname, $WoDaysarray)) {
                   // echo "<br>EXIST :Week Day $i ".$dayname;  
                      $rowLine .= '"' . $wodaysstr . '"' . "\t";
                }else{
                        $rowLine .= '"PP"' . "\t";
                }
             
               }
               $setData .= trim($rowLine)."\n";
        }
    }
   

}elseif($flag=='2'){
  
    $num_days = date("d", strtotime($result2['current_month']));
    $for_month = date("m",strtotime($result2['current_month']));
    $for_year = date("Y",strtotime($result2['current_month']));
   	foreach($result as $key=>$rec){
        if($rec['emp_id'] || $rec['emp_id'] != "")  {
            $empDataRes = $payrollAdmin->exportTDDEmpData($rec['emp_id'],$result2['current_month']);
            $current_month='';
            if(!empty($empDataRes)){
        	    $rowLine = '';
        	    $current_month=date("M Y", strtotime($empDataRes['sal_month']));
               $value1 = '"' . $current_month . '"' . "\t";
               
               $value2=$empDataRes['emp_id'];
               $value2 = strip_tags(str_replace('"', '""', $value2));
               $value2 = '"' . $value2 . '"' . "\t";
               
              //It escape all the special charactor, quotes from the data.
               $value3 = $rec['first_name']." ".$rec['middle_name']." ".$rec['last_name'];
               $value3 = strip_tags(str_replace('"', '""', $value3));
               $value3 = '"' . $value3 . '"' . "\t";
                $rowLine .= $value1.$value2.$value3;
               for($i=1;$i<=31;$i++){
                   $rowLine .= '"' . $empDataRes['day'.$i] . '"' . "\t";
               }
               for($i=1;$i<=31;$i++){
                   
                     $rowLine .= '"' . $empDataRes['ot'.$i] . '"' . "\t";
               }
               
               $setData .= trim($rowLine)."\n";
               
        	//}
        }
        }
    }
  
}
    
$setData = str_replace("\r", "", $setData);

if ($setData == "") {
    $setData = "\nno matching records found\n";
}

//ob_clean();
//This Header is used to make data download instead of display the data
/*header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=".$setExcelName.".xls");
header("Pragma: no-cache");
header("Expires: 0");
*/

?>

