<script src="<?php echo base_url() ?>public/assets/customJs/emp.js"></script>
<style>
    .errorclass{
        color:red;
        display:none;
    }
    #errorMsgDiv{
        width:100%;
        color:red;
        border:1px solid;
        padding:10px 10px;
        border-radius:5px;
        display:none;
    }
</style>
<body class="jumping">
    <div id="root" class="root mn--max hd--expanded">

        <!-- CONTENTS -->
        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <section id="content" class="content">
            <div class="content__header content__boxed rounded-0">
                <div class="content__wrap">

                </div>

            </div>

            <div class="content__boxed">
                <div class="content__wrap">
                    <h2 class="mb-3">Import Employee </h2>
                    <section>
                        <div class="row">
                            <div class="col-md-12 mb-6">
                                <div class="card h-100">
                                    <div class="card-body">
                                     <div class="row">
                                        <div class="col-md-12 mb-6">
                                            <div class="col-md-4" style="text-align: right;">
                                                <div class="progress">
                                                    <div class="bar"></div>
                                                    <div class="percent">0%</div>
                                                </div>
                                                
                                                <div id="status"></div>
                                            </div>
                                            <div class="col-md-8">
                                                <label class="form-label"></label>
                                                <a href="<?php echo base_url(); ?>public/assets/excels/Employee-CSV-Template.csv" download="Employee-CSV-Template.csv" style="font-size: 15px;overflow: hidden;outline: none;">Download Sample CSV Template</a>
    
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 mb-6">
                                            <div class="col-md-4" id="errorMsgDiv">
                                               
                                            </div>
                                        </div>
                                    </div>
                                    <form id="import_emp_form" method="post" autocomplete="off" class="row g-3">
                                        <div style="font-size: 14px;color: #ff0000;"> <?php error_reporting(0); echo $_SESSION['errorMsg'];?></div>
                                        <div class="col-md-4">
                                        <label class="form-label">Client <label class="mandatory">*</label></label>
                                                 <select id="clientid" name="clientid" class="form-control">
                                                      <option value=''>--select Option--</option>
                                                      <?php
                                                      foreach($client as $row) {
                                                            echo "<option value='".$row['mast_client_id']."' data-current-month='".date('F Y', strtotime($row['current_month']))."'>".$row['client_name'] .' - '.date('F Y', strtotime($row['current_month']))."</option>";
                                                      } ?>
                                                    </select>
                                                    <span class="errorclass" id="errormsg1"></span>
                                    </div>
                                        <div class="col-md-4">
                                       <label class="form-label">Upload File<label class="mandatory">*</label></label>
                                       <input id="emp_file" name="emp_file" type="file" class="form-control" value="" accept=".csv, text/csv" />
                                       <span class="errorclass" id="errormsg2"></span>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" id="save_btn" class="btn btn-primary">Save</button>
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