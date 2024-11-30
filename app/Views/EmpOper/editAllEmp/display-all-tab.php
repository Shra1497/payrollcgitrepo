<div class="row">
    <div class="twelve" id="margin1">
        <div class="tab">
            <button id="t1" class="tablinks active" onclick="openTab(event, 'tab1')">View Employee</button>
            <button id="t2" class="tablinks" onclick="openTab(event, 'tab2')" >Employee Income</button>
            <button id="t3" class="tablinks" onclick="openTab(event, 'tab3')">Employee Deduct</button>
			<button id="t4" class="tablinks" onclick="openTab(event, 'tab4')">Advance</button>
			<button id="t5" class="tablinks" onclick="openTab(event, 'tab5')">Other Fields</button>
		</div>
        <div id="tab1" class="tabcontent ">
            <form action="" method="post" name="inempfr">
                <h3>View Employee  <h6 style="color:red;"> (Please select any 4 columns at a time)</h6></h3>
                <div style="min-height:200px;max-height:200px; padding-left: 10px; border: 1px solid gray; padding-bottom: 20px; overflow-y: scroll;">
                    <div class="studentreport">
                    <?php
                        if (count($columns) > 0) {
                            foreach ($columns  as $row) {
                                if ($row['Field'] != 'emp_id' && $row['Field'] != 'db_update' && $row['Field'] != 'db_adddate') {
                                    ?>
                                    <div class="three padd0 columns">
                                        <input type="checkbox" id="grno" name="check[]" value="<?php echo $row['Field']; ?>" class="boxcheck valign "> <span
                                                class="test-upper"><?php echo $row['Field']; ?></span>
                                    </div>
                                <?php }
                            }
                        }
                      ?>
                    </div>
                </div>
                <div>
                      <input type="button" onclick="displayData(0,190);" value="show[1-190]" class="btnclass" id="margin1">
                        <input type="button" onclick="displayData(190,400);" value="show[191-380]" class="btnclass" id="margin1">
                 </div>

                <div id="showdata" style="height: 100%;background: #fff;">

                </div>
                </form>
            </div>
            <div id="tab2" class="tabcontent">
                <h3>Income</h3>
                <div>
                    <form id="incomeForm" method="post">
                        <div id="margin1">
                            <div class="row">
                                <div class="col-md-3">
                                   <label>Income Type: </label>
                                    <select id="incomeid" name="incomeid" class="form-control">
                                        <option value="0">--select-</option>
                                        <?php foreach ($resultIncome as $rowin) { ?>
                                            <option value="<?php echo $rowin['mast_income_heads_id']; ?>"><?php echo $rowin['income_heads_name']; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-3 mt-3">
                                    <input type="button" onclick="displayDataIncome();" value="show" class="btnclass">
                                </div>
                                <div class="col-md-3">
                                    <label>Set Standard Amount : </label>
                                    <input type="text" name="setvali" id="setvali" placeholder="0" class="form-control" value="">
                                </div>
                                <div class="col-md-3 mt-3">
                                    <input type="button" value="Set Std Amt" class="btnclass" onclick="SetAmt('inc');">
                                    <input type="button" value="Clear Std Amt" class="btnclass" onclick="ClearAmt('inc');">
                                </div>
                                
                            </div>
                            <div id="showincomedata" class="mt-2"></div>
                        </div>
                    </form>
                </div>
            </div>
            <div id="tab3" class="tabcontent">
                <h3>Deduct</h3>
                <div>
                    <form id="empfr" name="empfr">
                        <div id="margin1">
                           <div class="row">
                                <div class="col-md-3">
                                   <label>Deduct Type: </label>
                                    <select id="destid" name="destid" class="form-control">
                                        <option value="0">--select--</option>
                                        <?php foreach ($resultdest as $rowde) { ?>
                                            <option value="<?php echo $rowde['mast_deduct_heads_id']; ?>">
                                                <?php echo $rowde['deduct_heads_name']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-3 mt-3">
                                    <input type="button" onclick="displayDataDeduct();" value="Show" class="btnclass">
                                </div>
                            </div>
                            <div id="showdeductdata" class="mt-2"></div>
                        </div>
                    </form>
                </div>
            </div>
			<!---- tab 4----->
			<div id="tab4" class="tabcontent">
                <h3>Advance</h3>
                <div>
                    <div id="margin4">
                        <div class="row">
                            <div class="col-md-3">
                                <label>Advance Type: </label>
                                <select id="advid" name="advid" class="form-control">
                                    <option value="0">--select-</option>
                                    <?php
        							    foreach($advancetype as $advance){
                                            echo "<option value='".$advance['mast_advance_type_id']."' >".$advance['advance_type_name']."</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Date : </label>
                                <input type="date" name="date1" id="date1" placeholder="Date" class="form-control">
                            </div>
                            <div class="col-md-3 mt-3">
                                <input type="button" onclick="displayAdvance();" value="show" class="btnclass" >
                            </div>
                        </div>
                        <div id="showadvancedata" class="mt-2"></div>
                    </div>
                </div>
            </div>
		    <div id="tab5" class="tabcontent">
                <h3>Other Fields</h3>
                <div>
                     <form method="post" name="empfr" id="otherfieldsdata">
                        <div id="margin4">
                           <div class="row">
                                <div class="col-md-3">
                                    <label>Select Any :</label>
                                    <select id="otherid" name="otherid"  class="form-control">
                                        <option value="0">--select-</option>
                                        <?php $getallid = array(
                                    			array('desg_id','mast_desg','Designation','mast_desg_id','mast_desg_name'),
                                    			array('dept_id','mast_dept','Department','mast_dept_id','mast_dept_name'),
                                    			array('qualif_id','mast_qualif','Qualification','mast_qualif_id','mast_qualif_name'),
                                    			array('bank_id','mast_bank','Bank','mast_bank_id','bank_name|add1'),
                                    			array('loc_id','mast_location','Location','mast_location_id','mast_location_name'),
                                    			array('paycode_id','mast_paycode','PayScale','mast_paycode_id','mast_paycode_name'),
                                    			array('category_id','mast_category','Category','mast_category_id','mast_category_name'));
                                    		foreach($getallid as $rowin){
                                               echo "<option value='".$rowin[0]."#".$rowin[1]."#".$rowin[3]."#".$rowin[4]."'>".$rowin[2]."</option>";
                                           }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-3 mt-3">
                                    <input type="button" onclick="displayOtherData();" value="show" class="btnclass" >
                                </div>
                           </div>
                            <div id="showotherdata" class="mt-2"></div>
                        </div>
                    </form>
                </div>
            </div>
	    </div>
	</div>