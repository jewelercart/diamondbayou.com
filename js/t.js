function getsidestoneresult(start){
	       var lot ;
		   lot = $('#hlot').val();
		   pendanttingsid = $('#hsettings').val();
		   addoption = $('#haddoption').val()
		   if(pendanttingsid == '') pendanttingsid = 'false';
		   $.facebox('<div style="width:200px; text-align:center;"><img src="'+base_url+'images/loading.gif">Please wait...</div>');
			$.ajax({
                 type: "POST",
                 url:base_url+'diamonds/getsidestoneresult/'+lot+'/'+start+'/'+pendanttingsid+'/'+addoption,
                 success: function(response) { 
				 	$.facebox.close();
                   $('#sidestoneresult').html(response);
                },
				error: function(){alert('Error ');}
             }) 
	}
	
	function viewearringstuddetails(stockno,price){
		//alert('addearringstud');
		//var addoption = 'addearringstud';
		urllink = base_url+'jewelry/earringstuddetailsajax/'+stockno+'/addearringstud/'+price;
	
		$.ajax({
					 type: "POST",
					 url:urllink,
					 success: function(response) {
						$.facebox('<div style="width: 600px">' + response + '</div>');
					},
					error: function(){alert('Error ');}
				 }) 
	
	} 
	
	function getpendantresult(){
			$.facebox('<div style="width:200px; text-align:center;"><img src="'+base_url+'images/loading.gif">Please wait...</div>');
			$.ajax({
                 type: "POST",
                 url:base_url+'jewelry/getpendantresult',
                 success: function(response) { 
				 	$.facebox.close();
                   $('#pendantresules').html(response);
                },
				error: function(){alert('Error ');}
             }) 
	}
	
	function viewpendantdetails(id, style){
		//alert(style);
		urllink = base_url+'jewelry/pendantdetailsajax/'+id+'/'+style;
	
		$.ajax({
					 type: "POST",
					 url:urllink,
					 success: function(response) {
						$.facebox('<div style="width: 530px">' + response + '</div>');
					},
					error: function(){alert('Error ');}
				 }) 
	}
	
	function getpendantsettingsresult(){
		$.facebox('<div style="width:200px; text-align:center;"><img src="'+base_url+'images/loading.gif">Please wait...</div>');
			$.ajax({
                 type: "POST",
                 url:base_url+'jewelry/getpendantsettingsresult',
                 success: function(response) { 
				 	$.facebox.close();
                   $('#pendantresules').html(response);
                },
				error: function(){alert('Error ');}
             }) 
	}
	
	
	
	function getpendantsettings(fid){		
		$('#pendantresules').html('<div style="margin: 20px 0px 0px 220px; "><img src="'+base_url+'images/loading.gif"></div>');	 
		 var isPlatinum, isYellowgold, isWhitegold, isSolitaire, isThreestone, isWhitegd18k, isYellowgd18k, prRange;
		 
		 //addSelectClass('threestonechk');
		 //addSelectClass('solitirechk');
		 
		 if($('#'+fid).hasClass('selectedLink')) {
			 $('#'+fid).removeClass('selectedLink');
		 } else {
			 $('#'+fid).addClass('selectedLink');
		 }
		 
		 isPlatinum 	=  $('#platinumchk').attr("checked") ? 'platinum' : 'notplatinum' ;
		 isYellowgold 	=  $('#yelloegoldchk').attr("checked") ? 'yellowgold' : 'notyellowgold' ;
		 isWhitegold 	=  $('#whitegoldchk').attr("checked") ? 'whitegold' : 'notwhitegold' ;
		 isThreestone 	=  ( ( $('#threestonechk').attr("checked") || $('#threestonechk').hasClass('selectedLink') ) ? 'threestone' : 'notthreestone' );
		 isSolitaire 	=  ( ( $('#solitirechk').attr("checked") || $('#solitirechk').hasClass('selectedLink')) ? 'solitaire' : 'notsolitaire' );		 
		 isWhitegd18k 	=  ( ( $('#whitegold_18').attr("checked") ) ? '18kwhite' : 'no18kwhite' );
		 isYellowgd18k 	=  ( ( $('#yellowgold_18').attr("checked") ) ? '18kyellow' : 'no18kyellow' );
		 prRange 		=  $('#price_range').val();
		 
		 urllink = base_url+'jewelry/getpendantsettingsresult/'+isPlatinum+'/'+isYellowgold+'/'+isWhitegold+'/'+isSolitaire+'/'+isThreestone+'/'+isWhitegd18k+'/'+isYellowgd18k+'/'+prRange;
	     $.ajax({
                 type: "POST",
                 url:encodeURI(urllink),
                 success: function(response) {
                   $('#pendantresules').html(response);
                },
				error: function(){alert('Error ');}
             })
	}
	
	function addSelectClass(fid) {
		var gid = $(this).attr("id");
		
		if($('#'+fid).hasClass('selectedLink')) {
			 $('#'+fid).removeClass('selectedLink');
		 } else {
			 $('#'+fid).addClass('selectedLink');
		 }
	}
	function selectsettingsid(id){
			$('#hid').val(id);
	}
	
	function addtocart(addoption,lot,sidestone1,sidestone2,settingsid,price,dsize,rgmetal,imgurl,chsize){
		var chsize_value,ch_size,redirect_link;		
		ch_size = $('#chain_field').val();
		chsize_value = ( chsize == '' ? chsize : ch_size );
		// Send values as POST fields instead of URL segments. A setting image is
		// a full URL; putting it in the route split its slashes into extra
		// parameters and could save "https:" as the selected ring id.
		redirect_link = base_url+'cart/addtocart';
		var cartData = {
			addoption: addoption,
			lot: lot,
			sidestone1: sidestone1,
			sidestone2: sidestone2,
			settingsid: settingsid,
			price: price,
			dsize: dsize,
			rgmetal: rgmetal,
			imgurl: imgurl,
			chsize: chsize_value
		};
		//alert(redirect_link);
		
			$.ajax({
                 type: "POST",
                 url:redirect_link,
				 data:cartData,
				
                 success: function(response) { 
				 	if(addoption === 'toearring' || addoption === 'addpendantsetings') {
						window.location.href = base_url+'shoppingbasket/mybasket';
					} else {
						 $.facebox(response);
                                                 window.location.href = base_url+'shoppingbasket/mybasket';
					}
                },
				error: function(xhr){
					var message = xhr && xhr.status === 400 && xhr.responseText
						? xhr.responseText.replace(/<[^>]*>/g, '').trim()
						: 'Could not add this ring to the cart. Please try again.';
					alert(message);
				}
             }) 	
	}
	
	
	function updatecart(cartid,price,ctrname){
		var qty;
		qty = $('#'+cartid).val(); 
			$.ajax({
                 type: "POST",
                 url:base_url+'cart/updatecart/'+cartid+'/'+price+'/'+qty,
                 success: function(response) { 
                    $.facebox(response);
					getcarthtml(ctrname);
					location.reload();
					//$('#frmshoppingcart').reload();
                },
				error: function(){alert('Error ');}
             });	
	}
	///// onclick submit form
	function submitsh_cart() {
		 document.getElementById('frmshoppingcart').submit();	
	}
	function deletcartitembyid(cartid, ctrname){			
			$.ajax({
                 type: "POST",
                 url:base_url+'cart/deletecart/'+cartid,
                 success: function(response) { 
                    $.facebox(response);
					getcarthtml(ctrname);
					location.reload();
					//$('#frmshoppingcart').reload();
                },
				error: function(){alert('Error ');}
             })
	}
	
	 
	function getcarthtml(maincontr){
	
		$('#carthtml').html('<div style="margin: 20px 0px 0px 200px; "><img src="'+base_url+'images/loading.gif"></div>');
		var resp_url = base_url+maincontr+'/mybasket/true';
		
		$.ajax({
                 type: "POST",
                 url:resp_url,
                 success: function(response) {
                   $('#carthtml').html(response);
                }
				//error: function(){alert('Error ');}
             });
		
	}
	
	function clearreceiverdetails(){
		$('#rcvname').val('');
		//$('#rcvlname').val('');
		$('#rcvcompany').val('');
		$('#rcvaddress1').val('');
		$('#rcvaddress2').val('');
		$('#rcvcity').val('');
		$('#rcvcountry').val('');
		$('#rcvpostcode').val('');
		$('#rcvcountry').val('');
		$('#rcvphonecode').val('');
		$('#rcvphone').val('');
		$('#rcvextension').val('');
		
	}
	
	 function getweddingrings(section, metal, sortby){
		 //alert(metal);
		 $('#menringsresult').html('<div style="margin: 20px 0px 0px 220px; "><img src="'+base_url+'images/loading.gif"></div>'); 
		 
		 urllink = base_url+'jewelry/getweddingringsresult/'+section+'/'+metal+'/'+sortby;
	     $.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
                   $('#menringsresult').html(response);
                },
				error: function(){alert('Error ');}
             })
		 
	 }
	
	
	
	function writebigimg(angle, imgsrc){
		 $('#flashanimation').html('<div><img src="'+imgsrc +'" alt="" style="margin: 5px;width:300px;height:250px;border:1px solid #0B81A5;"></div>');
		  $('#smallflash').show();
		  $('#flashanimation').show();
		  $('#bigflash').hide();	
		  $('#toggleflash').val('Close(X)');
		  $('#detailcontainer').css('width','400px'); 
		}
		
	function writebigimg2(angle, imgsrc){
	 $.facebox('<div><img src="'+ imgsrc +'" alt="" style="margin: 5px auto; border:1px solid #0B81A5;"></div>');
	  
	}	
	
	function showbigflash(){
		$.facebox('<div id="bigflash"></div>');
		writeswf(2);
		
	}
	
	function loadshoppingbasket(){
		urllink = base_url+'shoppingbasket/mybasket';
	     $.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
                  
                },
				error: function(){alert('Error ');}
             })
	}
	
 	
	function setcollection(){
		sectionname = $('#section').val();
		collection = $('#collection'); 
		 
		switch(sectionname){
			case 'Earrings': 
			        optionstr = '<option value="DiamondStud">Diamond Stud Earrings</option> ' +
					            '<option value="BuildEarring">Build Your Own Earrings</option> ';
					collection.children().remove();
					collection.append(optionstr);
					
					$('#pearllength').show();
					$('#pearlmm').show();
					$('#semi').show();
					$('#sidediv').show();
				break;
			case 'EngagementRings':
					optionstr = '<option value="Milano Collection">Milano Collection</option> ';
					           
					collection.children().remove();
					collection.append(optionstr);
 
					$('#pearllength').hide();
					$('#pearlmm').hide();
					$('#semi').hide();
					$('#sidediv').hide();
					
					$('#pearl_length').val('');					
					$('#pearl_mm').val('');					
					$('#semi_mounted').val('');					
					$('#side').val('');
				break;
			case 'Jewelry':
					optionstr = '<option value="MensWeddingRing">Men\'s Wedding Rings</option> ' +
					            '<option value="WomensWeddingRing">Women\'s Wedding Rings</option> ' +
								'<option value="WomensAnniversaryRing">Women\'s Anniversary Rings</option>';
					collection.children().remove();
					collection.append(optionstr);
					
					$('#pearllength').show();
					$('#pearlmm').show();
					$('#semi').show();
					$('#sidediv').show();
				break;
			case 'Pendants':
					optionstr = '<option value="BuildPendant">Build your own Pendants</option> ';
					collection.children().remove();
					collection.append(optionstr);
					
					$('#pearllength').show();
					$('#pearlmm').show();
					$('#semi').show();
					$('#sidediv').show();
				break;
			 
			default:
				collection.children().remove();
				collection.append('<option value="">Select Collection</option>');
				$('#pearllength').show();
				$('#pearlmm').show();
				$('#semi').show();
				$('#sidediv').show();
				break;
		}
		
	}
	
	
	function setringtype(){
		collection = $('#collection').val();
		section = $('#section').val();
		type = $('#ringtype');
		
		
		if(section == 'Jewelry'){ 
		
			switch (collection){
				case 'WomensAnniversaryRing':
					optionstr = '<option vlaue="Channel">Channel</option>' +
								'<option vlaue="HalfWayArround">Half Way Arround</option>'
					$('#typediv').show();				
					type.children().remove();
					type.append(optionstr);
					
					$('#shapediv').show();
					$('#caratdiv').show();
					$('#totalcaratdiv').show();
					$('#diamondcountdiv').show();
					$('#diamondsizediv').show();
					$('#pearllength').show();
					$('#semi').show();
					$('#sidediv').show();
					
					$('#pearlmmlabel').html('Pearl mm:');
					break;
				case 'MensWeddingRing':
				case 'WomensWeddingRing':
					$('#shapediv').hide();
					$('#caratdiv').hide();
					$('#totalcaratdiv').hide();
					$('#diamondcountdiv').hide();
					$('#diamondsizediv').hide();
					$('#pearllength').hide();
					$('#semi').hide();
					$('#sidediv').hide();
					
					$('#pearlmmlabel').html('Width:');
					break;
				case '':
				default:
					type.val('');
					$('#typediv').hide();
					
					$('#shapediv').show();
					$('#caratdiv').show();
					$('#totalcaratdiv').show();
					$('#diamondcountdiv').show();
					$('#diamondsizediv').show();
					$('#pearllength').show();
					$('#semi').show();
					$('#sidediv').show();
					
					$('#pearlmmlabel').html('Pearl mm:');
					break;
			}
		}
		
	}
	
	function setDiamondToCompare(sval){
		urllink = base_url+'site/setValueInStringInSession/svar_lot/'+ sval;
		$.ajax({
					 type: "POST",
					 url:urllink,
					 success: function(response) {
					   
					},
					error: function(){alert('Error ');}
				 }) 
	}
	
	
	
	
	
	
	
	
	
