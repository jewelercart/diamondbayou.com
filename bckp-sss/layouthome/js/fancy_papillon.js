jQuery(document).ready(function() {

	$("#detail_view_button").click(function() {
		$("input:checkbox[value='" + $("#dstkn").text() + "']").parent().find("a").click();
	});
	
	var l = location.href;
	if(l.indexOf("tothreestone")+l.indexOf("addpendantsetings")+l.indexOf("toearring")==-3) $("#detail_add_button").css("display","block");
	
	$("#cert_lab_span").click(function() {
		viewChart($("#dstkn").text());
	});

	$("li","#shape").click(function() {
		$(this).toggleClass("selected");
		var oldClass = $("span", this).attr("class");
		var x = (oldClass.indexOf("_ON")>0)?["_ON","_OFF"]:["_OFF","_ON"];
		var newClass = oldClass.replace(x[0],x[1]);
		$("span", this).removeClass(oldClass).addClass(newClass);
		toggleopacity(this, true);
	})
	
	$("li","#shape").mouseover(function() {
		var text = { "RD":" Round Diamonds", "PR":"Princess Diamonds", "EC":"Emerald Diamonds", "AS":"Asscher Diamonds", "CU":"Cushion Diamonds", "RA":"Radiant Diamonds", "HS":"Heart Diamonds", "MQ":"Marquise Diamonds", "OV":"Oval Diamonds", "PS":"Pear Diamonds" };
		Tip('<div class=\'tips\'><table><tr><td><img src=\'' + $("#"+$("span",this).attr("id").replace("_icon","")).val() + '\' class=\'w50px\'></td><td>' + text[$("span",this).attr("id").replace("_icon","")] + '</td></tr></table></div>', BALLOON, true, ABOVE, false, OFFSETX, 2, PADDING, 15)
	});

	$("li","#shape").mouseout(function() {
		UnTip();
	});

	$('body').append('<div id="slideblocker">&nbsp;</div>');

	$("#chkD").click(function(){
		alert("test");
		couplemodifyresult('colormin', parseInt($('this').val()),'colormax', parseInt($('this').val()));
	});

	var qippricemin = $('#pricerange1').val();
	var qippricemax = $('#pricerange2').val();

	$('#pricerange1,#pricerange2').each(function() {
		$(this).css({"width":"82px", "text-align":"right"});
		$(this).val("$" + addCommas($(this).val()));
	})
	
	$('#pricerange').slider({ range: true, min:qippricemin, max:qippricemax,
		slide:function(e,ui) {
			$('#pricerange1').val("$" + addCommas(parseInt($('#pricerange').slider('value', 0))));
			$('#pricerange2').val("$" + addCommas(parseInt($('#pricerange').slider('value', 1))));	
		},
		change: function(e,ui) {
			$('#pricerange1').val("$" + addCommas(parseInt($('#pricerange').slider('value', 0))));
			$('#pricerange2').val("$" + addCommas(parseInt($('#pricerange').slider('value', 1))));	
			var pricerange1 = parseInt(parseFloat($('#pricerange1').val().replace(/[^\d.]/g,"")));
			var pricerange2 = parseInt(parseFloat($('#pricerange2').val().replace(/[^\d.]/g,"")));
			$.cookies.set('pricerange1', pricerange1);
			$.cookies.set('pricerange2', pricerange2);
			$.cookies.set('pricerange3',$('.ui-slider-handle:eq(0)','#pricerange').css("left")); 
			$.cookies.set('pricerange4',$('.ui-slider-handle:eq(1)','#pricerange').css("left")); 
			$.cookies.set('pricerange5',$('.ui-slider-range','#pricerange').css("left")); 
			$.cookies.set('pricerange6',$('.ui-slider-range','#pricerange').css("width")); 
			globalsortname = 'price';
			couplemodifyresult('searchminprice', pricerange1, 'searchmaxprice', pricerange2); 	
		}
	});

	function addCommas(nStr) {
		nStr += '';
		x = nStr.split('.');
		x1 = x[0];
		x2 = x.length > 1 ? '.' + x[1] : '';
		var rgx = /(\d+)(\d{3})/;
		while (rgx.test(x1)) x1 = x1.replace(rgx, '$1' + ',' + '$2');
		return x1 + x2;
	}														

	$('#depth').slider({ min:4000,max:9000, range: true,
		slide : function(e,ui) { 
			$('#depthmin').val((parseInt($('#depth').slider('value', 0)))/100);
			$('#depthmax').val(parseInt($('#depth').slider('value', 1))/100);
		},
		change: function(e,ui) { 
			$('#depthmin').val((parseInt($('#depth').slider('value', 0)))/100);
			$('#depthmax').val(parseInt($('#depth').slider('value', 1))/100);
			couplemodifyresult('depthmin',parseInt($('#depthmin').val()),'depthmax',parseInt($('#depthmax').val()));
		}
	});
	
	$('#tablerange').slider({ min:4800,max:9000, range: true,
		slide : function(e,ui) {
			$('#tablemin').val((parseInt($('#tablerange').slider('value', 0)))/100);
			$('#tablemax').val(parseInt($('#tablerange').slider('value', 1))/100);
		},
		change: function(e,ui) { 
			$('#tablemin').val((parseInt($('#tablerange').slider('value', 0)))/100);
			$('#tablemax').val(parseInt($('#tablerange').slider('value', 1))/100);
			couplemodifyresult('tablemin',parseInt($('#valuemin').val()),'tablemax',parseInt($('#tablemax').val()));
		}
	});

	$('#carat').slider({ steps: 9990, min:0, max:999, range: true,
		slide : function(e,ui) {
			value = $('#caratmin').val($('#carat').slider('value', 0)/100);
			$('#caratmax').val($('#carat').slider('value', 1)/100);
		},
		change: function(e,ui) { 
			$('#caratmin').val($('#carat').slider('value', 0)/100);
			$('#caratmax').val($('#carat').slider('value', 1)/100);
			var caratmin = $('#caratmin').val();
			var caratmax = $('#caratmax').val();
			$.cookies.set('caratmin', caratmin);
			$.cookies.set('caratmax', caratmax);
			$.cookies.set('carat1',$('.ui-slider-handle:eq(0)','#carat').css("left")); 
			$.cookies.set('carat2',$('.ui-slider-handle:eq(1)','#carat').css("left")); 
			$.cookies.set('carat3',$('.ui-slider-range','#carat').css("left")); 
			$.cookies.set('carat4',$('.ui-slider-range','#carat').css("width")); 
			globalsortname = 'carat';
			couplemodifyresult('caratmin', caratmin,'caratmax',caratmax );									
		}
	});
	
	$("#CutLabels td, #ColorLabels td, #ClarityLabels td").css("color","white");

	$('#cut').slider({ steps: 4, range: true,
		slide : function(e,ui) {
			$('#cutmin').val((parseInt(($('#cut').slider('value', 0))/25)));
			$('#cutmax').val((parseInt(($('#cut').slider('value', 1))/25)-1));
			$("#CutLabels td").css("color","white");
			$("#CutLabels td:lt(" + ($('#cutmin').val()) + ")").css("color", "#666");
			$("#CutLabels td:gt(" + ($('#cutmax').val()) + ")").css("color", "#666");
		},
		change: function(e,ui) { 
			$('#cutmin').val((parseInt(($('#cut').slider('value', 0)))/25));
			$('#cutmax').val((parseInt(($('#cut').slider('value', 1)))/25)-1);
			var cutmin = $('#cutmin').val();
			var cutmax = $('#cutmax').val();
			$.cookies.set('cutmin', cutmin);
			$.cookies.set('cutmax', cutmax);
			$.cookies.set('cut1',$('.ui-slider-handle:eq(0)','#cut').css("left")); 
			$.cookies.set('cut2',$('.ui-slider-handle:eq(1)','#cut').css("left")); 
			$.cookies.set('cut3',$('.ui-slider-range','#cut').css("left")); 
			$.cookies.set('cut4',$('.ui-slider-range','#cut').css("width")); 
			globalsortname = 'cut';
			couplemodifyresult('cutmin', cutmin,'cutmax', cutmax);
		}
	});
	/*													 
	$('#color').slider({ steps: 7, range: true, 
		slide : function(e,ui) {
			$('#colormin').val(parseInt(parseInt($('#color').slider('value', 0))/14));
			$('#colormax').val(parseInt((($('#color').slider('value', 1)))/14)-1);
			$("#ColorLabels td").css("color","white");
			$("#ColorLabels td:lt(" + $('#colormin').val() + ")").css("color", "#666");
			$("#ColorLabels td:gt(" + $('#colormax').val() + ")").css("color", "#666");
		},
		change: function(e,ui) { 
			$('#colormin').val(parseInt(parseInt($('#color').slider('value', 0))/14));
			$('#colormax').val(parseInt((($('#color').slider('value', 1)))/14)-1);
			var colormin = parseInt($('#colormin').val());
			var colormax = parseInt($('#colormax').val());
			$.cookies.set('colormin', colormin);
			$.cookies.set('colormax', colormax);
			$.cookies.set('color1',$('.ui-slider-handle:eq(0)','#color').css("left")); 
			$.cookies.set('color2',$('.ui-slider-handle:eq(1)','#color').css("left")); 
			$.cookies.set('color3',$('.ui-slider-range','#color').css("left")); 
			$.cookies.set('color4',$('.ui-slider-range','#color').css("width")); 
			globalsortname = 'color';
			couplemodifyresult('colormin', colormin, 'colormax', colormax);
		}
	});
	*/
	$('#color').slider({ steps: 7, range: true, 
		slide : function(e,ui) {
			$('#colormin').val(parseInt(parseInt($('#color').slider('value', 0))/14));
			$('#colormax').val(parseInt((($('#color').slider('value', 1)))/14)-1);
			$("#ColorLabels td").css("color","white");
			$("#ColorLabels td:lt(" + $('#colormin').val() + ")").css("color", "#666");
			$("#ColorLabels td:gt(" + $('#colormax').val() + ")").css("color", "#666");
		},
		change: function(e,ui) { 
			$('#colormin').val(parseInt(parseInt($('#color').slider('value', 0))/14));
			$('#colormax').val(parseInt((($('#color').slider('value', 1)))/14)-1);
			var colormin = parseInt($('#colormin').val());
			var colormax = parseInt($('#colormax').val());
			$.cookies.set('colormin', colormin);
			$.cookies.set('colormax', colormax);
			$.cookies.set('color1',$('.ui-slider-handle:eq(0)','#color').css("left")); 
			$.cookies.set('color2',$('.ui-slider-handle:eq(1)','#color').css("left")); 
			$.cookies.set('color3',$('.ui-slider-range','#color').css("left")); 
			$.cookies.set('color4',$('.ui-slider-range','#color').css("width")); 
			globalsortname = 'color';
			couplemodifyresult('colormin', colormin, 'colormax', colormax);
		}
	});
	$('#clarity').slider({ steps: 9, range: true,
		slide : function(e,ui) {
			$('#claritymin').val(parseInt(parseInt($('#clarity').slider('value', 0))/11));
			$('#claritymax').val((parseInt((($('#clarity').slider('value', 1)))/11)-1));
			$("#ClarityLabels td").css("color","white");
			$("#ClarityLabels td:lt(" + $('#claritymin').val() + ")").css("color", "#666");
			$("#ClarityLabels td:gt(" + $('#claritymax').val() + ")").css("color", "#666");
		},
		change: function(e,ui) { 
			$('#claritymin').val(parseInt(parseInt($('#clarity').slider('value', 0))/11));
			$('#claritymax').val((parseInt((($('#clarity').slider('value', 1)))/11)-1));
			var claritymin = parseInt($('#claritymin').val());
			var claritymax = parseInt($('#claritymax').val());
			$.cookies.set('claritymin', claritymin);
			$.cookies.set('claritymax', claritymax);
			$.cookies.set('clarity1',$('.ui-slider-handle:eq(0)','#clarity').css("left")); 
			$.cookies.set('clarity2',$('.ui-slider-handle:eq(1)','#clarity').css("left")); 
			$.cookies.set('clarity3',$('.ui-slider-range','#clarity').css("left")); 
			$.cookies.set('clarity4',$('.ui-slider-range','#clarity').css("width")); 
			globalsortname = 'clarity';
			couplemodifyresult('claritymin', claritymin,'claritymax', claritymax);
		}
	});
	
	$('#fluro').slider({ steps: 5, range: true,
		slide : function(e,ui) {
			$('#fluromin').val((parseInt(($('#fluro').slider('value', 0)))* ((5)/100)));
			$('#fluromax').val((parseInt(($('#fluro').slider('value', 1)))* ((5)/100)));
		},
		change: function(e,ui) { 
			$('#fluromin').val((parseInt(($('#fluro').slider('value', 0)))* ((5)/100)));
			$('#fluromax').val((parseInt(($('#fluro').slider('value', 1)))* ((5)/100)));
			couplemodifyresult('fluromin', parseInt($('#fluromin').val()),'fluromax', parseInt($('#fluromax').val()));
		}
	});
	
	$('#polis').slider({ steps: 4, range: true,
		slide : function(e,ui) {
			$('#polismin').val((parseInt(($('#polis').slider('value', 0)))* ((4)/100)));
			$('#polismax').val((parseInt(($('#polis').slider('value', 1)))* ((4)/100)));
		},
		change: function(e,ui) { 
			$('#polismin').val((parseInt(($('#polis').slider('value', 0)))* ((4)/100)));
			$('#polismax').val((parseInt(($('#polis').slider('value', 1)))* ((4)/100)));
			couplemodifyresult('polismin', parseInt($('#polismin').val()),'polismax', parseInt($('#polismax').val()));
		}
	});
	
	$('#symmet').slider({ steps: 4, range: true,
		slide : function(e,ui) {
			$('#symmetmin').val((parseInt(($('#symmet').slider('value', 0)))* ((4)/100)));
			$('#symmetmax').val((parseInt(($('#symmet').slider('value', 1)))* ((4)/100)));
		},
		change: function(e,ui) { 
			$('#symmetmin').val((parseInt(($('#symmet').slider('value', 0)))* ((4)/100)));
			$('#symmetmax').val((parseInt(($('#symmet').slider('value', 1)))* ((4)/100)));
			couplemodifyresult('symmetmin', parseInt($('#symmetmin').val()),'symmetmax', parseInt($('#symmetmax').val()));
		}
	});

	$('#pricePerCaratRange').slider({ steps: 100, range: true, minValue : 1,
		slide : function(e,ui) {
			$('#pricePerCaratmin').val((parseInt($('#pricePerCaratRange').slider('value', 0)))* ((0-0)/100));
			$('#pricePerCaratmax').val(parseInt($('#pricePerCaratRange').slider('value', 1)) * ((0-0)/100));
		},
		change: function(e,ui) { 
			$('#pricePerCaratmin').val((parseInt($('#pricePerCaratRange').slider('value', 0)))* ((0-0)/100));
			$('#pricePerCaratmax').val(parseInt($('#pricePerCaratRange').slider('value', 1)) * ((0-0)/100));
			couplemodifyresult('pricePerCaratmin',parseInt($('#pricePerCaratmin').val()),'pricePerCaratmax',parseInt($('#pricePerCaratmax').val()));
		}
	});
	
	function couplemodify(var1,val1,var2,val2) {
		$.post(base_url+'site/setsession/'+var1+'/'+ val1);
		$.post(base_url+'site/setsession/'+var2+'/'+ val2);
	}

	if($.cookies.test()) {
		$.ajaxSetup({"async":false});
		if($.cookies.get('pricerange1')) $('#pricerange1').val($.cookies.get('pricerange1'));
		if($.cookies.get('pricerange2')) $('#pricerange2').val($.cookies.get('pricerange2'));
		if($.cookies.get('pricerange3')) $('.ui-slider-handle:eq(0)','#pricerange').css("left", $.cookies.get('pricerange3')); 
		if($.cookies.get('pricerange4')) $('.ui-slider-handle:eq(1)','#pricerange').css("left", $.cookies.get('pricerange4'));
		if($.cookies.get('pricerange5')) $('.ui-slider-range','#pricerange').css("left", $.cookies.get('pricerange5'));
		if($.cookies.get('pricerange6')) $('.ui-slider-range','#pricerange').css("width", $.cookies.get('pricerange6'));
		if($.cookies.get('pricerange1') && $.cookies.get('pricerange2')) {
			couplemodify('searchminprice', $('#pricerange1').val(), 'searchmaxprice', $('#pricerange2').val());
			$('#pricerange1').val("$" + addCommas(parseInt($('#pricerange1').val())));
			$('#pricerange2').val("$" + addCommas(parseInt($('#pricerange2').val())));	
		}
		if($.cookies.get('caratmin')) $("#caratmin").val($.cookies.get('caratmin'));
		if($.cookies.get('caratmax')) $("#caratmax").val($.cookies.get('caratmax')); 
		if($.cookies.get('carat1')) $('.ui-slider-handle:eq(0)','#carat').css("left", $.cookies.get('carat1')); 
		if($.cookies.get('carat2')) $('.ui-slider-handle:eq(1)','#carat').css("left", $.cookies.get('carat2')); 
		if($.cookies.get('carat3')) $('.ui-slider-range','#carat').css("left", $.cookies.get('carat3')); 
		if($.cookies.get('carat4')) $('.ui-slider-range','#carat').css("width", $.cookies.get('carat4'));
		if($.cookies.get('caratmin') && $.cookies.get('caratmax')) couplemodify('caratmin', $("#caratmin").val(), 'caratmax', $("#caratmax").val());
		if($.cookies.get('cutmin')) $("#cutmin").val($.cookies.get('cutmin'));
		if($.cookies.get('cutmax')) $("#cutmax").val($.cookies.get('cutmax')); 
		if($.cookies.get('cut1')) $('.ui-slider-handle:eq(0)','#cut').css("left", $.cookies.get('cut1')); 
		if($.cookies.get('cut2')) $('.ui-slider-handle:eq(1)','#cut').css("left", $.cookies.get('cut2')); 
		if($.cookies.get('cut3')) $('.ui-slider-range','#cut').css("left", $.cookies.get('cut3')); 
		if($.cookies.get('cut4')) $('.ui-slider-range','#cut').css("width", $.cookies.get('cut4'));
		if($.cookies.get('cutmin') && $.cookies.get('cutmax')) couplemodify('cutmin', $("#cutmin").val(), 'cutmax', $("#cutmax").val()); 
		if($.cookies.get('colormin')) $("#colormin").val($.cookies.get('colormin')); 
		if($.cookies.get('colormax')) $("#colormax").val($.cookies.get('colormax'));
		if($.cookies.get('color1')) $('.ui-slider-handle:eq(0)','#color').css("left", $.cookies.get('color1')); 
		if($.cookies.get('color2')) $('.ui-slider-handle:eq(1)','#color').css("left", $.cookies.get('color2')); 
		if($.cookies.get('color3')) $('.ui-slider-range','#color').css("left", $.cookies.get('color3')); 
		if($.cookies.get('color4')) $('.ui-slider-range','#color').css("width", $.cookies.get('color4')); 
		if($.cookies.get('colormin') && $.cookies.get('colormax'))couplemodify('colormin', $("#colormin").val(), 'colormax', $("#colormax").val());
		if($.cookies.get('claritymin')) $("#claritymin").val($.cookies.get('claritymin')); 
		if($.cookies.get('claritymax')) $("#claritymax").val($.cookies.get('claritymax')); 
		if($.cookies.get('clarity1')) $('.ui-slider-handle:eq(0)','#clarity').css("left", $.cookies.get('clarity1')); 
		if($.cookies.get('clarity2')) $('.ui-slider-handle:eq(1)','#clarity').css("left", $.cookies.get('clarity2')); 
		if($.cookies.get('clarity3')) $('.ui-slider-range','#clarity').css("left", $.cookies.get('clarity3')); 
		if($.cookies.get('clarity4')) $('.ui-slider-range','#clarity').css("width", $.cookies.get('clarity4'));
		if($.cookies.get('claritymin') && $.cookies.get('claritymax')) couplemodify('claritymin', $("#claritymin").val(), 'claritymax', $("#claritymax").val());
		$.ajaxSetup({"async":true});
	}
	
	$("#searchresult").flexigrid({
		url: qipurl,
		dataType: 'json',
		colModel : [
			{display: 'Lot', name : 'lot', width : 10, sortable : false, align: 'left'},
			{display: '<span style="margin: 7px 0px -6px -2px;">Shape</span>', name : 'shape', width : 34, sortable : true, align: 'center'},
			{display: '<span style="margin: 7px 0px -6px -2px;">Carat</span>', name : 'carat', width : 35, sortable : true, align: 'center'},
			{display: '<span style="margin: 7px 0px -6px -2px;">Color</span>', name : 'color', width : 25, sortable : true, align: 'center'},
			{display: '<span style="margin: 7px 0px -6px -2px;">Clarity</span>', name : 'clarity', width : 30, sortable : true, align: 'center'},
			{display: '<span style="margin: 7px 0px -6px -2px;">Ratio</span>', name : 'ratio', width : 30, sortable : true, align: 'center'},
			{display: '<span style="margin: 7px 0px -6px -2px;">Cut</span>', name : 'cut', width : 25, sortable : true, align: 'center'},
			{display: '<span style="margin: 7px 0px -6px -2px;">Cert</span>', name : 'Cert', width : 20, sortable : true, align: 'center'},																
			{display: '<span style="margin: 7px 0px -6px -2px;">Polish</span>', name : 'polishrow', width : 30, sortable : true, align: 'center'},
			{display: '<span style="margin: 7px 0px -6px -2px;">Sym</span>', name : 'Sym', width : 25, sortable : false, align: 'center'},
			{display: '<span style="margin: 7px 0px -6px -2px;">Depth</span>', name : 'Depth', width : 25, sortable : false, align: 'center', hide: true},
			{display: '<span style="margin: 7px 0px -6px -2px;">Table</span>', name : 'Table', width : 20, sortable : true, align: 'center', hide: true},
			{display: '<span style="margin: 7px 0px -6px -2px;">Fluor</span>', name : 'Fluor', width : 22, sortable : true, align: 'center'},
			{display: '<span style="margin: 7px 0px -6px -2px;">$/crt</span>', name : '$/crt', width :35, sortable : true, align: 'center', hide: true},
			{display: '<span style="margin: 7px 0px -6px -2px;">Price</span>', name : 'Price', width : 65, sortable : true, align: 'left'},
			{display: '<span style="margin: 7px 0px -6px -2px;">Fancy</span>', name : 'Fancy', width : 40, sortable:true,align:'left'},
			{display: '<span style="margin: 7px 0px -6px -2px;">Intensity</span>', name : 'Intensity', width : 50, sortable:true,align:'left'},
			{display: '<span style="margin: 7px 0px -6px -2px;">Overtone</span>', name : 'Overtone', width : 50, sortable:true,align:'left'},
			{display: '<span style="margin: 7px 0px -6px -2px;">View</span>', name : 'Detail', width : 30, sortable : true, align: 'center'},
			{display: '<span style="margin: 7px 0px -6px -2px;">Stock</span>', name : 'Stock', width : 65, sortable : true, align: 'center', hide: true},
			{display: '<span style="margin: 7px 0px -6px -2px;">Atlas ID</span>', name : 'Atlas ID', width : 65, sortable : true, align: 'center', hide: true},		  
		],
		/*colModel : [
			{display: 'Lot', name : 'lot', width : 110, sortable : false, align: 'left', hide: true},
			{display: 'Shape', name : 'shape', width : 70, sortable : true, align: 'center'},
			{display: 'Carat', name : 'carat', width : 55, sortable : true, align: 'center'},
			{display: 'Color', name : 'color', width : 55, sortable : true, align: 'center'},
			{display: 'Clarity', name : 'clarity', width : 55, sortable : true, align: 'center'},
			{display: 'Price', name : 'price', width : 90, sortable : true, align: 'center'},			
			{display: 'Ratio', name : 'ratio', width : 30, sortable : true, align: 'center'},
			{display: 'Flurosence', name : 'Flour', width : 50, sortable : true, align: 'center',hide: true},
			{display: 'Cut', name : 'cut', width : 70, sortable : true, align: 'center'},																		
			{display: 'Depth', name : 'Depth', width : 45, sortable : true, align: 'center',hide: true},
			{display: 'Polish', name : 'Polish', width : 45, sortable : true, align: 'center',hide: true},
			{display: 'Table%', name : 'TablePercent', width : 45, sortable : true, align: 'center',hide: true},
			{display: 'Culet', name : 'Culet', width : 45, sortable : true, align: 'center'},
			{display: 'Cert', name : 'Cert', width : 45, sortable : true, align: 'center'},
			{display: 'Symmetry', name : 'Sym', width : 40, sortable : false, align: 'center',hide: true},
			{display: 'Price/Carat', name : 'pricepercrt', width : 50, sortable : false, align: 'center',hide: true}
		],*/
		sortname: "price",
		sortorder: "asc",
		usepager: true,
		title: '<h1 class="pageheader">Diamonds Search Result</h1>',
		useRp: true,
		rp: 25,
		showTableToggleBtn: false,
		striped:false,
		width: 770,
		height: "auto",
		onSuccess : function() {
			$("#ds_details_tip12_cursor,#ds_details_tip12").hide();
			$("tr", "#searchresult").mouseover(function(e) {
				if( !$('#ds_details_tip12').is(":visible") ) {
					var $cRow = $(this);
					var str = $cRow.find("input[type='checkbox']").val();
					
					if(false){
						var lnk = "http://icejeweler.seowebdirect.com/diamonds/searchsidestone/" + str + "/addsidestone/false/" + style + "/" + stock; 
					}
					else{
						var lnk = "http://icejeweler.seowebdirect.com/searchsidestone/" + str + "/addsidestone"; 
					}
					$('#ds_details_content').show();
					//$('#viewid').html('<a id="detail_view_button" class="view_link floatLeft ds_sprite_icons sprite-but_sm_b_viewdetails" href="' + url + '"></a>');
					$('#viewid').html("<a href='#' onclick='viewDiamondDetails(" + str +",'',false)' class='blue search'>View Details</a>");
					$('#certification').html('<a href="javascript:void(0);" class="main-cert-selection ds_overlay_cert_link" id="main-cert-selection" onclick="viewChart(\'+lot+\')">View</a>');
					//$('#dstkn').html(str);
					$('#dstkn').html( $cRow.find("td:eq(0)").text() );
					$('#addtoring').html('<a data-action="add" data-baseurl="/byor.jsp?action=add&amp;forceStep=STYLE_STEP" rel="ajax-transition" href="' + lnk + '" class="ajax-transition floatLeft ds_sprite_icons sprite-but_sm_g_addtoring" id="detail_add_button"><span></span></a>');
					$('#dshape').html( $cRow.find("td:eq(1)").text() );
					$('#dcarat').html( $cRow.find("td:eq(2)").text() );
					$('#dcolor').html( $cRow.find("td:eq(3)").text() );
					$('#dslarity').html( $cRow.find("td:eq(4)").text() );
					$('#dprice').html( $cRow.find("td:eq(5)").text() );
					$('#dratio').html( $cRow.find("td:eq(6)").text() );
					$('#dcut').html( $cRow.find("td:eq(7)").text() );
					$('#dculet').html( $cRow.find("td:eq(12)").text() );
					$('#dcert').html( $cRow.find("td:eq(13)").text() );
					$('#dfcolor').html( $cRow.find("td:eq(11)").text() );
					$('#dintens').html( $cRow.find("td:eq(12)").text() );
					$('#dovertone').html( $cRow.find("td:eq(13)").text() );
					$('#ddetail').html( $cRow.find("td:eq(14)").text() );
					$("#cert_lab_span").html( $cRow.find("td:eq(13)").text() + " Report" );
					$("#detail_add_button").attr("href", base_url + "diamonds/searchsidestone/" + str + "/addsideston")

					var posx = $("#searchresult").offset().left * 1 + parseInt( $("#searchresult").width() ) + 25;
					var posy = $("#ds_details_tip12").offset().top;
					$("#ds_details_tip12").css({"left":posx+"px","top":(parseInt(e.pageY)-96)+"px"});
					$("#ds_details_tip12_cursor").css({"left":(posx-11)+"px","top":(parseInt(e.pageY))+"px","z-index":1});
					$('#ds_details_tip12,#ds_details_tip12_cursor').show()
					$("tr", "#searchresult").mouseout(function(e) {
						var minx = (parseInt($('#ds_details_tip12').css("left" ).replace("px","")) - 30);
						var maxx = (parseInt($('#ds_details_tip12').css("left" ).replace("px","")) + $('#ds_details_tip12').width());
						var miny = parseInt($('#ds_details_tip12').css("top" ).replace("px",""));
						var maxy = (parseInt($('#ds_details_tip12').css("top" ).replace("px","")) + $('#ds_details_tip12').height());
						if( e.pageX < minx || e.pageX > maxx || e.pageY < miny || e.pageY > maxy ) $('#ds_details_tip12,#ds_details_tip12_cursor').hide();
					});
				}
			});
		}
	});
														 
	$(".flexigrid .bDiv").height(418);
	$(".flexigrid .nDiv").height(418);
	$(".flexigrid .hGrip").height(418);	
  
});

