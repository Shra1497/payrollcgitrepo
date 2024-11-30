<!--<script src="<?php //echo base_url() ?>public/assets/customJs/emp.js"></script>-->
<body class="jumping">
    <style>
        /* Basic styling for tabs */
        .tab-container {
            display: flex;
            border-bottom: 2px solid #ccc;
            margin-bottom: 20px;
        }

        .tab {
            padding: 10px 20px;
            cursor: pointer;
            background-color: #f0f0f0;
            border: 1px solid #ccc;
            border-bottom: none;
            margin-right: 2px;
            font-weight: bold;
            user-select: none;
        }

        .tab.active {
            background-color: #fff;
            border-top: 2px solid #007bff;
            color: #007bff;
        }

        /* Hide the content sections by default */
        .tab-content {
            display: none;
            padding: 20px;
            border: 1px solid #ccc;
            background-color: #fff;
        }

        /* Show the active tab content */
        .tab-content.active {
            display: block;
        }

        .form-label {
            font-weight: bold;
        }

        .form-group {
            margin-bottom: 10px;
        }

        

        .btn:hover {
            background-color: #0056b3;
        }
        
        #searching {
    z-index: 10000;
    position: absolute;
    width: 97%;
    border: 1px solid rgba(151, 151, 151, 0.97);
    display: none;
    background-color: #FFFFFF;
    max-height: 200px; /* Limit height */
    overflow-y: auto;  /* Enable scrolling */
}

.searchli {
    padding: 10px; /* Space inside each item */
    cursor: pointer; /* Pointer cursor on hover */
}

.searchli:hover {
    background-color: #f0f0f0; /* Highlight on hover */
}

    </style>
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
                    <h2 class="mb-3">Letters</h2>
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
                                               
                                            </div>
                                        </div>
                                    </div>
                                    <form id="import_emp_form" method="post" autocomplete="off" class="row g-2" validation();>
                                        <div style="font-size: 14px;color: #ff0000;"> <?php error_reporting(0); echo $_SESSION['errorMsg'];?></div>
                                       
                                       <!--<div class="col-12 ">-->
                                        <div class="col-md-4" >
                                        <label class="form-label">Client <label class="mandatory">*</label></label>
                                                 <select id="clientid" name="clientid" class="form-control" onchange="Hide();exportData(this.value);">
                                                      <option value=''>--select Option--</option>
                                                      <?php
                                                      
                                                      foreach($client as $row) {
                                                          
                                                            echo "<option value='".$row['mast_client_id']."' data-current-month='".date('F Y', strtotime($row['current_month']))."'>".$row['client_name'] .' - '.date('F Y', strtotime($row['current_month']))."</option>";
                                                      } ?>
                                                    </select>
                                    </div>
                                     </form>
                                    <!--<div class="col-md-6" id="blankExcelExport" style="display:none;">-->
                                    <!--     <label class="form-label">Export Blank File</label><br>-->
                                    <!--            <a id="linkId" onclick="blankExcel()" href="#" style="font-size: 15px;overflow: hidden;outline: none;">Download Sample CSV Template</a>-->
    
                                        
                                    <!--</div>-->
                                    
                                    <div class="clear"></div><br>
                                    <!--Step 2-->
                                     <!-- Sidebar Menu -->
<div  id="Show" style="display:none" >                                  
<div class="tab-container">
    <div class="tab active" onclick="showForm('appointmentForm', this)">APPOINTMENT</div>
    <div class="tab" onclick="showForm('resignationForm', this)">RESIGNATION ACCEPTANCE</div>
    

</div>
<div id="appointmentForm" class="tab-content active">
    
<form id="form" action="/Letters/ReportLettersAppoinmentPage" method="post" onsubmit="return submitForm();">
        <h3>Appointment</h3>
        <div class="form-group">
            <label class="form-label">Employee:</label><br>
            <input type="radio" name="employeeType" value="0" onclick="toggleSearchBox()"> New
            <input type="radio" name="employeeType" value="1" onclick="toggleSearchBox()"> Random
        </div>

        <div class="form-group col-md-4" id="searchBox" style="display:none;">
            <label class="form-label">Search Employee:</label>
            <input type="hidden" value="" name="employee" id="eid">
            <input type="text" onkeyup="serachemp(this.value);" name="emp" placeholder="Full Name" id="name" class="form-control">
            <div id="searching" style="z-index:10000; position: absolute; width: 97%; border: 1px solid rgba(151, 151, 151, 0.97); display: none; background-color: #FFFFFF; max-height: 200px; overflow-y: auto;"></div>
        </div>

        <div class="form-group">
            <label class="form-label">Letter Type:</label><br>
            <input type="radio" name="typeapp" value="1"> Format 1
            <input type="radio" name="typeapp" value="2"> Format 2
        </div>

        <button type="submit" name="submit" id="submit" class="btn btn-primary">Print</button>
    </div>
    <div id="displayPrintApp">
    </div>

</form>

</div>

