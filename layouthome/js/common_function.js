//////// friend form validation
	function friendForm() {
		var fn,ln,fem,frFname,frLname,frEmail,frDesc, dataString, error=false, urlLink;
		
		fn 		= $('#frien_fname').val();
		ln 		= $('#frien_lname').val();
		fem 	= $('#frien_email').val();
		frFname = $('#frien_frfname').val();
		frLname = $('#frien_frlname').val();
		frEmail = $('#frien_fremail').val();
		frDesc 	= $('#frein_desc').val();
		var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
		dataString = $("#askFriendForm").serialize();
		
		$("#frien_fname,#frien_lname,#frien_email,#frien_frfname,#frien_frlname,#frien_fremail,#frein_desc").css("border","0px");
		
		if(fn == '') {
			$(".validateMesage").html("Please enter your first name");
			$("#frien_fname").css("border","1px solid red");
			return false;
		}
		if(ln == '') {
			$(".validateMesage").html("Please enter your last name");
			$("#frien_lname").css("border","1px solid red");
			return false;
		}
		if(fem == '') {
			$(".validateMesage").html("Please enter your email address");
			$("#frien_email").css("border","1px solid red");
			return false;
		}
		if(!emailReg.test(fem)) {
			$(".validateMesage").html("Enter a valid email address.");
			$("#frien_email").css("border","1px solid red");
			return false;
		}
		if(frFname == '') {
			$(".validateMesage").html("Please your friend first name");
			$("#frien_frfname").css("border","1px solid red");
			return false;
		}
		if(frLname == '') {
			$(".validateMesage").html("Please enter your friend last name");
			$("#frien_frlname").css("border","1px solid red");
			return false;
		}
		if(frEmail == '') {
			$(".validateMesage").html("Please enter your friend email address");
			$("#frien_fremail").css("border","1px solid red");
			return false;
		}
		if(!emailReg.test(frEmail)) {
			$(".validateMesage").html("Enter a valid email address.");
			$("#frien_fremail").css("border","1px solid red");
			return false;
		}
		if(frDesc == '') {
			$(".validateMesage").html("Please enter the message detail");
			$("#frein_desc").css("border","1px solid red");
			return false;
		}
		
			urlLink = base_url+'site/askFriendToSentEmail';
			$.ajax({
				type: "POST",
				 url:urlLink,
				 data: dataString,
				success : function(response) {
					$(".validateMesage").html(response);
					//$(".validateMesage").html("Email has sent successfully!");
					//alert(response);
					$('#frien_fname').val('');
					$('#frien_lname').val('');
					$('#frien_email').val('');
					$('#frien_frfname').val('');
					$('#frien_frlname').val('');
					$('#frien_fremail').val('');
					$('#frein_desc').val('');
				},
				error : function() {
					alert('Error : ');	
				}
			});	
	}
	///////
	//////// friend form validation
	function askExperForm() {
		var exFname,exln,exEmail,expPhNo,exHear,exDesc,dataString, error=false, urlLink;
		
		exFname	= $('#exprt_fname').val();
		exln	= $('#exprt_lname').val();
		exEmail	= $('#exprt_email').val();
		expPhNo = $('#exprt_pno').val();
		exHear  = $('#exprt_hear').val();
		exDesc  = $('#exprt_desc').val();
		dataString = $("#askExpertForm").serialize();
		
		var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
		
		$("#exprt_fname,#exprt_lname,#exprt_email,#exprt_pno,#exprt_hear,#exprt_desc").css("border","0px");
		
		if(exFname == '') {
			$(".expertVdMessage").html("Please fill the required Field");
			$("#exprt_fname").css("border","1px solid red");
			return false;
		}
		if(exln == '') {
			$(".expertVdMessage").html("Please fill the required Field");
			$("#exprt_lname").css("border","1px solid red");
			return false;
		}
		if(exEmail == '') {
			$(".expertVdMessage").html("Please fill the required Field");
			$("#exprt_email").css("border","1px solid red");
			return false;
		} else {
			if(!emailReg.test(exEmail)) {
				$(".expertVdMessage").html("Enter a valid email address.");
				$("#exprt_email").css("border","1px solid red");
				return false;
			}
		}
		if(expPhNo == '') {
			$(".expertVdMessage").html("Please fill the required Field");
			$("#exprt_pno").css("border","1px solid red");
			return false;
		}
		if(exHear == '') {
			$(".expertVdMessage").html("Please fill the required Field");
			$("#exprt_hear").css("border","1px solid red");
			return false;
		}
		if(exDesc == '') {
			$(".expertVdMessage").html("Please fill the required Field");
			$("#exprt_desc").css("border","1px solid red");
			return false;
		}
						
			urlLink = base_url+'site/askExpertToSentEmail';
			$.ajax({
				type: "POST",
				 url:urlLink,
				 data: dataString,
				success : function(response) {
					$(".expertVdMessage").html(response);
					$('#exprt_fname').val('');
					$('#exprt_lname').val('');
					$('#exprt_email').val('');
					$('#exprt_pno').val('');
					$('#exprt_hear').val('');
					$('#exprt_desc').val('');
				},
				error : function() {
					alert('Error : ');	
				}
			});
	}
	////// calculate price
	function calcRingPrice() {
		var rgSize, metalType, url_link,ring_st;
		rgSize	  = $('#cmb_ringsize').val();
		metalType = $('#cmb_metaltype').val();
		ring_st = $('#txt_rstyle').val();
		//alert('Hellow rold');
		
		url_link = base_url+'site/calculateRingPrice/'+ring_st+'/'+metalType+'/'+rgSize;
			$.ajax({
				type : 'POST',
				url  : url_link,
				success : function(response) {
					$('#vieDyPrice, #viewDyPrice').html(response);
				},
				error : function() {
					alert('Error : ');	
				}
			});		
	}
	
	///// onclick view advance options
	$(document).ready(function(){
		$("#viewAvanceOption").click(function(){
			$(".advancedOptions").slideDown();
		});
	});