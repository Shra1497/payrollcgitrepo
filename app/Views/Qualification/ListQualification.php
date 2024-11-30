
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
                            <li class="breadcrumb-item"><a href="<?php echo base_url('Qualification') ?>">Qualification</a></li>
                            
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
                                         <h2 style="width: 80%;">Qualification </h2>
                                        <form class="row g-3" id="qualification_form" method="post" autocomplete="off">
                                            <div class="col-md-4">
                                                <label class="form-label">Qualification Name <label class="mandatory">*</label></label>
                                                <input  id="name" name="name" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="Qualification Name" value="" style="text-transform: uppercase">
                                                <input type="hidden" id="mast_qualif_id" class="form-control" name="mast_qualif_id" value=''>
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
                            <h2 style="width: 80%;">Qualification List</h2>
                            
                             </div>
                            <div style="overflow : auto;" id="displayList">
                                
                            </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <script>
    function edit_qualif(id) {
        // debugger
      $('#delete_btn'+id).css('display','none')
      $.ajax({
        url: '<?= base_url('Qualification/edit') ?>/' + id,
        method: 'get',
        success: function(response) {
        //   debugger
          $("#save_btn").text("Update");
          $("#mast_qualif_id").val(response.message.mast_qualif_id);
          $("#name").val(response.message.mast_qualif_name);
         
        }
      });
    }
    function delete_qualif(id) {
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
            url: '<?= base_url('Qualification/delete') ?>/' + id,
            method: 'get',
            success: function(response) {
              Swal.fire(
                'Deleted!',
                response.message,
                'success'
              )
              fetchAllqualif();
            }
          });
        }
      });
    }
    
    function fetchAllqualif() {
        $.ajax({
          url: '<?= base_url('Qualification/fetch') ?>',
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
      fetchAllqualif();
     
      $("#clear_btn").click(function (e) {
        e.preventDefault();
        $("#qualification_form")[0].reset()
      });
      $("#qualification_form").submit(function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        $.ajax({
          url: '<?= base_url('Qualification/add') ?>',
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
            fetchAllqualif();
          },
          complete: function() {
            $("#save_btn").prop('disabled', false);
            $("#save_btn").text("Save");
            $('#mast_qualif_nameme').val('')
            $("#qualification_form")[0].reset()
          }
        });
      });
    });
  </script>