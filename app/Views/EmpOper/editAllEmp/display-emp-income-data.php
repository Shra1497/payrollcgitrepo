<div class="twelve" id="margin1">
	<div class="one columns bgColor1 Color3"><b>Sr. No</b></div>
    <div class="three columns bgColor1 Color3"><b>Employee Name</b></div>
    <div class="two columns bgColor1 Color3"><b>STD Amount</b></div>
	<div class="three columns bgColor1 Color3"><b>Calculation Type</b></div>
	<div class="three columns bgColor1 Color3"><b>Remark</b></div>

</div>
<div style="width:100%;min-height:500px;max-height:500px;  border: 1px solid gray; padding-bottom: 20px; overflow-y: scroll;">
<?php
$i=1;
foreach($res as $row){
?>
<input type="hidden" name="emp_ic_id[]" value="<?php echo $row['emp_income_id'];?>">

	<div class="twelve bgColor2">
        <div class="one columns"  class="centered"><?php echo $i;?></div>
        <div class="three columns"> <?php 
echo $row['fn']." "; echo strtoupper(substr($row['mn'], 0, 1)).". "; echo $row['ln']." - ";  echo $row['emp_id']; 
?></div>
        <div class="two columns">
            <input class="textclass  " type="text" name="textaincome[]" id="text1<?php echo $row['emp_income_id'];?>" value="<?php echo $row['std_amt'];?>" style="width: 100%;">
        </div>
        <div class="three columns">
            <select name="caltype[]" id="caltype" class="textclass">
                <option value="0">--select-</option>
				<?php foreach($caltype as $type){?>
				<option value="<?php echo $type['id'];?>" <?php if($row['calc_type']==$type['id']){ echo "selected" ;} ?>><?php echo $type['name'];?></option>
                <?php }?>
               
            </select>
        </div>
        <div class="three columns">
            <input class="textclass" type="text" name="textcincome[]" id="text3<?php echo $row['emp_income_id'];?>" value="<?php echo $row['remark'];?>">
        </div>

	</div>

<?php

    $i++; } ?>
    </div>
    <?php
if(count($res)==0) {?>
<div class="twelve bgColor2">
<span class="errorclass">&nbsp;No Record Found</span>
</div>

<?php }
    if(count($res)!=0) {?>
    <div class="twelve " >
        <br/>
       <input type="button" id="updateBtnInc" onclick="updateEmpIncome()"  value="Update" name="submit"  class="btnclass"  >
    </div>

<?php } ?>