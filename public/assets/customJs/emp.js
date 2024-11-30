 $( document ).ready(function() {
    $(document).ajaxStart(function () {
        var loader = basePath+"public/assets/img/loading1.gif";
        $('#loadingDiv').html('<div style="height: 200px;padding-top:80px;" align="center"> <img src='+loader+'></div>');
    }).ajaxStop(function () {
        $('#loadingDiv').html('');
    });
});

 function clearerEmp(){
    $("#emp_file").removeClass('bordererror');
    $("#clientid").removeClass('bordererror');
    $("#errormsg1").text('');
    $("#errormsg2").text('');
    $('#errorMsgDiv').html('')
    $('#errorMsgDiv').css('display','none');
    $("#errormsg1").css('display','none');
    $("#errormsg2").css('display','none');
}
function clearEmpInc(type){
    $("#clientid").removeClass('bordererror');
    if(type==1){
         $("#emp_income_file").removeClass('bordererror'); 
         $("#caltype").removeClass('bordererror'); 
         $("#incomeid").removeClass('bordererror');
    }else{
        $("#emp_deduct_file").removeClass('bordererror');
        $("#caltype").removeClass('bordererror'); 
         $("#deductid").removeClass('bordererror');
    }
    $("#errormsg1").text('');
    $("#errormsg2").text('');
    $("#errormsg3").text('');
    $("#errormsg1").css('display','none');
    $("#errormsg2").css('display','none');
    $("#errormsg3").css('display','none');
}
   function validationEmp() {
        var errormsg = '';
        var isErr=0;
        var file=$("#emp_file").val();
        var clientid=$("#clientid").val();
        clearerEmp();
        if(file ==""){
            isErr++;
            $("#emp_file").focus();
    	   $("#emp_file").val('');
    	   $("#emp_file").addClass('bordererror');
    	    $("#errormsg2").css('display','block');
    	   $("#errormsg2").text("Please Select the file");
        }
        if(clientid=="" || clientid=="0"){
            isErr++;
            $("#clientid").focus();
    	   $("#clientid").val('');
    	   $("#clientid").addClass('bordererror');
    	   $("#errormsg1").css('display','block');
    	   $("#errormsg1").text("Please Select Client");
        }
        if(isErr>0){
            return false
        }else{
            return true;
        }
    }
    function validation(type,idnameArr) {
        var error = msg ='';
        if(type==1){
            clearEmpInc(1)
            msg = " income type";
        }else{
            clearEmpInc(2)
            msg = " deduct type";
        }
        var isErr=0;
        var clientid=$("#clientid").val();
        var file=$("#"+idnameArr[0]).val();
        var typeid=$("#"+idnameArr[1]).val();
        var caltype=$("#"+idnameArr[2]).val();
        if(clientid=="" || clientid=="0"){
            isErr++;
            $("#clientid").focus();
    	   $("#clientid").val('');
    	   $("#clientid").addClass('bordererror');
    	   $("#errormsg4").css('display','block');
    	   $("#errormsg4").text("Please Select Client");
        }
        if(typeid=="0"){
            isErr++;
            $("#"+idnameArr[1]).focus();
	        error ="Please Select "+msg;
	        $("#"+idnameArr[1]).val('');
	        $("#"+idnameArr[1]).addClass('bordererror');
	         $("#errormsg1").css('display','block');
	       $("#errormsg1").text(error);
        } 
        if(caltype=="0"){
            isErr++;
            $("#"+idnameArr[2]).focus();
        	error ="Please Select the Calculation Type";
        	$("#"+idnameArr[2]).val('');
        	$("#"+idnameArr[2]).addClass('bordererror');
        	 $("#errormsg2").css('display','block');
            $("#errormsg2").text(error);
        } 
        if(file ==""){
            isErr++;
            $("#"+idnameArr[0]).focus();
            error ="Please Select the file";
        	$("#"+idnameArr[0]).val('');
        	$("#"+idnameArr[0]).addClass('bordererror');
            $("#errormsg3").css('display','block');
        	$("#errormsg3").text(error);
        }
        if(isErr>0){
            return false
        }else{
            return true
        }
    }
 $(function() {
    $("#import_emp_form").submit(function(e) {
      e.preventDefault();
        var res =validationEmp();
        if(res){
           var bar = $('.bar');
            var percent = $('.percent');
            var status = $('#status');
        const formData = new FormData(this);
        $.ajax({
          url: basePath + 'saveExcelData',
          method: 'post',
          data: formData,
          dataType:'json',
          async:false,
          contentType: false,
          cache: false,
          processData: false,
          beforeSend: function() {
            $("#save_btn").prop('disabled', true);
            $("#save_btn").text("Please wait...");
          },
          success: function(response) {
              if(response.status){
                  $('#errorMsgDiv').css('display','none')
                  toastr.success('File Uploaded successfully..')
              }else{
                  $('#errorMsgDiv').css('display','block')
                  $('#errorMsgDiv').html(response.message);
              }
              
          },
          complete: function() {
             
            $("#save_btn").prop('disabled', false);
            $("#save_btn").text("Save");
            $('#client_id').val('')
            $("#import_emp_form")[0].reset()
          }
        });
        }
      });
     
 });
   
    function exportData(clientData){
        if(clientId!='0'){
            $('#blankExcelExport').show();
            var clientName = clientData.name;
            var clientId = clientData.value
            //clientData.find(':selected').data('name')
            var a = document.getElementById('linkId');
            a.href = basePath + "getExcelTemplate/" + clientId;
        }else{
            $('#blankExcelExport').hide();
        }
    }
    
    $(document).ready(function() {
        $('#import_emp_income_form').on('submit', function(e) {
            e.preventDefault();
           var arr =  ['emp_income_file','incomeid','caltype']
            var res = validation(1,arr);
            if(res){
                var clientid = $('#clientid').val();
                var incomeid = $('#incomeid').val();
                var caltype = $('#caltype').val();
                var formData = new FormData(this);
                $.ajax({
                    url: basePath +'uploadIncomeExcel/saveExcelIncomeData',
                    type: 'POST',
                    data: formData,
                    dataType:'json',
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $("#save_btn").prop('disabled', true);
                        $("#save_btn").text("Please wait...");
                      },
                    success: function(response) {
                        if(response.status){
                          toastr.success('File Uploaded successfully..')
                      }else{
                         toastr.error('Failed to upload file')
                      }
                    },
                  complete: function() {
                     $("#save_btn").prop('disabled', false);
                    $("#save_btn").text("Save");
                    $('#client_id').val('')
                    $("#import_emp_income_form")[0].reset()
                  }
                });
            }
        });
        $('#import_emp_deduct_form').on('submit', function(e) {
            e.preventDefault();
            var arr = ['emp_deduct_file','deductid','caltype']
            var res = validation(2,arr);
            if(res){
                var clientid = $('#clientid').val();
                var deductid = $('#deductid').val();
                var caltype = $('#caltype').val();
                var formData = new FormData(this);
                $.ajax({
                    url: basePath +'uploadIncomeExcel/saveExcelDeductData',
                    type: 'POST',
                    data: formData,
                    dataType:'json',
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $("#save_btn").prop('disabled', true);
                        $("#save_btn").text("Please wait...");
                      },
                    success: function(response) {
                        if(response.status){
                          toastr.success('File Uploaded successfully..')
                      }else{
                         toastr.error('Failed to upload file')
                      }
                    },
                  complete: function() {
                     $("#save_btn").prop('disabled', false);
                    $("#save_btn").text("Save");
                    $('#client_id').val('')
                    $("#import_emp_deduct_form")[0].reset()
                  }
                });
            }
        });
    });