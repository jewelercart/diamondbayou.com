// JavaScript Documentvar globalsortname = null; 
/*$(document).ready(function() {
		viewPendantDiamondDetail(decodeURI(sort_dmid),'','false', '')	
	});*/
	
function couplemodifyresult(var1,val1,var2,val2) {
$("#slideblocker").show();
	urllink = base_url+'site/setsession/'+var1+'/'+ val1;
	$.post(urllink,function(data){
		urllink = base_url+'site/setsession/'+var2+'/'+ val2;
		$.post(urllink,function(data){
			couplesearchdiamonds();
		});
	});
}
$(document).ready(function() {
    $("input[name=qgold_watches]").click(function() {
        var idlist = $("input[name=qgold_watches]:checked").map(
     function () {return this.value;}).get().join("_ids_");
     
        var urlink = base_url + 'watches/watches_listings/' + idlist;  //// get the list of watches accroding to the category ids
     $('#watch_listings').html('<div style="margin: 0px auto; "><img src="'+base_url+'images/loading.gif"></div>');
     
     $.ajax({
            type: "POST",
            url: decodeURI(urlink),
            success: function(response) {
                     $("#watch_listings").html(response);
           },
                     error: function(){alert('Error ');}
        });     
    });
});

//// on click submit form
function addToCartSubmitForm(pageURL) {
    document.getElementById('form1').action = pageURL;
    document.getElementById('form1').submit();
}
//// on change action in drop down
function getOptionLink(urlink) {
    windlow.location = urlink;
}
function slidersearchdiamondslist(){
	 
    $("#searchresult").html('&nbsp;');	 
     setTimeout($("#searchresult").flexReload(), 4000);
}

function viewDiamondDtBlock() {
    $('#diamond_more_detail').show();
    $('.view_more_detail').hide();
}
function printBlock(el){
	var restorepage = document.body.innerHTML;
	var printcontent = document.getElementById(el).innerHTML;
	document.body.innerHTML = printcontent;
	window.print();
	document.body.innerHTML = restorepage;
}
function submitPostForm(formid) {
    
    document.getElementById(formid).submit();
}
function rdLink(id) {
	//window.document.location.href=this.options[this.selectedIndex].value;	
	window.document.location.href=document.getElementById(id).value;
}
///// set function to show diamond detail
	function viewPendantDiamondDetail(contr,lot,addOption,setting_id,lot2) {
		var urllink, urlink;
		urlink = base_url+contr+'/viewPendantsDiamondDetail/'+lot+'/'+addOption+'/'+setting_id+'/'+lot2;
		urllink = encodeURI(urlink);
		
		$("#defaults_button").css("display", "none");
		$("#vdiamond_detail").html('<div class="loading_text">Loading.....</div>');
		
		$.ajax({
                 type: "POST",
                 url: decodeURI(urllink),
                 success: function(response) {
					$("#vdiamond_detail").html(response);
    				//$.facebox('<div >' + response + '</div>');
                },
				error: function(){alert('Error ');}
             });
	}
	function closeDetail() {
		$("#vdiamond_detail").html('');
		$("#defaults_button").show();
	}
	///// set chain value
	function setChainSize(id) {
		$('#chain_field').val(id);
		$('.chain_rowst').html(id + ' in Chain Size');
		$('#chainRow').hide();
	}
	//// show chain size row
	function showChainRow() {
		$('.chain_rowst').html('Chain Length');
		$('#chainRow').show();	
		$('#chain_field').val('');	
	}
	//// show chain size row
	function showRingMetal(metal) {
		$('.chain_rowst').html(metal);
		$('#chainRow').show();	
		$('#chain_field').val('');	
	}
	///// set ring value
	function setRingSize(id) {
		$('#chain_field').val(id);
		$('.chain_rowst').html(id + ' in Ring Size');
		$('#ringRow,#ringRow2').hide();
	}
	//// show ring size row
	function showRingRow() {
		$('.chain_rowst').html('US Ring Sizes');
		$('#ringRow,#ringRow2').show();	
		$('#chain_field').val('');	
	}
function couplesearchdiamonds(){
	 $("#searchresult").html('&nbsp;');
	 /*if (!globalsortname){globalsortname = "price"};
	 $("#searchresult").flexOptions({sortname:globalsortname,sortorder:"asc"});
	 $(".hDivBox th").removeClass("sorted");
	 $(".hDivBox th div").removeClass("sasc");
	 $(".hDivBox th[@abbr='"+globalsortname+"']").addClass("sorted").find("div").addClass("sasc");*/
	 $("#searchresult").flexReload(); 
}
function searchdiamonds(){
	$("#searchresult").html('&nbsp;');
	$("#searchresult").flexReload();
}
function setShapeValue(sid) {
        
    $('#'+sid).toggleClass('active_shape');
    var shapeid, shape_value;
    shape_value = '';

    $('.diamond_shapes li').each(function() { 
        shapeid = $(this).attr('id');

        if( $('#'+shapeid).hasClass('active_shape') ) {
            shape_value += shapeid + '_';
        }
    });

    setsession('shape' , shape_value);
    couplesearchdiamonds();
}
//// set cut secction value
/// keyid: box value like cut I, VG, etc, outer_class: main block class name, active_class: active class name, sess_filed: session variable name
function setRectangleBox(keyid, outer_class, active_class, sess_field) {
    
    $('#'+keyid).toggleClass(active_class);
    var rectid, box_value;
    box_value = '';

    $('.'+outer_class+' div').each(function() { 
        rectid = $(this).attr('id');

        if( $('#'+rectid).hasClass(active_class) ) {
            box_value += rectid + '_';
        }
    });
    
    setsession(sess_field , box_value);
    //alert( box_value );
    couplesearchdiamonds();
}

