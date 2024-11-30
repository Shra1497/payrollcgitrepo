<div class="twelve" id="margin1" >
	<div class="one columns bgColor1 Color3 test-upper"><b>Sr. No</b></div>
	<div class="three columns bgColor1 Color3 test-upper"><b>Emp Name</b></div>
	<div class="two columns bgColor1 Color3 test-upper"><b><?php echo $fielda;?></b></div>
	<div class="two columns bgColor1 Color3 test-upper"><b><?php echo $fieldb;?></b></div>
	<div class="two columns bgColor1 Color3 test-upper"><b><?php echo $fieldc;?></b></div>
	<div class="two columns bgColor1 Color3 test-upper"><b><?php echo $fieldd;?></b></div>
</div>

<div style="width:100%;min-height:500px;max-height:500px;  border: 1px solid gray; padding-bottom: 20px; overflow-y: scroll;">

<input type="hidden" id="fielda" name="fielda" value="<?php if($fielda!=''){echo $fielda;}?>">
<input type="hidden" id="fieldb" name="fieldb" value="<?php if($fieldb!=''){echo $fieldb;}?>">
<input type="hidden" id="fieldc" name="fieldc" value="<?php if($fieldc!=''){echo $fieldc;}?>">
<input type="hidden" id="fieldd" name="fieldd" value="<?php if($fieldd!=''){echo $fieldd;}?>">
<?php
$i=($limitfrom==0)?1:$limitfrom+1;
foreach($res as $row){
?>
    <input type="hidden" name="empid[]" value="<?php echo $row['emp_id'];?>">
    <div class="twelve bgColor2">
        <div class="one columns "><span><?php echo $i;?></span></div>
        <div class="three columns"><span><?php echo $row['fn']." "; echo strtoupper(substr($row['mn'], 0, 1)).". "; echo $row['ln']." - ";  echo $row['emp_id']; ?></span></div>
        <div class="two columns"><input class="textclass" type="text" name="texta[]" id="text1<?php echo $row['emp_id'];?>" value="<?php if($row[$fielda]!=''){ echo $row[$fielda]; } ?>" /></div>
        <div class="two columns"><input class="textclass" type="text" name="textb[]" id="text2<?php echo $row['emp_id'];?>" value="<?php if($row[$fieldb]!=''){ echo $row[$fieldb]; } ?>" /></div>
        <div class="two columns"><input class="textclass" type="text" name="textc[]" id="text3<?php echo $row['emp_id'];?>" value="<?php if($row[$fieldc]!=''){ echo $row[$fieldc]; } ?>" /></div>
		<div class="two columns"><input class="textclass" type="text" name="textd[]" id="text4<?php echo $row['emp_id'];?>" value="<?php if($row[$fieldd]!=''){ echo $row[$fieldd]; } ?>" />	</div>
	</div>
    <?php
    $i++; 
    }
if(count($res)==0) {?>
<div class="twelve bgColor2">
<span class="errorclass">&nbsp;No Record Found</span>
</div>

<?php } ?>
 
</div>
<?php 
 if(count($res)!=0) {?>
    <div class="twelve" align="center">
        <input type="button" id="updateBtn" onclick="updateAllEmps('<?=  $limitfrom; ?>','<?=  $limitto; ?>')" value="Update" name="submit"  class="btnclass"  >
    </div>

<?php } ?>