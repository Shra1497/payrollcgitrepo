<div class="twelve" id="margin1">
	<div class="one columns bgColor1 Color3"><b>Sr. No</b></div>
    <div class="three columns bgColor1 Color3"><b>Employee Name</b></div>
    <?php if($table != "mast_bank"){?>
     <div class="eight columns bgColor1 Color3"><b>Field</b></div>
    <?php }else{ ?>
     <div class="four columns bgColor1 Color3"><b>Field</b></div>
     <div class="four columns bgColor1 Color3"><b>Bank Account No</b></div>
    <?php } ?>
</div>
<div style="width:100%;min-height:500px;max-height:500px;  border: 1px solid gray; padding-bottom: 20px; overflow-y: scroll;">
<?php
$i=1;
foreach($res as $row){
?>
    <input type="hidden" name="empid[]" value="<?php echo $row['emp_id'];?>">
    <div class="twelve bgColor2">
        <div class="one columns "><span><?php echo $i;?></span></div>
        <div class="three columns"><span> <?php echo $row['ln']." ".$row['fn']." ".$row['mn'];?></span></div>
		    <?php if($table !="mast_bank"){?>
		    <div class="eight columns">
        		<select name="<?php echo $table;?>[]" class="textclass">
        		<option value=""> Please select <?php echo $namefld;?></option>
        		<?php
        		    if(isset($res1)){
        		        foreach($res1 as $row1){ ?>
                            <option value="<?php echo $row1[$tableprid]; ?>" <?php if( $row[$prid]==$row1[$tableprid]){echo "selected";} ?>><?php echo $row1[$namefld]; ?></option>
        		    <?php }
        		    }?>
        		</select>
		    </div>
	    	<?php }else{?>
		    <div class="four columns">
        		<select name="<?php echo $table;?>[]" class="textclass">
        		<option value=""> Please select <?php echo $expfld[0];?></option>
        		<?php		
        		    if(isset($res1)){
        		        foreach($res1 as $row2){ ?>
        		            <option value="<?php echo $row12[$tableprid]; ?>" <?php if($row[$prid]==$row12[$tableprid]){echo "selected";}?>><?php echo $row12['ifsc_code']." - ".$row12[$expfld[0]]." - ".$row12['branch']?></option>
        		<?php }
        		}?>
        		</select>
		    </div>
		    <div class="four columns">
		        <input type="text" name="bank_no[]" id="bank_no" class="textclass" placeholder="Please Enter Bank Account Number." value="<?=$row['bankacno']?>">
		    </div>
		<?php  } ?>
	</div>
<?php
$i++; }
?>
</div>
<?php
//if(mysqli_num_rows($res)==0) {
 if(count($res)==0) {
?>
<div class="twelve bgColor2">
<span class="errorclass">&nbsp;No Record Found</span>
</div>

<?php }
    if(count($res)!=0) {
    ?>
    <div class="twelve " style="background-color: #fff;">
        <br/>
      &nbsp; &nbsp; <input type="button" id="updateBtnOther" onclick="updateOtherFields()" value="Update" name="submit"  class="btnclass">
	  <div id="showdata"></div>
    </div>

<?php } ?>
</div>