function showAdvancedSearch() {
    $('#standard_ic').removeClass('activelink');
    $('#advanced_ic').addClass('activelink');
    $('#advanced_search').show();
}    
function showStandardSearch() {
    $('#standard_ic').addClass('activelink');
    $('#advanced_ic').removeClass('activelink');
    $('#advanced_search').hide();
}     
function setShapeInCenterStone(id) {
	if($('#'+id).parent().hasClass('activeShape')) {
		$('#'+id).parent().removeClass('activeShape');
		$('#'+id).parent().addClass('currShape');
	} else {
		$('#'+id).parent().addClass('activeShape');
		$('#'+id).parent().removeClass('currShape');
	}
	///// perform action
	var shape = '';
	if($('#B_sh').parent().hasClass('activeShape')) shape += 'B_';
	if($('#H_sh').parent().hasClass('activeShape')) shape += 'H_';
	if($('#E_sh').parent().hasClass('activeShape')) shape += 'E_';	
	if($('#PR_sh').parent().hasClass('activeShape')) shape += 'PR_';
	if($('#R_sh').parent().hasClass('activeShape')) shape += 'R_';
	if($('#O_sh').parent().hasClass('activeShape')) shape += 'O_';
	if($('#M_sh').parent().hasClass('activeShape')) shape += 'M_';
	if($('#AS_sh').parent().hasClass('activeShape')) shape += 'AS_';
	if($('#P_sh').parent().hasClass('activeShape')) shape += 'P_';
	if($('#C_sh').parent().hasClass('activeShape')) shape += 'C_';
	
	setsession('shape' , shape);
}
function postComents() {
	$('#postcoment_form').show();
	$('#vcomments_list').hide();
}
//// empty compare list
function emptyCompareList() {
	urllink = base_url+'diamonds/emptyCompareList/';
	
	$.ajax({
			 type: "POST",
			 url:urllink,
			 success: function(response) {
				 $('#comprForm').submit();
			},
			error: function(){alert('Error ');}
          });
		   
		return false;
}
//// list down the diamonds for comparison
function listComparedDimaond(lot_id){
	urllink = base_url+'diamonds/listComparedDimaond/'+lot_id;
	/*$.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
				   $('#diamondList').submit();					    
                  $('#comparedResult').html(response);
                },
				error: function(){alert('Error ');}
             }) */
			 var form = document.diamondList;

		var dataString = $(form).serialize();
		$('#comparedResult').html('<div style="margin: 0px auto; "><img src="'+base_url+'images/loading.gif"></div>');
		
		$.ajax({
			type:'POST',
			url:urllink,
			data: dataString,
			success: function(data){
				$('#comparedResult').html(data);
		
		
			}
		});
		return false;
}
function modifyresult(svar , sval){
	urllink = base_url+'site/setsession/'+svar+'/'+ sval;
	//alert(' @: '+urllink);
	$.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
                   searchdiamonds();
                },
				error: function(){alert('Error ');}
             }) 
}
function pagPrint() {
    window.print();
}
///// simple tabs
function setDiamondTabs(divID,sr) {
	var ar = new Array('diamondDetail','similarDiamod','diamondPolicies');
	var tb = new Array('dmdetail','smdiamond','dmpolicies');
	var j=1;
	for(var i=0; i < 3; i++) {
		if(ar[i] === divID) {
			$('#'+divID).show();
			$('#'+sr).addClass('activeBg');
		} else {
			$('#'+ar[i]).hide();
			$('#'+tb[i]).removeClass('activeBg');
		}
		//if(j === sr) {
//			$('#'+sr).addClass('activeBg');
//		} else {
//			$('#'+sr).removeClass('activeBg');
//		}
		j++;
	}
}
function setsession(svar , sval){
	urllink = base_url+'site/setsession/'+svar+'/'+ sval;
	$.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
                },
				error: function(){ 
				}
             }) 
}
//// 
function changeEaringSetting(id_value) {
	//var metaList = '';
	var platin, whgold, ylgold,rdsh,prsh,rg_showall,rg_499,rg_999,rg_1999,rg_2999,rg_3000,urllink,shape_valu,setmetal;
	
	checkSelectedClass(id_value);
	
	platin = ($('#platinum').parent().hasClass('metalList') ? 'platinum' : 'false' );
	whgold = ($('#whitegold').parent().hasClass('metalList') ? '18kwhitegold' : 'false' );
	ylgold = ($('#yellowgold').parent().hasClass('metalList') ? '18kyellowgold' : 'false' );
	
	rdsh = ($('#rdShape').parent().hasClass('metalList') ? 'B' : 'false' );
	prsh = ($('#prShape').parent().hasClass('metalList') ? 'PR' : 'false' );
	shape_valu = ($('#pear').parent().hasClass('metalList') ? '_Pear' : 'false' );
	shape_valu += ($('#oval').parent().hasClass('metalList') ? '_Oval' : 'false' );
	shape_valu += ($('#marquise').parent().hasClass('metalList') ? '_Marquise' : 'false' );
	shape_valu += ($('#heart').parent().hasClass('metalList') ? '_Heart' : 'false' );
	shape_valu += ($('#emerald').parent().hasClass('metalList') ? '_Emerald' : 'false' );
	shape_valu += ($('#trillion').parent().hasClass('metalList') ? '_Trillion' : 'false' );
	shape_valu += ($('#rdShape').parent().hasClass('metalList') ? '_Round' : 'false' );
	shape_valu += ($('#prShape').parent().hasClass('metalList') ? '_Princess' : 'false' );
	
	//// set metals values 
	setmetal = ($('#platinum').parent().hasClass('metalList') ? '_PLAT' : 'false' );
	setmetal += ($('#PDIUM').parent().hasClass('metalList') ? '_PDIUM' : 'false' );
	setmetal += ($('#14KG').parent().hasClass('metalList') ? '_14KG' : 'false' );
	setmetal += ($('#14KP').parent().hasClass('metalList') ? '_14KP' : 'false' );
	setmetal += ($('#14KW').parent().hasClass('metalList') ? '_14KW' : 'false' );
	setmetal += ($('#14KY').parent().hasClass('metalList') ? '_14KY' : 'false' );
	setmetal += ($('#18KG').parent().hasClass('metalList') ? '_18KG' : 'false' );
	setmetal += ($('#18KP').parent().hasClass('18KP') ? '_18KP' : 'false' );
	setmetal += ($('#whitegold').parent().hasClass('metalList') ? '_18KW' : 'false' );
	setmetal += ($('#yellowgold').parent().hasClass('metalList') ? '_18KY' : 'false' );
	
	
	///////////////
	rg_showall = ($('#range_showall').parent().hasClass('metalList') ? 'show_all' : 'false' );
	rg_499     = ($('#range_499').parent().hasClass('metalList') ? '0-499' : 'false' );
	rg_999  = ($('#range_999').parent().hasClass('metalList') ? '500-999' : 'false' );
	rg_1999 = ($('#range_1999').parent().hasClass('metalList') ? '1000-1999' : 'false' );
	rg_2999 = ($('#range_2999').parent().hasClass('metalList') ? '2000-2999' : 'false' );
	rg_3000 = ($('#range_3000').parent().hasClass('metalList') ? '3000' : 'false' );
	
	urllink = base_url+'jewelry/setEaringStyles/'+platin+'/'+whgold+'/'+ylgold+'/'+rdsh+'/'+prsh+'/'+rg_showall+'/'+rg_499+'/'+rg_999+'/'+rg_1999+'/'+rg_2999+'/'+rg_3000+'/'+shape_valu+'/'+setmetal;
	
	$('#earingresult').html('<div style="margin: 0px auto; "><img src="'+base_url+'images/loading.gif"></div>');
	
	$.ajax({
                 type: "POST",
                 url:urllink,
				 
                 success: function(response) {
					     $('#earingresult').html(response);
                },
				error: function(){alert('Error ');}
             })
	
}
function checkSelectedClass(id) {
	if($('#'+id).parent().hasClass('metalList')) {
		$('#'+id).parent().removeClass('metalList');
		$('#'+id).parent().addClass('blankCheckbox');
	} else {
		$('#'+id).parent().addClass('metalList');
		$('#'+id).parent().removeClass('blankCheckbox');
	}
}
////// slide down menu
/*jQuery time*/
$(document).ready(function(){
	$("#accordian h3").click(function(){
		//slide up all the link lists
		$("#accordian ul ul").slideUp();
		//slide down the link list below the h3 clicked - only if its closed
		if(!$(this).next().is(":visible"))
		{
			$(this).next().slideDown();
		}
	})
})
////
function Z(){
	 $("#searchresult").html('&nbsp;');
	 $("#searchresult").flexReload(); 
}
function toggleopacity(e, flxgrid){
	var shape = '';
	if($('#SG_icon').parent().hasClass('selected')||$('#SG').is(':checked')) shape += 'SG_';
	if($('#SL_icon').parent().hasClass('selected')||$('#SL').is(':checked')) shape += 'SL_';
	if($('#RD_icon').parent().hasClass('selected')||$('#B').is(':checked')) shape += 'B_';	
	if($('#RA_icon').parent().hasClass('selected')||$('#R').is(':checked')) shape += 'R_';
	if($('#PR_icon').parent().hasClass('selected')||$('#PR').is(':checked')) shape += 'PR_';
	if($('#CU_icon').parent().hasClass('selected')||$('#C').is(':checked')) shape += 'C_';
	if($('#AS_icon').parent().hasClass('selected')||$('#AS').is(':checked')) shape += 'AS_';
	if($('#HS_icon').parent().hasClass('selected')||$('#H').is(':checked')) shape += 'H_';
	if($('#EC_icon').parent().hasClass('selected')||$('#E').is(':checked')) shape += 'E_';
	if($('#MQ_icon').parent().hasClass('selected')||$('#M').is(':checked')) shape += 'M_';
	if($('#OV_icon').parent().hasClass('selected')||$('#O').is(':checked')) shape += 'O_';
	if($('#PS_icon').parent().hasClass('selected')||$('#P').is(':checked')) shape += 'P_';
	
	if(flxgrid){
		modifyresult('shape' , shape); 
		if(shape == 'B_'){ 
			$("#searchresult").flexToggleCol(6,false);
		}
		else $("#searchresult").flexToggleCol(6,true);		
	}
	else {
		setsession('shape' , shape);
	}
}
           