<div id="resignationForm" class="tab-content">
    <h3>Resignation Acceptance</h3>
    <form id="form" action="/Letters/ReportResignationPage" method="post" onsubmit="return submitForm2();">

    <div class="form-group col-md-4" id="searchBox1">
    <label class="form-label">Employee:</label>
    <input type="hidden" value="" name="resignation_employee" id="resignationEmp_eid">
    <input type="text" onkeyup="serachemp1(this.value);" name="resignation_emp" placeholder="Full Name" id="resignation_name" class="form-control">
    <div id="searching1" style="z-index:10000; position: absolute; width: 97%; border: 1px solid rgba(151, 151, 151, 0.97); display: none; background-color: #FFFFFF; max-height: 200px; overflow-y: auto;"></div>
</div>


    <button onclick="printResignation()" class="btn btn-primary">Print</button>
    
    <div id="displayPrintAppRes">
    
</div>
    </form>
    
    
    
</div>




                                    
                                     
                                   
                                      
                               
                            
                                </div>
                            </div>
                            
                        </div>
        </section>
                   


                </div>
            </div>
             
             
             
             
             
             
<script>
function Hide(){
    document.getElementById("Show").style.display="block";
}
                        
           
      function showForm(formId, element) {
    // Hide both forms
    document.getElementById('appointmentForm').classList.remove('active');
    document.getElementById('resignationForm').classList.remove('active');

    // Remove 'active' class from all tabs
    const tabs = document.querySelectorAll('.tab');
    tabs.forEach(tab => tab.classList.remove('active'));

    // Show the selected form and activate the corresponding tab
    document.getElementById(formId).classList.add('active');
    element.classList.add('active');
}

            //   toggle search bar when click on random button
function toggleSearchBox() {
    const searchBox = document.getElementById('searchBox');
    const randomRadio = document.querySelector('input[name="employeeType"][value="1"]');

    if (randomRadio.checked) {
        searchBox.style.display = 'block'; // Show search box
    } else {
        searchBox.style.display = 'none';  // Hide search box
    }
}

// search employee script
function serachemp(val) {
    var clientid = $('#clientid').val();
    $.post('/Letters/displayAppointEmployee', {
        'name': val,
        'clientid': clientid
    }, function(data) {
        $('#searching').html(data);  // Populate the results in the div
        $('#searching').show();        // Show the results
    });
}

// Function to handle selection of employee
function showTabdata(empId, empName) {
    // Set the employee ID in the hidden input
    $('#eid').val(empId);
    

    // Set the full name in the visible input
    $('#name').val(empName);

    // Clear search results or hide the search box if desired
    $('#searching').html(''); // Clear search results
    $('#searchBox').hide(); // Keep the search box visible
}

function showTabdata1(empId, empName) {
    // Set the employee ID in the hidden input for resignation form
    $('#resignationEmp_eid').val(empId);
    // Set the full name in the visible input for resignation form
    $('#resignation_name').val(empName);
    $('#searching1').html(''); // Clear search results
    $('#searching1').hide(); // Hide the search results
}



  function serachemp1(val){
      var clientid = $('#clientid').val();
        $.post('/Letters/displayResignationEmployee', {
            'name': val,
            'clientid': clientid
        }, function (data) {
            $('#searching1').html(data);
            $('#searching1').show();
        });
    }
function submitForm() {
    // Gather form data
    var employeeType = $('input[name="employeeType"]:checked').val(); // Get selected employee type
    var empId = $('#eid').val(); // Get employee ID
    var typeapp = $('input[name="typeapp"]:checked').val(); // Get selected letter type
    var clientid = $('#clientid').val(); // Get client id

    // Prepare data to be sent
    var data = {
        'employeeType': employeeType,
        'emp': empId, // Send the employee ID
        'typeapp': typeapp,
        'clientid': clientid
    };

    // Clear the content in the second tab's result div before showing the result in the first tab
    $('#displayPrintAppRes').html('').hide(); 

    // AJAX request to submit data to the controller
    $.post('/Letters/ReportLettersAppoinmentPage', data, function(response) {
        console.log(response); // Log response from server for debugging
        $('#displayPrintApp').html(response).show(); // Show the result in the first tab
    }).fail(function(xhr, status, error) {
        console.error('Error:', error); // Log errors for debugging
    });

    return false; // Prevent form from submitting traditionally
}
              
    
function submitForm2() {
    // Gather form data
    var empId = $('#resignationEmp_eid').val(); // Get employee ID instead of name
    var clientid = $('#clientid').val(); // Get client id

    // Prepare data to be sent
    var data = {
        'emp': empId, // Send the employee ID
        'clientid': clientid
    };

    // AJAX request to submit data to the controller
    $.post('/Letters/ReportResignationPage', data, function(response) {
        console.log(response); // Handle the response from the server
        $('#displayPrintAppRes').html(response).show(); // Show result in the second tab
        $('#displayPrintApp').html('').hide();          // Clear and hide the first tab result
    }).fail(function(xhr, status, error) {
        console.error('Error:', error); // Log any errors for debugging
    });

    return false; // Prevent the default form submission
}
               
               
                    </script>