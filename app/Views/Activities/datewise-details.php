<script src="<?php echo base_url() ?>public/assets/customJs/activities.js"></script>
  <style>
  #hidedatewisedetails{
      display:none;
  }
  #datewisedetailsmsg{
    color: red;
    margin: 2% 17%;
    font-size: 18px;
  }
      .alert-danger{
        color:red;
        border: 1px solid;
        padding: 10px 15px;
        margin: 10px;
      }
      
      span.errormsgspan{
        padding-left: 4%;
      }
      
      
     .alert-success h1{
        padding: 20px;
        color: green;
        border: 1px solid;
        margin: 9px;
      }
      .excelAnchor a{
          text-decoration:none;
      }
  </style>
  <body class="jumping">
    <div id="root" class="root mn--max hd--expanded">
        <section id="content" class="content">
            <div class="content__header content__boxed rounded-0">
                <div class="content__wrap"></div>
            </div>

            <div class="content__boxed">
                <div class="content__wrap">
                    <h3>Employee Import </h3>
                     <section>
                        <div class="row">
                            <div class="col-md-12 mb-6">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <form method="post"  name="frm" action="/datewise_document_details_process"  enctype="multipart/form-data" onsubmit="return validation();">
                                            <div class="row">
                                                <h4>Step No.1</h4>
                                                    <div class="col-md-2 mt-2" ><label class="form-label">Client: <label class="mandatory">*</label></label></div>
                                                    <div class="col-md-4" >  
                                                    <input type="hidden" id="cm" name="cm">
                                                        <select id="clientid" name="clientid" class="form-control" onchange="updateCurrentMonth();">
                                                            <option value=''>--select Option--</option>
                                                            <?php
                                                            foreach($client as $row) {
                                                                echo "<option value='".$row['mast_client_id']."'  data-current-month='".date('F Y', strtotime($row['current_month']))."'  data-datewise-details='".$row['daywise_details']."'>".$row['client_name'] .' - '.date('F Y', strtotime($row['current_month']))."</option>";
                                                            } ?>
                                                        </select>
                                                    </div>
                                                <div class="col-md-4 mt-2" >
                                                    <span style="color:#7d1a15; margin-left: 10px;">
                                                        Month: <span id="current-month">--select--</span>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12 mt-2" id="datewisedetailsmsg"></div>
                                            </div>
                                            <div class="row excelAnchor">
                                                
                                                <div class="col-md-2"><h4>Step No.2</h4></div>
                                                <div class="col-md-3" >
                                                    <a href='/downloadExcelFormats/1' class="btnclass">Export Employee Data ( Blank Format )</a>
                                                </div>
                                                <div class="col-md-3" >
                                                    <a href='/downloadExcelFormats/2'  class="btnclass">Export Employee Data ( PP,WO Format )</a>
                                                </div>
                                                <div class="col-md-4" >
                                                     <a href='/downloadExcelFormats/3'  class="btnclass">Export Employee Data ( Existing Records )</a>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div id="displaydata"></div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <h4>Step No.3</h4>
                                                    <div class="col-md-2 mt-2"><label class="form-label">Upload CSV File: </label></div>
                                                    <div class="col-md-4">
                                                        <input type="file" name="file" id="file" class="textclass"><br/>
                                                        <span class="errorclass hidecontent" id="errormsg"></span>
                                                    </div>
                                                    <div class="col-md-1">
                                                        <input type="submit" name="submit" id="submit" value="Upload" class="btnclass" >
                                                    </div>
                                            </div>
                                        </form>
                                    </div>
                                 </div>
                            </div>
                            
                        </div>
                    </section>
                </div>
            </div>