function viewThreestoneRingsDetails(stockno,centerid,sidestone1,sidestoen2){
	urllink = base_url+'site/threestoneringdetails/'+stockno+'/'+centerid+'/'+sidestone1+'/'+sidestoen2;
	
	$.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
    				//$.facebox('<div style="width: 700px">' + response + '</div>');
					$.facebox('<div >' + response + '</div>');
                },
				error: function(){alert('Error ');}
             }) 
	
}
function viewChart(lot)
{
	urllink = base_url+'diamonds/viewchart/'+ lot;
	$.ajax({
                 type: "POST",
                 url:urllink,
				 
                 success: function(response) {
					    $.facebox('<div style="width: 880px">' + response + '</div>');
                },
				error: function(){alert('Error ');}
             }) 
	// $.facebox('<div style="width: 500px"><img src="'+ response +'" width="500" /></div>');
		
}
function viewDiamondDetails(id ,addoption,settingsid,id2){
	urllink = base_url+'diamonds/diamonddetailsajax/'+id+'/'+addoption+'/'+settingsid;
	
	if(addoption == 'toearring'){		
		urllink = base_url+'jewelry/earringdiamondsajax/'+id+'/'+id2+'/'+settingsid+'/'+addoption;		
	}
	
	$.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
                 	$.facebox('<div style="width: 850px">' + response + '</div>');
                },
				error: function(){alert('Error ');}
             }) 
	
}
//// redirect page
function rdPage(url) {
	window.location = url;	
}
function viewSidestoneDetails(sidestone1id,sidestone2id,addoption,centerlot,pendentsettingsid){ 
	
	urllink = base_url+'diamonds/sidestonedetailsajax/'+sidestone1id+'/'+sidestone2id+'/'+addoption+'/'+centerlot+'/'+pendentsettingsid;
//	alert(urllink);
	$.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
                 	$.facebox('<div style="width: 530px">' + response + '</div>');
                },
				error: function(){alert('Error ');}
             }) 
	
}
function viewRingsDetails(stockid,lot){
	urllink = base_url+'site/ringdetails/'+stockid+'/false/'+lot;
	
	$.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
    				$.facebox('<div >' + response + '</div>');
                },
				error: function(){alert('Error ');}
             }) 
}
function viewproductDetails(categoryid,lot){
	urllink = base_url+'site/productdetails/'+categoryid+'/false/'+lot;
	
	$.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
    				$.facebox('<div >' + response + '</div>');
                },
				error: function(){alert('Error ');}
             }) 
}
function viewproductDetails2(categoryid,lot){
	urllink = base_url+'site/productdetails/'+categoryid+'/false/'+lot;
	
//alert(urllink);
	$.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
//alert (response);
    				$.facebox('<div >' + response + '</div>');
                },
				error: function(){alert('Error ');}
             }) 
}
function viewearringdiamonddetails(id){
	urllink = base_url+'jewelry/earringdiamondsajax/'+id;
	
	$.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
    				$.facebox('<div style="width: 520px">' + response + '</div>');
                },
				error: function(){alert('Error ');}
             }) 
}
function changeslider(sobj, v , i){
	 $('#'+sobj).slider( "moveTo", v, i)
}
function checkMinMaxPrice(e,e2, minvalue, maxvalue, minormax){
	id=e.id;
	if(minormax == 'min'){
		if((parseFloat($('#'+id).val()) < 0) || (parseFloat($('#'+id).val()) > parseFloat($('#'+e2).val()))) {
			$('#'+id).val(0);
			setsession('searchminprice' , 0);
			
		}
		else{
			setsession('searchminprice' , e.value);
		}
	}
	if(minormax == 'max'){
		if(parseFloat($('#'+id).val()) > 1000000 || parseFloat($('#'+id).val()) < parseFloat($('#'+e2).val())) {
			$('#'+id).val(1000000);
			setsession('searchmaxprice' , 1000000);
		}
		else{
			setsession('searchmaxprice' , e.value);
		}
	}
	
	
}
function showhide(e, isShow){
	
	if(isShow == 'true'){
		$('#'+e).show();
		$('#expand').hide();
		$('#minimize').show();
	}
	if(isShow == 'false'){
		$('#'+e).hide();
		$('#expand').show();
		$('#minimize').hide();
	}
	
}
function showhiderow(obj,e,svar, svalmin, svalmax, colid){	
             
	if(document.getElementById(obj).checked == true){
		$('#'+e).show();	
		$("#searchresult").flexToggleCol(colid,true);
		$(".flexigrid").width($(".flexigrid").width() + 40);
		$(".flexigrid .bDiv").height($(".flexigrid .bDiv").height() + 70);
		$(".flexigrid .nDiv").height($(".flexigrid .nDiv").height() + 70);
		$(".flexigrid .hGrip").height($(".flexigrid .hGrip").height() + 70);
		  
	}
	else{
		$('#'+e).hide();
		modifyresult(svar+'min',svalmin);
		modifyresult(svar+'max',svalmax);
		$("#searchresult").flexToggleCol(colid,false);
		$(".flexigrid").width($(".flexigrid").width() - 40);
		$(".flexigrid .bDiv").height($(".flexigrid .bDiv").height() - 70);
		$(".flexigrid .nDiv").height($(".flexigrid .nDiv").height() - 70);
		$(".flexigrid .hGrip").height($(".flexigrid .hGrip").height() - 70);
	} 
}
function showlist(event){
	$('#add_diamond_list').show();	
}
function hidelist(event){
	$('#add_diamond_list').hide();
}
$(function(){
	$('#adddiamond').hover(showlist,hidelist);
});
function showhide1(e, isShow,ex,min){
	if(isShow == 'true'){
		$('#'+e).show();
		$('#'+ex).hide();
		$('#'+min).show();
	}
	if(isShow == 'false'){
		$('#'+e).hide();
		$('#'+ex).show();
		$('#'+min).hide();
	}
}
function showdescription(e, isShow,per1,ex,min){
	
	if(isShow == 'true'){
		$('#'+e).show();
		$('#'+ex).hide();
		$('#'+per1).hide();
		$('#'+min).show();
	}
	if(isShow == 'false'){
		$('#'+e).hide();
		$('#'+ex).show();
		$('#'+per1).show();
		$('#'+min).hide();
	}
}
 
	function getdiamondlot(lot){
		alert('ndlkdsflkds');
		return lot;
	}
	
	function getringresults(page , rp, orderby){
		
		 lot = $('#hlot').val()
		 //alert(lot);
		 $('#searchresult').html('<div style="margin: 200px 0px 0px 300px; "><img src="'+base_url+'images/loading.gif"></div>');
		 var isPave,Solitaire,Sidestone,platinum,gold,whitegold,minprice,maxprice,isMrkt,isErd,isVatche,isDaussi,isAntique,isThreestone,isHalo,isMatching,isAnniversary, uc;
		 ///// unique collections vairbale
		 var clasic,slidStone,vintag,halo,thSton,bridl,solitar,antiqu,colorSt,fanc,semiAmt,enGraved,petite,cateID,stAr,signat_sett,othr_design,styleField,suprt_anyshape;
		 
		 
		 Sidestone 	=   $('#sidestoneschk').attr("checked") ? 'sidestones' : 'notsidestone';
		 platinum 	=  $('#patinumchk').attr("checked") ? 'platinum' : 'notplatinum';
		 gold 		=  $('#goldchk').attr("checked") ? 'gold' : 'notgold'; 
		 whitegold 	=  $('#whitegoldchk').attr("checked") ? 'whitegold' : 'notwhitegold';
		 signat_sett =  $('#signat_seting').attr("checked") ? 'signat_seting' : 'false';
		 suprt_anyshape =  $('#suport_anyshape').attr("checked") ? 'sanyshape' : 'false';
		 othr_design =  $('#other_designer').attr("checked") ? 'other_designer' : 'false';
		 signatr_sett = ( othr_design != 'false' ? '' :  signat_sett);
		 minprice 	= $('#pricerange1').val();
		 maxprice 	= $('#pricerange2').val();
		 dshape 	= $('#ringshape').val();
		 
		 isMrkt 	= $('#marktchk').attr("checked") ? 'marktcollection' : 'notmarktcollection'; 
		 isErd 		= $('#erdchk').attr("checked") ? 'erdcollection' : 'noterdcollection'; 
		 isVatche 	= $('#vatchechk').attr("checked") ? 'vatchecollection' : 'notvatchecollection'; 
		 isDaussi 	= $('#daussichk').attr("checked") ? 'daussicollection' : 'notdaussicollection'; 
		 isAntique 	= $('#antiquechk').attr("checked") ? 'antiquecollection' : 'notantiquecollection'; 
		 
		 isPave 	=  $('#pavsechk').attr("checked") ? 49 : 'notpave' ;
		 Solitaire 	=  $('#solitairechk').attr("checked") ? 52 : 'notsolitire';
		 isThreestone = $('#threestonechk').attr("checked") ? 56 : 'notthreestone'; 
		 isHalo 	  = $('#halochk').attr("checked") ? 40 : 'nothalo';
		 styleField = $('[name=styles_option]:checked').val();
		 
		 isMatching   = $('#mathingchk').attr("checked") ? 'matching' : 'notmatching'; 
		 isAnniversary = $('#anniversarychk').attr("checked") ? 'anniversary' : 'notanniversary'; 
		 isWeddingband = $('#weddingbandchk').attr("checked") ? 'weddingband' : 'notweddingband';
		 uc = $('#markUnchk').attr("checked");
		 zk = $('#marktchk').attr("checked");
		 
		 ///// unique collections fields
		 clasic 	= $('#classick').attr("checked") ? '171' : '';
		 slidStone  = $('#sidestck').attr("checked") ? 'Engagement_Rings/18' : '';
		 halo 		= $('#halock').attr("checked") ? 'Engagement_Rings' : '';
		 thSton 	= $('#thstoneck').attr("checked") ? '69' : '';
		 bridl 		= $('#bridalck').attr("checked") ? 'Bridal_Ring' : '';
		 solitar 	= $('#solitairck').attr("checked") ? '10' : '';
		 antiqu 	= $('#antiquck').attr("checked") ? '213' : '';
		 colorSt 	= $('#colorstck').attr("checked") ? '264' : '';
		 fanc 		= $('#fancyck').attr("checked") ? '247' : '';
		 semiAmt 	= $('#semimountck').attr("checked") ? '200' : '';
		 enGraved 	= $('#engragck').attr("checked") ? '226' : '';
		 petite 	= $('#petite').attr("checked") ? '223' : '';
		 //SELECT * FROM `dev_us_catagories` WHERE `pid` IN ('171', '213', '69', '10', '264', '199', '200', '226', '223')
		 stAr = cleanArray( [clasic,slidStone,halo,thSton,bridl,solitar,antiqu,colorSt,fanc,semiAmt,enGraved,petite] );
		 
		 //////////////////
		 	 
		 if(uc && !zk) {
			 cateID = ( stAr != 0 ? stAr : '' );
			 //urllink = base_url+'jewelleries/engagementQuality/Engagement_Rings/0/uniquprod/?cateID='+cateID;
			 urllink = base_url+'jewelleries/getUniquProductList/?cateID='+cateID+'&classic='+clasic+'&thre_stone='+thSton+'&solitair='+solitar+'&color_st='+colorSt+'&fancy='+fanc+'&semi_amt='+semiAmt+'&engraved='+enGraved+'&petite='+petite+'&slide_stone='+slidStone+'&hallo='+halo+'&bridal='+bridl+'&antique='+antiqu;
			 
		 } else {
			 urllink = base_url+'engagement/getringresults/'+isPave+'/'+styleField+'/'+Sidestone+'/'+platinum+'/'+gold+'/'+whitegold+'/'+isAnniversary+'/'+isWeddingband+'/'+minprice+'/'+maxprice+ '/' + dshape+'/'+page+'/'+isMrkt+'/'+isErd+'/'+isVatche+'/'+isDaussi+'/'+isAntique+'/'+isThreestone+'/'+isHalo+'/'+isMatching+'/'+lot+'/'+signat_sett+'/'+othr_design+'/'+suprt_anyshape;
		 }
		 
		//alert(urllink);
		//prompt('a',urllink);
	     $.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
                   $('#searchresult').html(response);
                },
				error: function(){alert('Error ');}
             }) 
	}
	function getRingsByCate(id) {
		
		var urllink = base_url+'engagement/getRingsByCate/'+id;
		
		 $('#searchresult').html('<div style="margin: 200px 0px 0px 300px; "><img src="'+base_url+'images/loading.gif"></div>');
		//alert(urllink);
		//prompt('a',urllink);
	     $.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
                   $('#searchresult').html(response);
                },
				error: function(){alert('Error ');}
             }) 
	}
	function viewProdList(id, cate_id) {
		urllink = base_url+'jewelleries/engagementQuality/'+id+'/0/uniquprod/?cateID='+cate_id;
		
		 $('#searchresult').html('<div style="margin: 200px 0px 0px 300px; "><img src="'+base_url+'images/loading.gif"></div>');
		 $.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
                   $('#searchresult').html(response);
                },
				error: function(){alert('Error ');}
             })
	}
	///// view pagination result
	function viewRingRs(id) {
		 var clasic,slidStone,vintag,halo,thSton,bridl,solitar,antiqu,colorSt,fanc,semiAmt,enGraved,petite,cateID,stAr,urllink;
	 ///// unique collections fields
		 clasic 	= $('#classick').attr("checked") ? '171' : '';
		 slidStone  = $('#sidestck').attr("checked") ? 'Engagement_Rings/18' : '';
		 halo 		= $('#halock').attr("checked") ? 'Engagement_Rings' : '';
		 thSton 	= $('#thstoneck').attr("checked") ? '69' : '';
		 bridl 		= $('#bridalck').attr("checked") ? 'Bridal_Ring' : '';
		 solitar 	= $('#solitairck').attr("checked") ? '10' : '';
		 antiqu 	= $('#antiquck').attr("checked") ? '213' : '';
		 colorSt 	= $('#colorstck').attr("checked") ? '264' : '';
		 fanc 		= $('#fancyck').attr("checked") ? '247' : '';
		 semiAmt 	= $('#semimountck').attr("checked") ? '200' : '';
		 enGraved 	= $('#engragck').attr("checked") ? '226' : '';
		 petite 	= $('#petite').attr("checked") ? '223' : '';
		 
		 stAr = cleanArray( [clasic,slidStone,halo,thSton,bridl,solitar,antiqu,colorSt,fanc,semiAmt,enGraved,petite] );
		 cateID = ( stAr != 0 ? stAr : '' );
		 
		 urllink = base_url+'jewelleries/getUniquProductList/?cateID='+cateID+'&classic='+clasic+'&thre_stone='+thSton+'&solitair='+solitar+'&color_st='+colorSt+'&fancy='+fanc+'&semi_amt='+semiAmt+'&engraved='+enGraved+'&petite='+petite+'&slide_stone='+slidStone+'&hallo='+halo+'&bridal='+bridl+'&antique='+antiqu+'&gp='+id;
		 
		 $('#searchresult').html('<div style="margin: 200px 0px 0px 300px; "><img src="'+base_url+'images/loading.gif"></div>');
		 $.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
                   $('#searchresult').html(response);
                },
				error: function(){alert('Error ');}
             })
		 
	}
	//// clear empty array
	function cleanArray(actual){
		var newArray = new Array();
		for(var i = 0; i<actual.length; i++){
		  if (actual[i]){
			newArray.push(actual[i]);
		}
		}
		
		if(newArray.length === 1) {
		return newArray;  
		} else {
		return 0;
		}
	}
	/////////////////
	function getringresults1(page ,orderby){
		
		 lot = $('#hlot').val()
		// alert(orderby);
		 $('#searchresult').html('<div style="margin: 200px 0px 0px 300px; "><img src="'+base_url+'images/loading.gif"></div>');
		 var isPave,Solitaire,Sidestone,platinum,gold,whitegold,minprice,maxprice,isMrkt,isErd,isVatche,isDaussi,isAntique,isThreestone,isHalo,isMatching,isAnniversary;
		 isPave 	=  $('#pavsechk').attr("checked") ? 'pave' : 'notpave' ;
		 Solitaire 	=  $('#solitairechk').attr("checked") ? 'solitaire' : 'notsolitire' ;
		 Sidestone 	=   $('#sidestoneschk').attr("checked") ? 'sidestones' : 'notsidestone';
		 platinum 	=  $('#patinumchk').attr("checked") ? 'platinum' : 'notplatinum';
		 gold 		=  $('#goldchk').attr("checked") ? 'gold' : 'notgold'; 
		 whitegold 	=  $('#whitegoldchk').attr("checked") ? 'whitegold' : 'notwhitegold';
		 minprice 	= $('#pricerange1').val();
		 maxprice 	= $('#pricerange2').val();
		 dshape 	= $('#ringshape').val();
		 
		 isMrkt 	= $('#marktchk').attr("checked") ? 'marktcollection' : 'notmarktcollection'; 
		 isErd 		= $('#erdchk').attr("checked") ? 'erdcollection' : 'noterdcollection'; 
		 isVatche 	= $('#vatchechk').attr("checked") ? 'vatchecollection' : 'notvatchecollection'; 
		 isDaussi 	= $('#daussichk').attr("checked") ? 'daussicollection' : 'notdaussicollection'; 
		 isAntique 	= $('#antiquechk').attr("checked") ? 'antiquecollection' : 'notantiquecollection'; 
		 
		 isThreestone = $('#threestonechk').attr("checked") ? 'threestone' : 'notthreestone'; 
		 isHalo 	  = $('#halochk').attr("checked") ? 'halo' : 'nothalo'; 
		 isMatching   = $('#mathingchk').attr("checked") ? 'matching' : 'notmatching'; 
		 isAnniversary = $('#anniversarychk').attr("checked") ? 'anniversary' : 'notanniversary'; 
		 isWeddingband = $('#weddingbandchk').attr("checked") ? 'weddingband' : 'notweddingband';		 
		 urllink = base_url+'engagement/getproductresults/'+orderby+'/'+page;
		//alert(urllink);
		//prompt('a',urllink);
	     $.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
                   $('#searchresult').html(response);
                },
				error: function(){alert('Error ');}
             }) 
	}
