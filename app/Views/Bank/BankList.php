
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
                            <li class="breadcrumb-item"><a href="<?php echo base_url('Bank') ?>">Bank</a></li>
                            
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="content__boxed">
                <div class="content__wrap">
                    <section>
                        <div class="row">
                            
                            <div class="col-md-12 mb-6">
                                <div class="card h-100">
                                    <div class="card-body">
                                         <h2 style="width: 80%;">Bank</h2>
                                        <form class="row g-3" id="Bank_form" method="post" autocomplete="off">
                                            <div class="col-md-4">
                                                <label class="form-label">Bank Name <label class="mandatory">*</label></label>
                                                <input  id="bank_name" name="bank_name" onkeypress="return allowOnlyLetters(event,this);" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="Bank Name" value="" style="text-transform: uppercase">
                                                <input type="hidden" id="mast_bank_id" class="form-control" name="mast_bank_id" value=''>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Address <label class="mandatory">*</label></label>
                                                <input  id="add1" name="add1" onkeypress="return allowOnlyLetters(event,this);" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="Address" value="" style="text-transform: uppercase">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Branch <label class="mandatory">*</label></label>
                                                <input  id="branch" name="branch" onkeypress="return allowOnlyLetters(event,this);" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="Branch" value="" style="text-transform: uppercase">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">IFSC code <label class="mandatory">*</label></label>
                                                <input  id="ifsc_code" name="ifsc_code" onkeypress="return allowOnlyLetters(event,this);" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="IFSC code" value="" style="text-transform: uppercase">
                                            </div>
                                            
                                            <div class="col-md-4">
                                                <label class="form-label">City <label class="mandatory">*</label></label>
                                                <input  id="city" name="city" onkeypress="return allowOnlyLetters(event,this);" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="City" value="" style="text-transform: uppercase">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Pin code <label class="mandatory">*</label></label>
                                                <input  id="pin_code" name="pin_code" onkeypress="return allowOnlyLetters(event,this);" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="Pin code" value="" style="text-transform: uppercase">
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
                            <h2 style="width: 80%;">Bank List</h2>
                            
                             </div>
                            <div style="overflow : auto;" id="displayList">
                                
                            </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <script>
    function edit_bank(id) {
      $('#delete_btn'+id).css('display','none')
      $.ajax({
        url: '<?= base_url('Bank/edit') ?>/' + id,
        method: 'get',
        success: function(response) {
          debugger
          $("#save_btn").text("Update");
          $("#mast_bank_id").val(response.message.mast_bank_id);
          $("#bank_name").val(response.message.bank_name);
          $("#add1").val(response.message.add1);
          $("#branch").val(response.message.branch);
          $("#city").val(response.message.city);
          $("#ifsc_code").val(response.message.ifsc_code);
          $("#pin_code").val(response.message.pin_code);
        }
      });
    }
    function delete_bank(id) {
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
            url: '<?= base_url('Bank/delete') ?>/' + id,
            method: 'get',
            success: function(response) {
              Swal.fire(
                'Deleted!',
                response.message,
                'success'
              )
              fetchAllBank();
            }
          });
        }
      });
    }
    
    function fetchAllBank() {
        $.ajax({
          url: '<?= base_url('Bank/fetch') ?>',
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
      fetchAllBank();
     
      $("#clear_btn").click(function (e) {
        e.preventDefault();
        $("#Bank_form")[0].reset()
      });
      $("#Bank_form").submit(function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        $.ajax({
          url: '<?= base_url('Bank/add') ?>',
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
            fetchAllBank();
          },
          complete: function() {
            $("#save_btn").prop('disabled', false);
            $("#save_btn").text("Save");
            $('#mast_bank_id').val('')
            $("#Bank_form")[0].reset()
          }
        });
      });
    });
  </script>