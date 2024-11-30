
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
                            <li class="breadcrumb-item"><a href="<?php echo base_url('Department') ?>">Department</a></li>
                            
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
                                         <h2 style="width: 80%;">Department </h2>
                                        <form class="row g-3" id="department_form" method="post" autocomplete="off">
                                            <div class="col-md-4">
                                                <label class="form-label">Department Name <label class="mandatory">*</label></label>
                                                <input  id="name" name="name" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="Department Name" value="" style="text-transform: uppercase">
                                                <input type="hidden" id="mast_dept_id" class="form-control" name="mast_dept_id" value=''>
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
                            <h2 style="width: 80%;">Department List</h2>
                            
                             </div>
                            <div style="overflow : auto;" id="displayList">
                                
                            </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <script>
    function edit_dept(id) {
        // debugger
      $('#delete_btn'+id).css('display','none')
      $.ajax({
        url: '<?= base_url('Department/edit') ?>/' + id,
        method: 'get',
        success: function(response) {
        //   debugger
          $("#save_btn").text("Update");
          $("#mast_dept_id").val(response.message.mast_dept_id);
          $("#name").val(response.message.mast_dept_name);
         
        }
      });
    }
    function delete_dept(id) {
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
            url: '<?= base_url('Department/delete') ?>/' + id,
            method: 'get',
            success: function(response) {
              Swal.fire(
                'Deleted!',
                response.message,
                'success'
              )
              fetchAllGroups();
            }
          });
        }
      });
    }
    
    function fetchAllGroups() {
        $.ajax({
          url: '<?= base_url('Department/fetch') ?>',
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
      fetchAllGroups();
     
      $("#clear_btn").click(function (e) {
        e.preventDefault();
        $("#department_form")[0].reset()
      });
      $("#department_form").submit(function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        $.ajax({
          url: '<?= base_url('Department/add') ?>',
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
            fetchAllGroups();
          },
          complete: function() {
            $("#save_btn").prop('disabled', false);
            $("#save_btn").text("Save");
            $('#mast_dept_name').val('')
            $("#department_form")[0].reset()
          }
        });
      });
    });
  </script>