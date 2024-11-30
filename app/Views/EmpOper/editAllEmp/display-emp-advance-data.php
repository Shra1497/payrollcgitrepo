

<div class="twelve" id="margin1" >
    <div class="one columns bgColor1 Color3"><b>Sr. No</b></div>
    <div class="three columns bgColor1 Color3"><b>Employee Name</b></div>
    <div class="two columns bgColor1 Color3"><b>Advance Amount</b></div>
    <div class="three columns bgColor1 Color3"><b>Advance Installment</b></div>
	<div class="three columns bgColor1 Color3"><b>Received Amt</b></div>
</div>
<form action="/display-emp-advance-data-process"  method="post" name="advance" id="advance">
<input type="hidden" name="advtype" id="advtype" value="<?=$advid;?>">
<input type="hidden" name="advdate" id="advdate" value="<?=$date;?>">
<?php
$i=1;
foreach($advanceDetails as $row){
?>
<input type="hidden" name="emp_adv_id[]" value="<?php echo $row['emp_id'];?>">


	<div class="twelve bgColor2" >
        <div class="one columns"  class="centered"><?php echo $i;?></div>
        <div class="three columns"> <?php echo $row['first_name']." "; echo strtoupper(substr($row['middle_name'], 0, 1)).". "; echo $row['last_name']." - ";  echo $i; ?></div>
        <div class="two columns">
            <input class="textclass" type="number" name="advamt[]" id="text1<?php echo $row['emp_id'];?>" value="<?php echo $row['adv_amount'];?>" style="width: 100%;">
        </div>
        <div class="three columns">
            <input class="textclass" type="number" name="advinstall[]" id="text2<?php echo $row['emp_id'];?>" value="<?php echo $row['adv_installment'];?>"> 
        </div>
        <div class="three columns">
            <input class="textclass advdate" type="text" name="received_amt[]" id="text3<?php echo $row['emp_id'];?>" value="<?php echo $row['received_amt'];?>">
        </div>
	</div>
<?php
    $i++; }
    if($numdata!=0) {?>
    <div class="twelve" >
        <br/>
       <input type="button" id="updateBtnAdv" onclick="updateAdvance()" value="Update" name="submit" class="btnclass"  >
    </div>

<?php }?>
</form>
<?php if($numdata==0) {?>
<div class="twelve bgColor2">
<span class="errorclass">&nbsp;No Record Found</span>
</div>

<?php }?>