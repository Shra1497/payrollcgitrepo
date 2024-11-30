<script src="<?php echo base_url() ?>public/assets/customJs/editEmp.js"></script>
<body class="jumping">
    <div id="root" class="root mn--max hd--expanded">
        <section id="content" class="content">
            <div class="content__header content__boxed overlapping">
                <div class="content__wrap">
                   
                </div>
            </div>
            <div class="content__boxed">
                <div class="content__wrap">
                     <section>
                        <style>
    .form-group-inline {
        display: flex;
        align-items: center;
        gap: 20px; /* Space between elements */
    }

    .form-group-inline .form-control,
    .form-group-inline select {
        flex: 1;
    }

    .mandatory {
        color: red;
    }

    .monthAdj {
        margin-left: 20px;
    }
</style>

<div class="row">
    <div class="col-md-12 mb-6">
        <div class="card h-100">
            <div class="card-body">
                 
                    <!-- Inline Group for Client and Record Range -->
                    <div class="form-group-inline">
                        <div class="col-md-4">
                            <label class="form-label">
                                Client <label class="mandatory">*</label>
                            </label>
                            <select id="clientid" name="clientid" class="form-control" onchange="showTabdata(this.value); updateCurrentMonth();">
                                <option value=''>--select Option--</option>
                                <?php foreach($client as $row) { 
                                    echo "<option value='".$row['mast_client_id']."' data-current-month='".date('F Y', strtotime($row['current_month']))."'>".$row['client_name'].' - '.date('F Y', strtotime($row['current_month']))."</option>";
                                } ?>
                            </select>
                        </div>
                         <!-- Current Month Display -->
                    <div class="col-md-3 monthAdj">
                        <h5 style="color:#7d1a15;">Month : <span id="current-month">--select--</span></h5>
                    </div>
                        <div>
                            <label class="form-label">Record Range</label>
                            <select class="form-control" name="lmt" id="lmt" onchange="displaydata();">
                                <option value="0, 30">0 to 30</option>
                                <option value="30, 30">31 to 60</option>
                                <option value="60, 30">61 to 90</option>
                                <option value="90, 30">91 to 120</option>
                                <option value="120, 30">121 to 150</option>
                                <option value="150, 30">151 to 180</option>
                                <option value="180, 30">181 to 210</option>
                                <option value="210, 30">211 to 240</option>
                                <option value="240, 30">241 to 270</option>
                                <option value="270, 30">271 to 300</option>
                            </select>
                            <span class="errorclass hidecontent" id="lmterror"></span>
                        </div>
                    </div>
                    
                    <div class="form-group-inline">
                        <div class="col-md-4">
                            <label class="form-label">
                                leave <label class="mandatory">*</label>
                            </label>
                            <select id="leavetype" name="leavetype" class="form-control" onchange="showTabdata(this.value); updateCurrentMonth();">
                                <option value="<?php echo '6';?>"> <?php echo "EARN LEAVE";?></option>
                            </select>
                        </div>
                       
                        <div class="col-md-3">
                            <label class="form-label">Payment Date</label>
                            <div>
                        <input type="text" name="payment_date" id="payment_date" class="form-control" value="01-01-2022">
                        <span class="errorclass hidecontent" id="frdterror"></span>
                    </div> 
                            <span class="errorclass hidecontent" id="lmterror"></span>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">To Date</label>
                            <div>
                        <input type="text" name="todt1" id="todt1" class="form-control" value="31-12-2022" >
                        <span class="errorclass hidecontent" id="todterror"></span>
                    </div> 
                            <span class="errorclass hidecontent" id="lmterror"></span>
                        </div>
                       
                    </div>
                    <div class="form-group-inline">
                     
                        <div class="col-md-4">
                            <label class="form-label">Calculation From</label>
                            <div >
                        <input type="text" name="frdt" id="frdt" class="form-control" value="01-01-2022">
                        <span class="errorclass hidecontent" id="calculationfrmerror"></span>
                    </div> 
                            <span class="errorclass hidecontent" id="lmterror"></span>
                        </div>
                        
                        <div  class="col-md-3">
                            <label class="form-label">Calculatin To</label>
                            <div>
                        <input type="text" name="todt" id="todt" class="form-control" value="31-12-2022">
                        <span class="errorclass hidecontent" id="calculationtoerror"></span>
                    </div> 
                            <span class="errorclass hidecontent" id="lmterror"></span>
                        </div>
                    </div>
                   
                   
                   <div class="form-group-inline">
                       <label class="form-label">One Leave Per Present Days</label>
                       <div>
                           <input type="radio" name="presentday" value="12.00" onclick="changeperday(this.value);" checked id="12">
                           <label for="12">Shop Act (12.00)</label>
                           <input type="radio" name="presentday" value="20" onclick="changeperday(this.value);" id="20">
                           <label for="20">Factory Act (20)</label>
                           </div>
    <button class="btnclass" onclick="showList1();">Show</button>