$(function(){
	if($("#polish").is(":checked")) { showhide('advancesearch', 'true');showhiderow('polish','polishrow', 'polis',0,4,8); }
	if($("#symmetry").is(":checked")) { showhide('advancesearch', 'true');showhiderow('symmetry','symmetryrow','symmet',0,4,12); }
	if($("#depthx").is(":checked")) { showhide('advancesearch', 'true');showhiderow('depthx','depthrow','depth',0,100,7); }
	if($("#tablex").is(":checked")) { showhide('advancesearch', 'true');showhiderow('tablex','tablerow','table',0,100,9); }
	if($("#fluorescence").is(":checked")) { showhide('advancesearch', 'true');showhiderow('fluorescence','flurorow','fluro',0,5,10); }
	/*if($("#pricePerCarat").is(":checked") { showhide('advancesearch', 'true');showhiderow('pricePerCarat','pricePerCaratrow','pricePerCarat',<pp echo $minpricepercrt>,<pp echo $maxpricepercrt >,13); }*/
});

$(function(){
	if($("#polish").is(":checked")) { showhide('advancesearch', 'true');showhiderow('polish','polishrow', 'polis',0,4,8); }
	if($("#symmetry").is(":checked")) { showhide('advancesearch', 'true');showhiderow('symmetry','symmetryrow','symmet',0,4,12); }
	if($("#depthx").is(":checked")) { showhide('advancesearch', 'true');showhiderow('depthx','depthrow','depth',0,100,7); }
	if($("#tablex").is(":checked")) { showhide('advancesearch', 'true');showhiderow('tablex','tablerow','table',0,100,9); }
	if($("#fluorescence").is(":checked")) { showhide('advancesearch', 'true');showhiderow('fluorescence','flurorow','fluro',0,5,10); }
	/*if($("#pricePerCarat").is(":checked")) { showhide('advancesearch', 'true');showhiderow('pricePerCarat','pricePerCaratrow','pricePerCarat',<pp echo $minpricepercrt>,<pp echo $maxpricepercrt >,13); }*/
});	 