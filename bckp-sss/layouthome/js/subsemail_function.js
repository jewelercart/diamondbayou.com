//// manage email subscription
function manageEmailSubs() {
	
	var urlink = base_url+'site/managEmailSubs';
	
	dataString = $("#subscribeForm").serialize();
	var sbsfname = $('#subsc_fname').val();
	var sbslname = $('#subsc_lname').val();
	var subsc_email = $('#subsc_email').val();
	var subsc_pno = $('#subsc_pno').val();
	var subsc_desc = $('#subsc_desc').val();
	var eror = '';
	
	if(sbsfname == '') {
		$('#sbsfname').focus();
		$('.viewErorMsage').html('Please enter your first name!');
		return false
	}
	if(sbslname == '') {
		$('#sbslname').focus();
		$('.viewErorMsage').html('Please enter your last name!');
		return false
	}
	if(subsc_email == '') {
		$('#subsc_email').focus();
		$('.viewErorMsage').html('Please enter your email address');
		return false
	}
	if(IsEmail(subsc_email)==false){
		$('.viewErorMsage').html('Please enter valid email address!');
		return false;
    }
	if(subsc_pno == '') {
		$('#subsc_pno').focus();
		$('.viewErorMsage').html('Please enter your phone no!');
		return false
	}
	
	$("#view_coments").html('');
	
	$.ajax({
		 type: "POST",
		 url:urlink,
		 data: dataString,
		 success: function(data) {
			 $('#view_errors').html('<div style="margin: 0px auto; "><img src="'+base_url+'images/loading.gif"></div>');
			 $(".viewErorMsage").html(data);
			// $(".viewErorMsage").html('You are subscribed successfully!');
			 $('#subsc_fname').val('');
			 $('#subsc_lname').val('');
			 $('#subsc_email').val('');
			 $('#subsc_pno').val('');
			 $('#subsc_desc').val('');
			 $('#subsc_city').val('');
			 $('#subsc_state').val('');
			 $('#subsc_country').val('');
			 
		},
		error: function(){alert('Error ');}
	  });
}
function IsEmail(email) {
  var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
  return regex.test(email);
}