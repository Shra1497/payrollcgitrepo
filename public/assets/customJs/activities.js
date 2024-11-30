$( document ).ready(function() {
    $(document).ajaxStart(function () {
        var loader = basePath+"public/assets/img/loading1.gif";
        $('#loadingDiv').html('<div style="height: 200px;padding-top:80px;" align="center"> <img src='+loader+'></div>');
    }).ajaxStop(function () {
        $('#loadingDiv').html('');
    });
});
function updateCurrentMonth() {
        var select = document.getElementById('clientid'); 
        var client_id = document.getElementById('clientid').value;
        var selectedOption = select.options[select.selectedIndex];
        var currentMonth = selectedOption.getAttribute('data-current-month');
        $("#cm").val(currentMonth);
          var datewisedetails=selectedOption.getAttribute('data-datewise-details'); 
        if(datewisedetails=='Y'){
                $("#datewisedetailsmsg").html("Day Details Can Be Changed Only Through Menu->Datewise Details");
        }else if(datewisedetails=='N'){
           $("#datewisedetailsmsg").html('');
        }
        document.getElementById('current-month').textContent = currentMonth || '--select--'; //
        $.post('/setClientSession', {
                'client_id': client_id
            }, function (data) {
            });
}
function clstr(){
    $('#clerror').html("");
    $('#lmterror').html("");
}
function displaydata(){ 
    $(".successclass").hide();
    clstr();
            var val=$("#clientid").val();
            $("#clientid").removeClass('bordererror');
             var lmt=$("#lmt").val();
             $("#lmt").removeClass('bordererror');
            if(val=='0'){
                $("#clientid").focus();
               error ="Please Select the Client Name";
        	   $("#clientid").val('');
        	   $("#clientid").addClass('bordererror');
        	   $("#clientid").attr("placeholder", error);
            }else if(lmt=='0'){
                $("#lmterror").focus();
                error ="Please Select the Limit";
        	   $("#lmterror").val('');
        	   $("#lmterror").addClass('bordererror');
        	   $("#lmterror").attr("placeholder", error);
            } else {
                  $.ajax({
                    url: basePath + 'displayTranDaysData',
                    method: 'post',
                    data:{
                      'id':val,
                        'lmt':lmt
                    },
                    success: function(response) {
                        var result = response.split('$$$');
                        if(result[0]>0){
                            $('#SetForAllDiv').show();
                            $("#presentDays").val('');
                            $("#weeklyOff").val('');
                            $("#paidHoliday").val('');
                            $("#display").html(result[1]);
                            $("#display").show();
                        }else{
                            $("#presentDays").val('');
                            $("#weeklyOff").val('');
                            $("#paidHoliday").val('');
                            $('#SetForAllDiv').hide();
                            $("#display").html('');
                            $("#display").hide();
                            
                        }
                    
                    }
                });
            }

    }
   
    function SetAmt(){
       var prArr = document.getElementsByName('pr[]');
       var woArr = document.getElementsByName('wo[]');
       var phArr = document.getElementsByName('ph[]');
       
       var presentDays = $("#presentDays").val();
       var weeklyOff = $("#weeklyOff").val();
       var paidHoliday = $("#paidHoliday").val();
       for ( var i = 0; i < prArr.length; i++ ){
            {
                prArr[i].value= Number(presentDays).toFixed(2);
                woArr[i].value= Number(weeklyOff).toFixed(2);
                phArr[i].value= Number(paidHoliday).toFixed(2);
            }
        }
    }
    function clearAmt(){
        $("#presentDays").val('');
        $("#weeklyOff").val('');
        $("#paidHoliday").val('');
         var prArr = document.getElementsByName('pr[]');
        var woArr = document.getElementsByName('wo[]');
       var phArr = document.getElementsByName('ph[]');
       for ( var i = 0; i < prArr.length; i++ ){
            {
                prArr[i].value= '';
                woArr[i].value= '';
                phArr[i].value= '';
            }
        }
    }
    
    function saveInputDaysData(){
        var form = $('#tran_day_form');
        $.ajax({
            type:'post',
            url:basePath + 'saveTranDaysData',
            dataType: "JSON",
            data: form.serialize(),
            beforeSend: function() {
                $("#saveBtn").prop('disabled', true);
                $("#saveBtn").text("Please wait...");
              },
             success: function(response) {
                if (response.status) {
                  toastr.success(response.message);
                } else {
                  toastr.error(response.message);
                }
               displaydata()
              },
            complete: function() {
            $("#saveBtn").prop('disabled', false);
            $("#saveBtn").text("Save");
          }
       });
    }
    
    function validation() {
        var errormsg ='';
        var file = $('#file').val();
       if(file==""){
            toastr.error("Please Select File");
            $("#file").focus();
            return false;
        }
        var val=document.getElementById('clientid').value;
        if(val==0){
            toastr.error("Please Select Client");
            $("#clientid").focus();
            return false;
        }
    }