function getproductresults(id,page , rp, orderby){
		
		 lot = $('#hlot').val()
		 //alert(lot);
		 $('#searchresult').html('<div style="margin: 200px 0px 0px 300px; "><img src="'+base_url+'images/loading.gif"></div>');
		 var isPave,Solitaire,Sidestone,platinum,gold,whitegold,minprice,maxprice,isMrkt,isErd,isVatche,isDaussi,isAntique,isThreestone,isHalo,isMatching,isAnniversary;
		 isPave 	=  $('#pavsechk').attr("checked") ? 'pave' : 'notpave' ;
		 Solitaire 	=  $('#solitairechk').attr("checked") ? 'solitaire' : 'notsolitire' ;
		 Sidestone 	=   $('#sidestoneschk').attr("checked") ? 'sidestones' : 'notsidestone';
		 platinum 	=  $('#patinumchk').attr("checked") ? 'platinum' : 'notplatinum';
		 gold 		=  $('#goldchk').attr("checked") ? 'gold' : 'notgold'; 
		 whitegold 	=  $('#whitegoldchk').attr("checked") ? 'whitegold' : 'notwhitegold';
		 minprice 	= $('#pricerange1').val();
		 maxprice 	= $('#pricerange2').val();
		 dshape 	= $('#ringshape').val();
		 
		 isMrkt 	= $('#marktchk').attr("checked") ? 'marktcollection' : 'notmarktcollection'; 
		 isErd 		= $('#erdchk').attr("checked") ? 'erdcollection' : 'noterdcollection'; 
		 isVatche 	= $('#vatchechk').attr("checked") ? 'vatchecollection' : 'notvatchecollection'; 
		 isDaussi 	= $('#daussichk').attr("checked") ? 'daussicollection' : 'notdaussicollection'; 
		 isAntique 	= $('#antiquechk').attr("checked") ? 'antiquecollection' : 'notantiquecollection'; 
		 
		 isThreestone = $('#threestonechk').attr("checked") ? 'threestone' : 'notthreestone'; 
		 isHalo 	  = $('#halochk').attr("checked") ? 'halo' : 'nothalo'; 
		 isMatching   = $('#mathingchk').attr("checked") ? 'matching' : 'notmatching'; 
		 isAnniversary = $('#anniversarychk').attr("checked") ? 'anniversary' : 'notanniversary'; 
		 isWeddingband = $('#weddingbandchk').attr("checked") ? 'weddingband' : 'notweddingband';		 
		 urllink = base_url+'engagement/getproductresults/'+id+'/'+lot;
		//alert(urllink);
		//prompt('a',urllink);
	     $.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
                   $('#searchresult').html(response);
                },
				error: function(){alert('Error ');}
             }) 
	}
	//----------------------------------Tamal------------------------------------------------
	
	///// view zkore styles
	function viewZkorStyle() {
		var zkor = $("#marktchk").is(":checked");
		var uniq = $("#markUnchk").is(":checked");
		
		if(zkor) {
			 $('#zkrCollection').show();
			  $('#uniqueCollection').hide();
		 } else {
			 if(uniq) {
				$('#zkrCollection').hide();
				$('#uniqueCollection').show();  
			 } else {
				 $('#zkrCollection').show();
				$('#uniqueCollection').hide();
			 }
		 }
	}
	 //// view unique styles
	 function viewUniqueStyles() {
		 
		 var uniq = $("#markUnchk").is(":checked");
		 
		 
		 if (uniq)
			{
			  // it is checked
			  $('#zkrCollection').hide();
			  $('#uniqueCollection').show();
			} else {
				$('#zkrCollection').show();
			    $('#uniqueCollection').hide();
			}
	 }
	
	function setdiamondshape(e){
		shapeid = e.id;
		if(document.getElementById(shapeid).checked == true){
			//alert(shapeid);
			setsession('shape' , shapeid);			
		}		
	}
	
	function getmetalresult(e){
		xshape =  e.id;
		$('#searchresult').html('<div style="margin: 20px 0px 0px 200px; "><img src="'+base_url+'images/loading.gif"></div>');
		
		$.ajax({
                 type: "POST",
                 url:base_url+'jewelry/getMetalHtml/'+xshape,
                 success: function(response) {
                   $('#searchresult').html(response);
                },
				error: function(){alert('Error ');}
             }) 
		
	} 
	
	function getstyleresult(metal, shape){
		metalname = metal.id; 
		$('#styleresult').html('<div style="margin: 20px 0px 0px 200px; "><img src="'+base_url+'images/loading.gif"></div>');
		$.ajax({
                 type: "POST",
                 url:base_url+'jewelry/getStyleHtmlResult/'+metalname+'/'+shape,
                 success: function(response) {
                   $('#styleresult').html(response);
                },
				error: function(){alert('Error ');}
             }) 
		
	}
	
	function genericshowhide(e, isShow){
		if(isShow == 'true'){ $('#'+e).show();}
		else {$('#'+e).hide();}
	} 
	
	
	//------------------------------------Tamal end----------------------------------------------
	
	//-------------------------------------Shahadat------------------------------------------
	function setShapeInDiamondDetails(shape)
	{
		 var imgSrc = "url:('" + base_url + "images/tamal/diamond/top_"+ shape +".jpg')"; 
		 // alert(imgSrc);
		//$('#diamonddetails').CSS('background',base_url+'images/tamal/diamond/top_'+shape+'.jpg');
		//$('#diamonddetails').css('background-image','url('+ imgSrc+')'); 
		$('#diamonddetails').css({
			'backgroundImage': 'url(' + imgSrc +')',
			'backgroundRepeat': 'no-repeat',
			'backgroundPosition': 'top center'
		});
    }
	function vieworders(orderid)
	{
		urllink = base_url+'shoppingbasket/getOrderInfoByID/'+orderid;
	  //  alert(urllink);
	   
	
	$.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
                 	$.facebox('<div style="width: 750px">' + response + '</div>');
                },
				error: function(){alert('Error ');}
             }) 
	}
	function getwatchresults(page , rp, orderby){
		
		 lot = $('#hlot').val()
		 //alert(lot);
		 $('#searchresult').html('<div style="margin: 200px 0px 0px 300px; "><img src="'+base_url+'images/loading.gif"></div>');
		 var isPave,Solitaire, platinum,gold, minprice,maxprice,isMrkt, goldss;
		var designstr = '';
		 isPave 	=  $('#pavsechk').attr("checked") ? 'preowned' : 'notpreowned' ;
		 Solitaire 	=  $('#solitairechk').attr("checked") ? 'new' : 'notnew' ;
		 //Sidestone 	=   $('#sidestoneschk').attr("checked") ? 'sidestones' : 'notsidestone';
		 platinum 	=  $('#patinumchk').attr("checked") ? 'ss' : 'notss';
		 gold 		=  $('#goldchk').attr("checked") ? 'gold' : 'notgold'; 
		 goldss 	=  $('#goldsschk').attr("checked") ? 'gold_ss' : 'notgold_ss'; 
		 //whitegold 	=  $('#whitegoldchk').attr("checked") ? 'whitegold' : 'notwhitegold';
		 minprice 	= $('#pricerange1').val();
		 maxprice 	= $('#pricerange2').val();
		 //dshape 	= $('#ringshape').val();
		
		//alert(document.design.marktchk.length);
		for(var i=0; i < document.design.marktchk.length; i++){
			if(document.design.marktchk[i].checked) {
				if(document.design.marktchk[i].id) {
					designstr +=document.design.marktchk[i].id + "___";
				}
			}
		}
		//alert(designstr);
//return;
		 //isMrkt 	= $('#marktchk').attr("checked") ? 'rolex' : 'notrolex'; 
		 //isErd 		= $('#erdchk').attr("checked") ? 'erdcollection' : 'noterdcollection'; 
		 //isVatche 	= $('#vatchechk').attr("checked") ? 'vatchecollection' : 'notvatchecollection'; 
		 //isDaussi 	= $('#daussichk').attr("checked") ? 'daussicollection' : 'notdaussicollection'; 
		 //isAntique 	= $('#antiquechk').attr("checked") ? 'antiquecollection' : 'notantiquecollection'; 
		 
		 //isThreestone = $('#threestonechk').attr("checked") ? 'threestone' : 'notthreestone'; 
		 //isHalo 	  = $('#halochk').attr("checked") ? 'halo' : 'nothalo'; 
		 //isMatching   = $('#mathingchk').attr("checked") ? 'matching' : 'notmatching'; 
		 //isAnniversary = $('#anniversarychk').attr("checked") ? 'anniversary' : 'notanniversary'; 
		 		 
		 urllink = base_url+'watches/getwatchresults/'+isPave+'/'+Solitaire+'/'+platinum+'/'+gold+'/'+goldss+'/'+minprice+'/'+maxprice+ '/'+page+'/'+designstr+'/'+lot;
		//prompt('link', urllink);
	     $.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
                   $('#searchresult').html(response);
                },
				error: function(){alert('Error ');}
             }) 
	}
	function viewWatchDetails(stockid){
	urllink = base_url+'watches/watchdetails/'+stockid+'/addwatch';
	
	$.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
    				$.facebox('<div >' + response + '</div>');
                },
				error: function(){alert('Error ');}
             }) 
}
	function displayother(str)
	{
		//alert('a'+str);
		if(str=='-1') 
			document.getElementById('otherbrand').style.display = 'block';
		else
			document.getElementById('otherbrand').style.display = 'none';
	
	}
	
	function displaystate(str)
	{
		//if(thi)
		if(str.id == 'country') {
			if(str.value == 'US') {
				document.getElementById('citydiv').style.display = 'block';
				document.getElementById('citydivtxt').style.display = 'none';
			} else {
				document.getElementById('citydiv').style.display = 'none';
				document.getElementById('citydivtxt').style.display = 'block';
			}	
		} else {
			if(str.value == 'US') {
				document.getElementById('rcvcitydiv').style.display = 'block';
				document.getElementById('rcvcitydivtxt').style.display = 'none';
			} else {
				document.getElementById('rcvcitydiv').style.display = 'none';
				document.getElementById('rcvcitydivtxt').style.display = 'block';
			}	
		}
		shippingDiv();
	}
	function validate_shipping()
	{
		if(document.getElementById('shipaddress').checked) {
			var shipaddress = document.getElementById('shipaddress').value;
		} else {
			var shipaddress = document.getElementById('shipaddressn').value;
		}
		if(shipaddress == 'yes') {
			
			var city = document.getElementById('city').value;
			var country = document.getElementById('country').value;
			
			if(country == 'US') {
				var state = document.getElementById('state').value;
			} else {
				var state = document.getElementById('statetxt').value;			
			}
			
			var postcode = document.getElementById('postcode').value;
			var street_adddress = document.getElementById('address1').value;
		} else {
			var city = document.getElementById('rcvcity').value; 
			
			var country = document.getElementById('rcvcountry').value;
			if(country == 'US') {
				var state = document.getElementById('rcvstate').value;
			} else {
				var state = document.getElementById('rcvstatetxt').value;			
			}
			var postcode = document.getElementById('rcvpostcode').value;	
			
			var street_adddress = document.getElementById('rcvaddress1').value;
		}	
		
		
		if(country == '') {
			alert('Please select a country');
			return false;
		}
		if(city == '') {
			alert('Please enter city');
			return false;
		}
		if(state == '') {
			alert('Please select a state');
			return false;
		}
		if(postcode == '') {
			alert('Please enter Post Code');
			return false;
		}
		if(document.getElementById('INTERNATIONALPRIORITY').checked) {
			var service = document.getElementById('INTERNATIONALPRIORITY').value;
		} else {
			var service = document.getElementById('INTERNATIONALECONOMY').value;
		}
		
		$('#shipping_details').html('<div style="margin: 200px 0px 0px 300px; "><img src="'+base_url+'images/loading.gif"></div>');
		urllink = base_url+'shoppingbasket/estimateShipping/'+service+'/'+country+'/'+postcode+'/'+state+'/'+city+'/'+street_adddress;
		//urllink = base_url+'shoppingbasket/estimateCurlShipping/'+service+'/'+country+'/'+postcode+'/'+state+'/'+city+'/'+street_adddress;
		//prompt('a',urllink);
		$.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
				var responseArr = response.split('~');
				// $('#shipping_details').html(response);
				$('#shipping_details').html(responseArr[0]);
				document.getElementById('shipping_amoount').value = responseArr[1];
				//$.facebox('<div >' + response + '</div>');
                },
				error: function(){alert('Error ');}
             }) 
	}
    function shippingDiv() 
	{
		if(document.getElementById('shipaddress').checked) {
			var shipaddress = document.getElementById('shipaddress').value;
		} else {
			var shipaddress = document.getElementById('shipaddressn').value;
		}
		//alert(shipaddress);
		if(shipaddress =='yes') {
			var country = document.getElementById('country').value;
			if(country == 'US') {
				document.getElementById('international').style.display = 'none';
				document.getElementById('local').style.display = 'block';
				document.getElementById('fedex').checked = true;
				
			} else {
				document.getElementById('international').style.display = 'block';
				document.getElementById('local').style.display = 'none';
				document.getElementById('INTERNATIONALPRIORITY').checked = true;
			}
		} else {
			var country = document.getElementById('rcvcountry').value;
			if(country == 'US') {
				document.getElementById('international').style.display = 'none';
				document.getElementById('local').style.display = 'block';
				document.getElementById('fedex').checked = true;
				
			} else {
				document.getElementById('international').style.display = 'block';
				document.getElementById('local').style.display = 'none';
				document.getElementById('INTERNATIONALPRIORITY').checked = true;
			}
		}
		document.getElementById('shipping_amoount').value = 0.0;
		$('#shipping_details').html('');
	}
	function  validate_form() {
		if(document.getElementById('shipaddress').checked) {
			var country = document.getElementById('country').value;
		} else {
			var country = document.getElementById('rcvcountry').value;
		}
		
		if(country !='US') {
			if(document.getElementById('shipping_amoount').value=='0' || document.getElementById('shipping_amoount').value=='undefined') {
				alert('Please Estimate the shipping before proceeding');
				return false;
			}
		}
		return true;
	}
	function clearValues() {
		document.getElementById('shipping_amoount').value = 0;
		$('#shipping_details').html('');
	}
	
	//////////////////////
	$(document).ready(function() {
	//move he last list item before the first item. The purpose of this is if the user clicks to slide left he will be able to see the last item.
	$('#carousel_ul li:first').before($('#carousel_ul li:last')); 
	
	
	//when user clicks the image for sliding right        
	$('#right_scroll img').click(function(){
	
	//get the width of the items ( i like making the jquery part dynamic, so if you change the width in the css you won't have o change it here too ) '
	var item_width = $('#carousel_ul li').outerWidth() + 10;
	
	//calculae the new left indent of the unordered list
	var left_indent = parseInt($('#carousel_ul').css('left')) - item_width;
	
	//make the sliding effect using jquery's anumate function '
	$('#carousel_ul:not(:animated)').animate({'left' : left_indent},500,function(){    
	
	//get the first list item and put it after the last list item (that's how the infinite effects is made) '
	$('#carousel_ul li:last').after($('#carousel_ul li:first')); 
	
	//and get the left indent to the default -210px
	$('#carousel_ul').css({'left' : '-210px'});
	}); 
	});
	
	//when user clicks the image for sliding left
	$('#left_scroll img').click(function(){
	
	var item_width = $('#carousel_ul li').outerWidth() + 10;
	
	/* same as for sliding right except that it's current left indent + the item width (for the sliding right it's - item_width) */
	var left_indent = parseInt($('#carousel_ul').css('left')) + item_width;
	
	$('#carousel_ul:not(:animated)').animate({'left' : left_indent},500,function(){    
	
	/* when sliding to left we are moving the last item before the first list item */            
	$('#carousel_ul li:first').before($('#carousel_ul li:last')); 
	
	/* and again, when we make that change we are setting the left indent of our unordered list to the default -210px */
	$('#carousel_ul').css({'left' : '-210px'});
	});
	
	
	});
	});
	
	$(document).ready(function(){
		$("#viewAvanceOption").click(function(){
			$(".advancedOptions").toggle();
		});
	});