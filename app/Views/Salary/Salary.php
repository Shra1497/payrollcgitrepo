<style>
        .hidden {
            display: none;
        }
    </style>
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
                                    <h4 style="padding:20px">Salary Reports List</h4>
                                    <div class="card-body">
                                        <form class="row g-3" id="client_form" method="post" autocomplete="off">
                                          <div class="row">
        <div class="col-md-4">
            <span class="labelclass1" style="margin-right: 10px;">Month:</span>
        </div>
        <div class="col-md-4 form-control">
            <div style="display: flex; align-items: center; margin-right: 20px;">
                <label style="margin-right: 10px;">
                    <input type="radio" name="month" value="current" onclick="showdates();" checked> Current
                </label>
                <label style="margin-right: 10px;">
                    <input type="radio" name="month" value="previous" onclick="showdates();"> Previous
                </label>
            </div>
        </div>
    </div>

    <div id="showPrevious" class="hidden col-md-4">
        <label for="fromDate" class="form-label">From Date:<label class="mandatory">*</label></label>
        <input type="date" id="fromDate" name="fromDate"class="form-control">
    </div>                
  <div class="col-md-4">
    <label class="form-label">Client <label class="mandatory">*</label></label>
    <select id="clientid" name="clientid" class="form-control" 
            onchange="resetSelections('client'); showTabdata1(this.value); updateCurrentMonth();">
        <option value=''>--select Option--</option>
        <?php
        foreach ($client as $row) {
            echo "<option value='" . $row['mast_client_id'] . "' data-current-month='" . date('F Y', strtotime($row['current_month'])) . "'>" . $row['client_name'] . ' - ' . date('F Y', strtotime($row['current_month'])) . "</option>";
        }
        ?>
    </select>
</div>

<div class="col-md-4">
    <label class="form-label">Client Group <label class="mandatory">*</label></label>
    <select id="clientGroup" name="clientGroup" class="form-control" 
            onchange="resetSelections('group'); showTabdata1(this.value); updateCurrentMonth();">
        <option value=''>--select Option--</option>
        <?php
        foreach ($client as $row) {
            echo "<option value='" . $row['mast_client_id'] . "' data-current-month='" . date('F Y', strtotime($row['current_month'])) . "'>" . $row['client_name'] . ' - ' . date('F Y', strtotime($row['current_month'])) . "</option>";
        }
        ?>
    </select>
</div>

<!--    <div class="one columns">-->
<!--        <div style="justify-content: center; margin-bottom: 10px; padding-top:20px">-->
<!--    <button class="btnclass" onclick="saveclint();">Show</button>-->
    
  
<!--</div>-->

<!--    </div>-->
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
<script>
function resetSelections(selectedField) {
        if (selectedField === 'client') {
            // Clear the value of the client group dropdown
            $('#clientGroup').val('');
        } else if (selectedField === 'group') {
            // Clear the value of the client dropdown
            $('#clientid').val('');
        }
    }

     function showdates()
        {
 
            var month_value;
            var months = document.getElementsByName('month');
            $('#fderror').hide();
           for(var i = 0; i < months.length; i++){
                if(months[i].checked){
                    month_value = months[i].value;
                }
            }

            if(month_value=='current'){
                $('#showPrevious').hide();
            }
            else
            {
              $('#showPrevious').show();
            } 
        }
        
         function showTabdata1(id) {
               var month = $("input[name='month']:checked").val(); // Get selected month (current or previous)
    var clientId = $("#clientid").val(); // Get selected client ID
    var clientGroup = $("#clientGroup").val(); // Get selected client group ID
    var fromDate = $("#fromDate").val(); // Get the selected from date (if previous month is selected)

       $.ajax({
        url: basePath + 'display-salary-tabs',
        method: 'post',
        data:{
          'id': id,
            'month': month,
            'clientid': clientId,
            'clientGroup': clientGroup,
            'fromDate': fromDate 
        },
        success: function(response) {
            $('#displaydata').html(response);
             $('#tab1').show();
        }
      });
    }
</script>