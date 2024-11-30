<script src="<?php echo base_url() ?>public/assets/customJs/emp.js"></script>
<style>
    .errorclass{
        color:red;
        display:none;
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
                    <h2 class="mb-3">Import Deduct </h2>
                    <section>
                        <div class="row">
                            <div class="col-md-12 mb-6">
                                <div class="card h-100">
                                    <div class="card-body">
                                     <div class="row">
                                        <div class="col-md-12"> <h4>Step No.1:</h4></div>
                                    </div>
                                    <form id="import_emp_deduct_form" method="post" autocomplete="off" class="row g-2" validation();>
                                        <div style="font-size: 14px;color: #ff0000;"> <?php error_reporting(0); echo $_SESSION['errorMsg'];?></div>
                                            <div class="col-md-4" >
                                                <label class="form-label">Client <label class="mandatory">*</label></label>
                                                <select id="clientid" name="clientid" class="form-control" onchange="exportData(this.value);">
                                                    <option value=''>--select Option--</option>
                                                    <?php
                                                    foreach($client as $row) {
                                                        echo "<option value='".$row['mast_client_id']."' data-current-month='".date('F Y', strtotime($row['current_month']))."'>".$row['client_name'] .' - '.date('F Y', strtotime($row['current_month']))."</option>";
                                                    } ?>
                                                </select>
                                                <span class="errorclass" id="errormsg4"></span>
                                            </div>
                                            <div class="col-md-6" id="blankExcelExport" style="display:none;">
                                                <label class="form-label">Export Blank File</label><br>
                                                <a id="linkId" class="switch" style="font-size: 15px;overflow: hidden;outline: none;">Export to Data Employee Deduct and Format </a>
                                            </div>
                                            <div class="clear"></div>
                                            <div class="row mt-2">
                                                <div class="col-md-12"> <h4>Step No.2:</h4></div>
                                            </div>
                                            <div class="col-md-4" >
                                                <label class="form-label">Deduct <label class="mandatory">*</label></label>
                                                <select id="deductid" name="deductid" class="form-control">
                                                    <option value="0">--select-</option>
                                                    <?php foreach ($resultDeduct as $rowin) { ?>
                                                    <option value="<?php echo $rowin['mast_deduct_heads_id']; ?>"><?php echo $rowin['deduct_heads_name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                                <span class="errorclass" id="errormsg1"></span>
                                            </div>
                                    
                                             <div class="col-md-4" >
                                        <label class="form-label">Calculation Type : <label class="mandatory">*</label></label>
                                                 <select name="caltype" id="caltype" class="form-control">
                                                <option value="0">--select-</option>
                                				<?php foreach($caltype as $type){?>
                                				<option value="<?php echo $type['id'];?>" <?php if($row['calc_type']==$type['id']){ echo "selected" ;} ?>><?php echo $type['name'];?></option>
                                                <?php }?>
                                               
                                            </select>
                                            <span class="errorclass" id="errormsg2"></span>
                                    </div>
                                    <!--</div>-->
                                    <div class="clear"></div>
                                        <div class="col-md-4">
                                       <label class="form-label">Upload File<label class="mandatory">*</label></label>
                                       <input id="emp_deduct_file" name="emp_deduct_file" type="file" class="form-control" value="" accept=".csv, text/csv" />
                                       <span class="errorclass" id="errormsg3"></span>
                                      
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
