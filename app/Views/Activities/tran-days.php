<script src="<?php echo base_url() ?>public/assets/customJs/activities.js"></script>
<style>
    #datewisedetailsmsg{
       color: red;
        font-size: 20px;
        text-align: center;
      }

</style>
<body class="jumping">
    <div id="root" class="root mn--max hd--expanded">

        <!-- CONTENTS -->
        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <section id="content" class="content">
            <div class="content__header content__boxed rounded-0">
                <div class="content__wrap"></div>
            </div>

            <div class="content__boxed">
                <div class="content__wrap">
                    <h2 class="mb-3">Transactions Days</h2>
                     <section>
                        <div class="row">
                            <div class="col-md-12 mb-6">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <form id="tran_day_form" method="post" autocomplete="off" class="row g-2">
                                            <div class="row">
                                                <div class="col-md-4" >
                                                    <input type="hidden" class="form-control" id="cm" name="cm" >
                                                    <label class="form-label">Client <label class="mandatory">*</label></label>
                                                        <select id="clientid" name="clientid" class="form-control" onchange="updateCurrentMonth();displaydata();">
                                                        <option value=''>--select Option--</option>
                                                        <?php
                                                        foreach($client as $row) {
                                                            echo "<option value='".$row['mast_client_id']."'  data-current-month='".date('F Y', strtotime($row['current_month']))."'  data-datewise-details='".$row['daywise_details']."'>".$row['client_name'] .' - '.date('F Y', strtotime($row['current_month']))."</option>";
                                                        } ?>
                                                    </select>
                                                     <br>
                                                    <span style="color:#7d1a15; margin-left: 10px;">
                                                        Month: <span id="current-month">--select--</span>
                                                    </span>
                                                </div>
                                                <div class="col-md-2" align="center" style="display:none">
                                                    <span class="form-label">Record Range :</span>
                                                </div>
                                                <div class="col-md-2" style="display :none">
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
                                                        <option value="300, 30">301 to 330</option>
                                                        <option value="330, 30">331 to 360</option>
                                                    </select>
                                                    <span class="errorclass hidecontent" id="lmterror"></span>
                                                </div>
                                                <div class="col-md-1 mt-4">
                                                   <input type="button" onclick="displaydata();" class="btnclass" value="Show" >
                                                </div>
                                                <div class="col-md-6 mt-4" id="datewisedetailsmsg"></div>
                                            </div>
                                            <div class="row mt-3" id="SetForAllDiv" style="display:none;">
                                                <div class="col-md-2">
                                                    <label>Present Days</label>
                                                    <input type="text" name="presentDays" id="presentDays" placeholder="0" class="form-control" value="">
                                                </div>
                                                  <div class="col-md-2">
                                                     <label>Weekly Off</label>
                                                    <input type="text" name="weeklyOff" id="weeklyOff" placeholder="0" class="form-control" value="">
                                                </div>
                                                 <div class="col-md-2">
                                                     <label>Paid Holiday</label>
                                                    <input type="text" name="paidHoliday" id="paidHoliday" placeholder="0" class="form-control" value="">
                                                </div>
                                            
                                                <div class="col-md-1" style="margin-top:12px;">
                                                    <input type="button" value="Set Std Amt" class="btnclass" onclick="SetAmt();">
                                                </div>
                                                <div class="col-md-1" style="margin-top:12px;">
                                                    <input type="button" value="Clear" class="btnclass" onclick="clearAmt();">
                                                </div>
                                            </div>
                                            <div class="col-md-12 mb-6" id="display" align="center">
                                                <div id="loadingDiv"></div>
                                            </div>
                                        </form>
                                    </div>
                                 </div>
                            </div>
                            
                        </div>
        </section>
                   


                </div>
            </div>
       