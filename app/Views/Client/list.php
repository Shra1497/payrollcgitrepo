
<body class="jumping">

    <!-- PAGE CONTAINER -->
    <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
    <div id="root" class="root mn--max hd--expanded">

        <!-- CONTENTS -->
        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <section id="content" class="content">
            <div class="content__header content__boxed overlapping">
                <div class="content__wrap">

                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard') ?>">Home</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo base_url('client') ?>">Client</a></li>
                            
                        </ol>
                    </nav>
                    <p class="lead">
                       
                    </p>

                </div>

            </div>

            <div class="content__boxed">
                <div class="content__wrap">
                     <section>
                        <div class="row">
                            <div class="col-md-12 mb-6">
                                <div class="card h-100">
                                    <div class="card-body">
                                         <h2 style="width: 80%;">Client</h2>
                                        <form class="row g-3" id="client_form" method="post" autocomplete="off">
                                            <div class="col-md-4">
                                                <label class="form-label">Name <label class="mandatory">*</label></label>
                                                <input  id="client_name" name="client_name" onkeypress="return allowOnlyLetters(event,this);" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="Name" value="" style="text-transform: uppercase">
                                                <input type="hidden" id="client_id" class="form-control" name="client_id" value=''>
                                            </div>
                                            <div class="col-md-8">
                                                <label class="form-label">Address <label class="mandatory">*</label></label>
                                                <input  id="address" name="address" onkeypress="return allowOnlyLetters(event,this);" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="Address" value="" style="text-transform: uppercase">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Client Group <label class="mandatory">*</label></label>
                                                <select  id="group_id" name="group_id" class="form-control" style="text-transform: uppercase">
                                                    <option value=''>Select Client Group</option>
                                                    <?php
                                                    if(isset($groups)){
                                                        foreach($groups as $grp){
                                                            echo "<option value='".$grp['id']."'>".$grp['group_name']."</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">ESI Code <label class="mandatory">*</label></label>
                                                <input  id="esi_code" name="esi_code" onkeypress="return allowOnlyLetters(event,this);" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="ESI Code" value="" style="text-transform: uppercase">
                                                
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">PF Code<label class="mandatory">*</label></label>
                                                <input  id="pf_code" name="pf_code" onkeypress="return allowOnlyLetters(event,this);" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="PF Code" value="" style="text-transform: uppercase">
                                                
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">TAN No <label class="mandatory">*</label></label>
                                                <input  id="tan_no" name="tan_no" onkeypress="return allowOnlyLetters(event,this);" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="TAN NO" value="" style="text-transform: uppercase">
                                                
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">PAN No <label class="mandatory">*</label></label>
                                                <input  id="pan_no" name="pan_no" onkeypress="return allowOnlyLetters(event,this);" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="PAN No" value="" style="text-transform: uppercase">
                                                
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">GST No <label class="mandatory">*</label></label>
                                                <input  id="gst_no" name="gst_no" onkeypress="return allowOnlyLetters(event,this);" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="GST No" value="" style="text-transform: uppercase">
                                               
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Month<label class="mandatory">*</label></label>
                                                <input  id="month" name="month" onkeypress="return allowOnlyLetters(event,this);" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="Month" value="" style="text-transform: uppercase">
                                                
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Email ID <label class="mandatory">*</label></label>
                                                <input  id="email_id" name="email_id" onkeypress="return allowOnlyLetters(event,this);" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="Email ID" value="" style="text-transform: uppercase">
                                                
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Service Charges <label class="mandatory">*</label></label>
                                                <input  id="service_charges" name="service_charges" onkeypress="return allowOnlyLetters(event,this);" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="Service Charges" value="" style="text-transform: uppercase">
                                                
                                            </div>
                                           <div class="col-md-4 btnAdj">
                                               <label class="form-label"></label>
                                                <button type="submit" id="save_btn" class="btn btn-primary">Save</button>
                                                <button type="button" id="clear_btn" class="btn btn-danger">Clear</button>
                                 
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </section>
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row">
                            <h2 style="width: 80%;">Client List</h2>
                            
                             </div>
                            <div style="overflow : auto;" id="displayList">
                            
                            </div>
                        </div>
                    </div>
                </div>
            </div>
     <script>
    function edit_client(id) {
      $('#delete_btn'+id).css('display','none')
      $.ajax({
        url: '<?= base_url('client/edit') ?>/' + id,
        method: 'get',
        success: function(response) {
          $("#save_btn").text("Update");
          $("#client_id").val(response.message.mast_client_id);
          $("#client_name").val(response.message.client_name);
          $("#address").val(response.message.client_add1);
          $("#group_id").val(response.message.group_id);
          $("#esi_code").val(response.message.esicode);
          $("#pf_code").val(response.message.pfcode);
          $("#tan_no").val(response.message.tanno);
          $("#pan_no").val(response.message.panno);
          $("#gst_no").val(response.message.gstno);
          $("#month").val(response.message.currentmonth);
          $("#email_id").val(response.message.email);
          $("#service_charges").val(response.message.ser_charges);
        }
      });
    }
    function delete_client(id) {
      Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            url: '<?= base_url('client/delete') ?>/' + id,
            method: 'get',
            success: function(response) {
              Swal.fire(
                'Deleted!',
                response.message,
                'success'
              )
              fetchAllClients();
            }
          });
        }
      });
    }
    
    function fetchAllClients() {
        $.ajax({
          url: '<?= base_url('client/fetch') ?>',
          method: 'get',
          async:false,
          success: function(response) {
            $("#displayList").html(response.message);
            $('#example').DataTable( {
                pageLength: 25,
            });
          }
        });
      }
    $(function() {
      fetchAllClients();
      $("#clear_btn").click(function (e) {
        e.preventDefault();
        $("#client_form")[0].reset()
      });
      $("#client_form").submit(function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        $.ajax({
          url: '<?= base_url('client/add') ?>',
          method: 'post',
          data: formData,
          dataType: 'json',
          async:false,
          contentType: false,
            cache: false,
            processData: false,
          beforeSend: function() {
            $("#save_btn").prop('disabled', true);
            $("#save_btn").text("Please wait...");
          },
          success: function(response) {
            if (response.status) {
              toastr.success(response.message);
            } else {
              toastr.error(response.message);
            }
            fetchAllClients();
          },
          complete: function() {
            $("#save_btn").prop('disabled', false);
            $("#save_btn").text("Save");
            $('#client_id').val('')
            $("#client_form")[0].reset()
          }
        });
      });
    });
  </script>