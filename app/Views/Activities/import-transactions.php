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
      .steps{
          color:#75868F;
          font-size:18px;
      }
    </style>
</head>
<body class="jumping">
    <div id="root" class="root mn--max hd--expanded">
        <section id="content" class="content">
            <div class="content__header content__boxed rounded-0">
                <div class="content__wrap"></div>
            </div>

            <div class="content__boxed">
                <div class="content__wrap">
                    <h3>Days Details Export And Import</h3>
                    <section>
                        <div class="row">
                            <div class="col-md-12 mb-6">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <form name="frm" action="/import-transactions-process" method="post"  enctype="multipart/form-data" onsubmit="return validation();">
                                            <div class="row">
                                                    <div class="col-md-2 mt-2" ><label class="form-label">Client: <label class="mandatory">*</label></label></div>
                                                    <div class="col-md-4" >  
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
                                            <div class="row mt-2">
                                                <div class="col-md-9">
                                                    <a class="steps" style="text-decoration:none;" href="/export-emp-transactions">1. Generate Blank file from Employee Master </a>
			                                    </div>
			                                </div>
                                            <div class="row mt-2">
                                                <div class="col-md-3 steps">2. Import from CSV File :</div>
                                                <div class="col-md-3">
                                                    <input type="file" name="file" id="file" class="textclass">
                                                </div>
                                            </div>
                                            <div class="row mt-1">
                                                <div class="col-md-3">
                                                    <input type="submit" name="submit" id="submit" value="Import" class="btnclass" >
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