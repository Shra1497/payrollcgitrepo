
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
                            <li class="breadcrumb-item"><a href="<?php echo base_url('clientGroup') ?>">Client Group</a></li>
                            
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
                                         <h2 style="width: 80%;">Client Group</h2>
                                        <form class="row g-3" id="clientGrp_form" method="post" autocomplete="off">
                                            <div class="col-md-4">
                                                <label class="form-label">Group Name <label class="mandatory">*</label></label>
                                                <input  id="group_name" name="group_name" onkeypress="return allowOnlyLetters(event,this);" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="Group Name" value="" style="text-transform: uppercase">
                                                <input type="hidden" id="client_group_id" class="form-control" name="client_group_id" value=''>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">ESI Code <label class="mandatory">*</label></label>
                                                <input  id="esi_code" name="esi_code" onkeypress="return allowOnlyLetters(event,this);" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="ESI Code" value="" style="text-transform: uppercase">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">PF Code <label class="mandatory">*</label></label>
                                                <input  id="pf_code" name="pf_code" onkeypress="return allowOnlyLetters(event,this);" onkeypress="return allowOnlyLetters(event,this);" type="text" class="form-control" placeholder="PF Code" value="" style="text-transform: uppercase">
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
                            <h2 style="width: 80%;">Client Group List</h2>
                            
                             </div>
                            <div style="overflow : auto;" id="displayList">
                                
                            </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <script>
    function edit_group(id) {
      $('#delete_btn'+id).css('display','none')
      $.ajax({
        url: '<?= base_url('clientGroup/edit') ?>/' + id,
        method: 'get',
        success: function(response) {
          debugger
          $("#save_btn").text("Update");
          $("#client_group_id").val(response.message.id);
          $("#group_name").val(response.message.group_name);
          $("#esi_code").val(response.message.esicode);
          $("#pf_code").val(response.message.pfcode);
        }
      });
    }
    function delete_group(id) {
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
            url: '<?= base_url('clientGroup/delete') ?>/' + id,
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
          url: '<?= base_url('clientGroup/fetch') ?>',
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
        $("#clientGrp_form")[0].reset()
      });
      $("#clientGrp_form").submit(function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        $.ajax({
          url: '<?= base_url('clientGroup/add') ?>',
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
            $('#client_group_id').val('')
            $("#clientGrp_form")[0].reset()
          }
        });
      });
    });
  </script>