</div>
                   
                 
            </div>
            <div class="clearFix">&nbsp;</div>
		<div id="showlist" class="hidecontent">
		
		<div class="clearFix">&nbsp;</div>
		<div class="rows" >
		 <h3>Display Employee</h3>
		 </div>
		 <hr>
		 <div id="displaydetails"></div>
		</div>
        </div>
    </div>
</div>

                    </section>
                </div>
            </div>
<script>	
  $(document).ready(function() {
            $("#payment_date").datepicker({
                changeMonth: true,
                changeYear: true,
                dateFormat:'dd-mm-yy'
            });
            $("#frdt").datepicker({
                changeMonth: true,
                changeYear: true,
                dateFormat:'dd-mm-yy'
            });
            $("#todt").datepicker({
                changeMonth: true,
                changeYear: true,
                dateFormat:'dd-mm-yy'
            });
			 $("#calculationfrm").datepicker({
                changeMonth: true,
                changeYear: true,
                dateFormat:'dd-mm-yy'
            });
			 $("#calculationto").datepicker({
                changeMonth: true,
                changeYear: true,
                dateFormat:'dd-mm-yy'
            });
			
			
        } );
function showList1(){
		clearError();
		 var client = $("#client").val();
		 var lmt=$("#lmt").val();
		 var emp = $('input:radio[name=emp]:checked').val();
		 var empid = $("#empid").val();
		 var leavetype = $("#leavetype").val();
		 var frdt = $("#frdt").val();
		 var todt = $("#todt").val();
		 var payment_date = $("#payment_date").val();
		 
		 var calculationfrm = $("#calculationfrm").val();
		 var calculationto = $("#calculationto").val();
		 var presentday = $('input:radio[name=presentday]:checked').val();
		 
		 $("#client").removeClass('bordererror');
		 $("#leavetype").removeClass('bordererror');
		 $("#frdt").removeClass('bordererror');
		 $("#todt").removeClass('bordererror');
		 $("#payment_date").removeClass('bordererror');
		
		// alert(empid1);
		 if(client ==""){
			$("#client").focus();
               error ="Please select Client";
               $("#client").val('');
               $("#client").addClass('bordererror');
               $("#client").attr("placeholder", error);
               return false;
		 }else if(leavetype ==""){
			 $("#leavetype").focus();
               error ="Please select leave type";
               $("#leavetype").val('');
               $("#leavetype").addClass('bordererror');
               $("#leavetype").attr("placeholder", error);
               return false;
		 }else if(frdt ==""){
			 $("#frdt").focus();
               error ="Please select from date";
               $("#frdt").val('');
               $("#frdt").addClass('bordererror');
               $("#frdt").attr("placeholder", error);
               return false;
		 }else if(todt ==""){
			$("#todt").focus();
               error ="Please select To date";
               $("#todt").val('');
               $("#todt").addClass('bordererror');
               $("#todt").attr("placeholder", error);
               return false;
		 }else{
			  $('#displaydetails').html('<div style="height: 200px;width:400px;padding-top:100px;" align="center"> <img src="../Payroll/images/loading.gif" /></div>');
			
			 $.post('/leave-encashment-details', {
			 'client': client,
			  'lmt':lmt,
			 'emp':emp,
             'empid':empid,
			 'leavetype':leavetype,
			 'frdt':frdt,
			 'todt':todt,
			 'payment_date':payment_date,
			 'calculationfrm':calculationfrm,
			 'calculationto':calculationto,
			 'presentday':presentday
	 
		}, function (data) {
		    //alert(data);
			$("#showlist").show();		
		   $("#displaydetails").html(data);	
		   
		});
		 }	 
		/* */
		
	 }</script>