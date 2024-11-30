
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
                            <li class="breadcrumb-item"><a href="<?php echo base_url('Designation') ?>">Designation</a></li>
                            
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
                                         <h2 style="width: 80%;">Designation </h2>
                                        <form class="row g-3" id="Designation_form" method="post" autocomplete="off">
                                            <div class="col-md-4">
                                                <label class="form-label">Designation Name <label class="mandatory">*</label></label>
                                                <input  id="name" name="name" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="Designation Name" value="" style="text-transform: uppercase">
                                                <input type="hidden" id="mast_desg_id" class="form-control" name="mast_desg_id" value=''>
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
                            <h2 style="width: 80%;">Designation List</h2>
                            
                             </div>
                            <div style="overflow : auto;" id="displayList">
                                
                            </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <script>
    function edit_desg(id) {
        // debugger
      $('#delete_btn'+id).css('display','none')
      $.ajax({
        url: '<?= base_url('Designation/edit') ?>/' + id,
        method: 'get',
        success: function(response) {
        //   debugger
          $("#save_btn").text("Update");
          $("#mast_desg_id").val(response.message.mast_desg_id);
          $("#name").val(response.message.mast_desg_name);
         
        }
      });
    }
    function delete_desg(id) {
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
            url: '<?= base_url('Designation/delete') ?>/' + id,
            method: 'get',
            success: function(response) {
              Swal.fire(
                'Deleted!',
                response.message,
                'success'
              )
              fetchAllDesg();
            }
          });
        }
      });
    }
    
    function fetchAllDesg() {
        $.ajax({
          url: '<?= base_url('Designation/fetch') ?>',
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
      fetchAllDesg();
     
      $("#clear_btn").click(function (e) {
        e.preventDefault();
        $("#Designation_form")[0].reset()
      });
      $("#Designation_form").submit(function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        $.ajax({
          url: '<?= base_url('Designation/add') ?>',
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
            fetchAllDesg();
          },
          complete: function() {
            $("#save_btn").prop('disabled', false);
            $("#save_btn").text("Save");
            $('#mast_qualif_nameme').val('')
            $("#Designation_form")[0].reset()
          }
        });
      });
    });
  </script>