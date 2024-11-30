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
                        <div class="row">
                            <div class="col-md-12 mb-6">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <form class="row g-3" id="client_form" method="post" autocomplete="off">
                                            <div class="col-md-6">
                                                <label class="form-label">Client <label class="mandatory">*</label></label>
                                                 <select id="clientid" name="clientid" class="form-control" onchange="showTabdata(this.value); updateCurrentMonth();">
                                                      <option value=''>--select Option--</option>
                                                      <?php
                                                      foreach($client as $row) {
                                                            echo "<option value='".$row['mast_client_id']."' data-current-month='".date('F Y', strtotime($row['current_month']))."'>".$row['client_name'] .' - '.date('F Y', strtotime($row['current_month']))."</option>";
                                                      } ?>
                                                    </select>
                                            </div>
                                            <div class="col-md-4 monthAdj">
                                                 <h5 style="color:#7d1a15;">Month : <span id="current-month">--select--</span></h5>
                                             </div>
                                        </div>
                                        <div id="loadingDiv"></div>
                                       <div id="displaydata">
                                           
                                       </div>
                                    </div>
                                </div>
                            </div>
                    </section>
                </div>
            </div>
