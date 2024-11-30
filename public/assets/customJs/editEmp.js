$( document ).ready(function() {
    $(document).ajaxStart(function () {
        var loader = basePath+"public/assets/img/loading1.gif";
        $('#loadingDiv').html('<div style="height: 200px;padding-top:80px;" align="center"> <img src='+loader+'></div>');
    }).ajaxStop(function () {
        $('#loadingDiv').html('');
    });
});
	
  function showTabdata(id) {
       $.ajax({
        url: basePath + 'display-all-tabs',
        method: 'post',
        data:{
          'id':id  
        },
        success: function(response) {
            $('#displaydata').html(response);
             $('#tab1').show();
        }
      });
    }

    function updateCurrentMonth() {
      var select = document.getElementById('clientid');
      var selectedOption = select.options[select.selectedIndex];
      var currentMonth = selectedOption.getAttribute('data-current-month');
      document.getElementById('current-month').textContent = currentMonth;
    }

    document.addEventListener('DOMContentLoaded', function() {
      updateCurrentMonth();
    });
    function openTab(evt, tabName) {
        var i, tabcontent, tablinks;
        tabcontent = document.getElementsByClassName("tabcontent");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
        }
        tablinks = document.getElementsByClassName("tablinks");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].className = tablinks[i].className.replace(" active", "");
        }
        document.getElementById(tabName).style.display = "block";
        evt.currentTarget.className += " active";
    }
    function displayOtherData(){
        debugger
		var otherid=$("#otherid").val();
		var path = basePath+'display-other-fields-data';
		$("#otherid").removeClass('bordererror');
		if(otherid=='0'){
            alert('Select The Other Fields');
			return false;
        }else{
		 $.post(path,{
                'clientid':'<?=$id;?>',
                'otherid':otherid
            },function(data){
               // alert(data);
                $('#showotherdata').html(data);
            });
		}
	}
	function displayData(lmfrom,lmto){
        var cid=document.getElementById('clientid').value;
        var checkboxes = document.getElementsByName('check[]');
        var vals = "";
        var j=0;
        var fielda ="";
        var fieldb ="";
        var fieldc ="";
        var fieldd ="";
        for (var i=0, n=checkboxes.length;i<n;i++){
            if (checkboxes[i].checked){
                vals += ","+checkboxes[i].value;
                if(j==0){
                    fielda=checkboxes[i].value;
                }else if(j==1){
                    fieldb=checkboxes[i].value;
                }else if(j==2){
                    fieldc=checkboxes[i].value;
                }else if(j==3){
                    fieldd=checkboxes[i].value;
                }
                j++;
            }
        }
       if(j==4){
            $.ajax({
                url: basePath + 'display-all-employee',
                method: 'post',
                data:{
                    'cid':cid,
                    'fielda':fielda,
                    'fieldb':fieldb,
                    'fieldc':fieldc,
                    'fieldd':fieldd,
                    'limitfrom':lmfrom,
                    'limitto':lmto
                },
                success: function(response) {
                    $('#showdata').html(response);
                }
              });
        }else{
            alert("Select maximum 4 fields for update");
        }
    }
    function updateAllEmps(lmfrom,lmto) {
        var emp_id =$.map($('input[type=hidden][name="empid[]"]'), function(el) { return el.value; });
        var fielda =$('#fielda').val();
        var fieldb =$('#fieldb').val();
        var fieldc =$('#fieldc').val();
        var fieldd =$('#fieldd').val();
        var texta =$.map($('input[type=text][name="texta[]"]'), function(el) { return el.value; });
        var textb =$.map($('input[type=text][name="textb[]"]'), function(el) { return el.value; });
        var textc =$.map($('input[type=text][name="textc[]"]'), function(el) { return el.value; });
        var textd =$.map($('input[type=text][name="textd[]"]'), function(el) { return el.value; });
       $.ajax({
            url: basePath + 'update-all-emps',
            method: 'post',
             dataType: 'json',
            async:false,
            data:{
                'emp_id':emp_id,
              'fielda':fielda,
              'fieldb':fieldb,
              'fieldc':fieldc,
              'fieldd':fieldd,
              'texta':texta,
              'textb':textb,
              'textc':textc,
              'textd':textd,
            },
            beforeSend: function() {
                $("#updateBtn").prop('disabled', true);
                $("#updateBtn").text("Please wait...");
              },
              success: function(response) {
                if (response.status) {
                  toastr.success(response.message);
                } else {
                  toastr.error(response.message);
                }
               displayData(lmfrom,lmto)
              },
            complete: function() {
            $("#updateBtn").prop('disabled', false);
            $("#updateBtn").text("Update");
          }
       });
    }
    function displayDataIncome(){
        var incomeid=document.getElementById('incomeid').value;
        var clientid=document.getElementById('clientid').value;
        if(incomeid=='0'){
            toastr.warning('Please select income type first');
            return;
        } else{
           $.ajax({
                url: basePath + 'display-emp-income-data',
                method: 'post',
                data:{
                'incomeid':incomeid,
                'clientid':clientid
                },
                success: function(response) {
                    $('#showincomedata').html(response);
                }
              });
        }
    }
    function updateEmpIncome(){
        var emp_ic_id = $.map($("input[name='emp_ic_id[]']"), function(el) { return el.value; });
        var textaincome = $.map($("input[name='textaincome[]']"), function(el) { return el.value; });
        var textcincome = $.map($("input[name='textcincome[]']"), function(el) { return el.value; });
        var caltype = $.map($("select[name='caltype[]']"), function(el) { return el.value; });
        var allCalTypesSelected = true;
        caltype.forEach(function(value, index) {
            if (value === '0') {
                allCalTypesSelected = false;
                toastr.warning('Please Select a Calculation Type for employee #' + (index + 1));
                return false;
            }
        });
         if (allCalTypesSelected) {
             $.ajax({
                url: basePath + 'update-emp-income',
                method: 'post',
                 dataType: 'json',
                data:{
                  'emp_ic_id':emp_ic_id,
                  'textaincome':textaincome,
                  'textcincome':textcincome,
                  'caltype':caltype,
                },
                beforeSend: function() {
                    $("#updateBtnInc").prop('disabled', true);
                    $("#updateBtnInc").text("Please wait...");
                  },
                  success: function(response) {
                    if (response.status) {
                      toastr.success(response.message);
                    } else {
                      toastr.error(response.message);
                    }
                   displayDataIncome()
                  },
                complete: function() {
                $("#updateBtnInc").prop('disabled', false);
                $("#updateBtnInc").text("Update");
              }
           });
         }
    }
    function SetAmt(incded){
        var income_head_id = $('incomeid').val();
        var texta = document.getElementsByName('textaincome[]');
        if (incded =='inc'){
            if(income_head_id==0){
                toastr.error('Please select income type first');
                return;
            }else{
                var emp_ic_id = document.getElementsByName('emp_ic_id[]');
                var setval = $("#setvali").val();
                for ( var i = 0; i < emp_ic_id.length; i++ ){
                    {texta[i].value= setval;}
                }
            }
        }
    }
    function ClearAmt(incded){
         $("#setvali").val('');
         displayDataIncome();
    }
    function displayDataDeduct(){
        var destid=document.getElementById('destid').value;
        var clientid=document.getElementById('clientid').value;
        if(destid=='0'){
            toastr.warning('Please select deduct type first');
            return;
        }else{
            $.ajax({
                url: basePath + 'display-emp-deduct-data',
                method: 'post',
                data:{
                'destid':destid,
                'clientid':clientid
            },
            success: function(response) {
                    $('#showdeductdata').html(response);
                }
              });
        }
    }
     function updateEmpDeduct(){
        var emp_de_id = $.map($("input[name='emp_de_id[]']"), function(el) { return el.value; });
        var textdeducta = $.map($("input[name='textdeducta[]']"), function(el) { return el.value; });
        var textdeductc = $.map($("input[name='textdeductc[]']"), function(el) { return el.value; });
        var caltype = $.map($("select[name='dedcaltype[]']"), function(el) { return el.value; });
        var allCalTypesSelected = true;
        caltype.forEach(function(value, index) {
            if (value === '0') {
                allCalTypesSelected = false;
                toastr.warning('Please Select a Calculation Type for employee #' + (index + 1));
                return false;
            }
        });
        if (allCalTypesSelected) {
             $.ajax({
                url: basePath + 'update-emp-deduct',
                method: 'post',
                 dataType: 'json',
                data:{
                  'emp_de_id':emp_de_id,
                  'textdeducta':textdeducta,
                  'textdeductc':textdeductc,
                  'caltype':caltype,
                },
                beforeSend: function() {
                    $("#updateBtnDed").prop('disabled', true);
                    $("#updateBtnDed").text("Please wait...");
                  },
                  success: function(response) {
                    if (response.status) {
                      toastr.success(response.message);
                    } else {
                      toastr.error(response.message);
                    }
                   displayDataDeduct()
                  },
                complete: function() {
                $("#updateBtnDed").prop('disabled', false);
                $("#updateBtnDed").text("Update");
              }
           });
        }
    }
   function displayAdvance(){
        var advid=document.getElementById('advid').value;
        var clientid=document.getElementById('clientid').value;
		 var date1=document.getElementById('date1').value;
        if(advid=='0'){
            alert('Select any one of advance option');
			return false;
        }else{
            $.ajax({
                url: basePath + 'display-emp-advance-data',
                method: 'post',
                data:{
                'advid':advid,
                'clientid':clientid,
				'advdate':date1
            },
            success: function(response) {
                $('#showadvancedata').html(response);
            }
            });
        }
    }
    function displayOtherData(){
        var otherid = document.getElementById('otherid').value;
		var clientid=document.getElementById('clientid').value;
		if(otherid=='0'){
            toastr.warning('Please select field type');
			return false;
        }else{
		  $.ajax({
                url: basePath + 'display-emp-other-data',
                method: 'post',
                data:{
                'otherid':otherid,
                'clientid':clientid,
            },
            success: function(response) {
                $('#showotherdata').html(response);
            }
        });
		}
    }
    function updateAdvance(){
        var advid = $("#advid").val();  
    	var date = $("#date").val(); 
    	$("#advtype").val(advid);
    	$("#advdate").val(date);
        $.ajax({
            url: basePath + 'update-emp-advance-data',
            method: 'post',
             dataType: 'json',
            async:false,
            data:{
              'advid':date,
              'date':date,
            },
            beforeSend: function() {
                $("#updateBtnAdv").prop('disabled', true);
                $("#updateBtnAdv").text("Please wait...");
              },
              success: function(response) {
                if (response.status) {
                  toastr.success(response.message);
                } else {
                  toastr.error(response.message);
                }
               displayAdvance()
              },
            complete: function() {
            $("#updateBtnAdv").prop('disabled', false);
            $("#updateBtnAdv").text("Update");
          }
       });
    }
    function updateOtherFields(){
        var form = $('#otherfieldsdata');
        $.ajax({
            type:'post',
            url:'update-other-fields-data',
            dataType: "JSON",
            data: form.serialize(),
            beforeSend: function() {
                $("#updateBtnOther").prop('disabled', true);
                $("#updateBtnOther").text("Please wait...");
              },
             success: function(response) {
                 debugger;
                if (response.status) {
                  toastr.success(response.message);
                } else {
                  toastr.error(response.message);
                }
               displayOtherData()
              },
            complete: function() {
            $("#updateBtnOther").prop('disabled', false);
            $("#updateBtnOther").text("Update");
          }
       });
    }