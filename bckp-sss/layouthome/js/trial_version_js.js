function sbmitTrialForm() {
	var urlink = base_url+'retailversion/sbmitTrialForm';
	
	dataString = $("#triaForm").serialize();
	
	var eadres = $('#email_adres').val();
	var eror = '';
	
	if($('#first_name').val() == '') {
		$('#first_name').focus();
		$('#errorMesage').html('Please enter your first name!');
		return false
	}
	if($('#last_name').val() == '') {
		$('#last_name').focus();
		$('#errorMesage').html('Please enter your last name!');
		return false
	}
	if(eadres == '') {
		$('#email_adres').focus();
		$('#errorMesage').html('Please enter your email address!');
		return false
	}
	
	if(IsEmail(eadres)==false){
		$('#email_adres').focus();
		$('#errorMesage').html('Please enter the valid email address!');
		return false
     }
	
	if($('#phone_no').val() == '') {
		$('#phone_no').focus();
		$('#errorMesage').html('Please enter your phone number!');
		return false
	}
	
	if($('#job_title').val() == '') {
		$('#job_title').focus();
		$('#errorMesage').html('Please enter your job title!');
		return false
	}
	
	if($('#comp_name').val() == '') {
		$('#comp_name').focus();
		$('#errorMesage').html('Please enter your company name!');
		return false
	}
	
	$('#errorMesage').html('Submitting...');
	
	$.ajax({
		 type: "POST",
		 url:urlink,
		 data: dataString,
		 success: function(data) {
			 $('#errorMesage').html('Submitting...');
			 $("#errorMesage").html(data);
			 
			 ///// empty form fields
			 $('#first_name').val('');
			 $('#last_name').val('');
			 $('#email_adres').val('');
			 $('#phone_no').val('');
			 $('#job_title').val('');
			 $('#comp_name').val('');
			 $('#idustry_name').val('');
		},
		error: function(){alert('Error ');}
	  });
}
//// email validation
function IsEmail(email) {
        var regex = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
        if(!regex.test(email)) {
           return false;
        }else{
           return true;
        }
      }