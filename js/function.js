function couplemodifyresult(e, t, a, s) {
    $("#slideblocker").show(),
        (urllink = base_url + "site/setsession/" + e + "/" + t),
        $.post(urllink, function (e) {
            (urllink = base_url + "site/setsession/" + a + "/" + s),
                $.post(urllink, function (e) {
                    couplesearchdiamonds();
                });
        });
}
function show_collection_block(e) {
    $("#" + e).show();
}
function header_search_field() {
    $(".search_input_field").addClass("set_header_field");
}
function add_to_cart_form(e, t) {
    (document.getElementById("form_" + t).action = e), document.getElementById("form_" + t).submit();
}
function set_page_location(e) {
    window.location = e;
}
function set_option_page_link(e) {
    window.location = e;
}
function set_dropdown_link(e) {
    window.location = e;
}
function search_diamond_via_id() {
    setsession("diamnd_search", $("#diamnd_search").val()), couplesearchdiamonds();
}
function hide_block(e) {
    $("#" + e).hide();
}
function submitCartForm(e, t) {
    (document.getElementById("form_" + t).action = e), document.getElementById("form_" + t).submit();
}
function set_shipping_method(e) {
    var t = $("#items_total_price").val();
    $.ajax({
        type: "POST",
        url: base_url + "shoppingbasket/calc_shipping_charges/" + e + "/" + t,
        success: function (e) {
            $("#item_total_price").html(e);
        },
        error: function () {},
    });
}
function set_sliders_options(e) {
    $("#" + e + " .noUi-origin").addClass("set_slider_bg"), $("#" + e + " .noUi-handle").addClass("slider_handle_bg"), disable_toggle_btn(e);
}
function disable_toggle_btn(e) {
    $("." + e + ":first-child").show(), $("." + e + ":last-child").hide();
}
function show_on_off(e) {
    $("." + e).toggle();
}
function add_slider_bgclass(e) {
    $("#" + e + " .noUi-origin").addClass("set_slider_bg"), $("#" + e + " .noUi-handle").addClass("slider_handle_bg");
}
function remove_slider_bgclass(e) {
    $("#" + e + " .noUi-origin").removeClass("set_slider_bg"), $("#" + e + " .noUi-handle").removeClass("slider_handle_bg");
}
function button_next(e) {
    $("#" + e + " .active_view")
        .removeClass("active_view")
        .addClass("oldActive"),
        $(".oldActive").is(":last-child") ? $("#" + e + " .sp:nth-of-type(1)").addClass("active_view") : $(".oldActive").next().addClass("active_view"),
        $(".oldActive").removeClass("oldActive"),
        $("#" + e + " .sp").fadeOut(),
        $(".active_view").fadeIn();
}
function button_previous(e) {
    $("#" + e + " .active_view")
        .removeClass("active_view")
        .addClass("oldActive"),
        $(".oldActive").is(":first-child")
            ? $("#" + e + " .sp")
                  .last()
                  .addClass("active_view")
            : $(".oldActive").prev().addClass("active_view"),
        $(".oldActive").removeClass("oldActive"),
        $("#" + e + " .sp").fadeOut(),
        $(".active_view").fadeIn();
}
function getCollectionResult() {
    var e = base_url + "heartdiamond/getCollectionResult/";
    $.facebox('<center><img src="' + base_url + 'images/loading.gif" border="0" alt="loading"></center>'),
        $.ajax({
            type: "POST",
            url: decodeURI(e),
            success: function (e) {
                $("#searchresult").html(e), $.facebox.close(), (window.location = base_url + "engagement/engagement_ring_settings/0/addtoring#paginat_st");
            },
            error: function () {
                alert("Error ");
            },
        });
}
function getCollectionRings(e, t) {
    var a = base_url + "heartdiamond/getCollectionRings/" + e + "/" + t;
    $("#searchresult").html('<div style="margin: 100px 0px 0px 300px; "><img src="' + base_url + 'images/loading.gif"></div>'),
        $("#vprod_page_limit").html(
            'View Products: <a href="#javascript" onclick="getCollectionRings(\'' +
                e +
                "', '9')\">9</a> | <a href=\"#javascript\" onclick=\"getCollectionRings('" +
                e +
                "', '27')\">27</a> | <a href=\"#javascript\" onclick=\"getCollectionRings('" +
                e +
                "', '54')\">54</a>"
        ),
        $.ajax({
            type: "POST",
            url: decodeURI(a),
            success: function (e) {
                $("#searchresult").html(e), (window.location = base_url + "engagement/engagement_ring_settings/0/addtoring#paginat_st");
            },
            error: function () {
                alert("Error ");
            },
        });
}
function set_price_value() {
    var e = $("#searchminprice").val().replace("$", ""),
        t = $("#searchmaxprice").val().replace("$", ""),
        a = "$" + numeral(e).format("0,0"),
        s = "$" + numeral(t).format("0,0");
    $("#searchminprice").val(a), $("#searchmaxprice").val(s);
}
function set_input_fields_value(e, t) {
    var a = $("#" + e)
            .val()
            .replace("%", ""),
        s = $("#" + t)
            .val()
            .replace("%", ""),
        i = numeral(a).format("0") + "%",
        n = numeral(s).format("0") + "%";
    $("#" + e).val(i), $("#" + t).val(n);
}
function set_percent_value(e, t) {
    var a =
            $("#" + e)
                .val()
                .replace("%", "") + "%",
        s =
            $("#" + t)
                .val()
                .replace("%", "") + "%";
    $("#" + e).val(a), $("#" + t).val(s);
}
function show_number_count(e, t, a) {
    $.ajax({
        type: "POST",
        url: base_url + "testengagementrings/plus_count/" + t + "/" + a,
        success: function (t) {
            $("#" + e + " .view_count").html(t);
        },
        error: function () {},
    });
}
function get_diamond_shape() {
    $.ajax({
        type: "POST",
        url: base_url + "diamonds/get_diamond_shape",
        success: function (e) {
            $("#view_diamond_shape").html(e);
        },
        error: function () {},
    });
}
function set_shape_id(e) {
    return $(".diamond-shape ul li#" + e).hasClass("selected") ? e + "_" : "";
}
function setDiamdShape(e, t, a) {
    var s = "";
    seActivClassID(e, t, a);
    var i,
        n,
        l = ["B", "H", "E", "PR", "R", "O", "M", "AS", "P", "C"];
    for (i = 0; i <= l.length; i++) "" !== (n = set_shape_id(l[i])) && (s += n);
    setsession("shape", "" != s ? s : ""), get_diamond_shape(), couplesearchdiamonds();
}
function seActivClassID(e, t, a) {
    var s = base_url + "img/unitedimg_sv/";
    $(".diamond-shape ul li#" + e).hasClass("selected") || $(".smalShapes ul li#" + e).hasClass("selected1")
        ? ($(".diamond-shape ul li#" + e).removeClass("selected"), $(".smalShapes ul li#" + e).removeClass("selected1"), $(".smalShapes ul li#" + e + " a img").attr("src", s + t))
        : ($(".diamond-shape ul li#" + e).addClass("selected"), $(".smalShapes ul li#" + e).removeClass("selected"), $(".smalShapes ul li#" + e).addClass("selected1"), $(".smalShapes ul li#" + e + " a img").attr("src", s + a));
    for (var i = ["round_sic", "princes_sic", "cushion_sic", "radiant_sic", "emearld_sic", "pear_sic", "oval_sic", "asscher_sic", "marquise_sic", "heart_sic"], n = 0; n < i.length; n++)
        if ($(".smalShapes ul li").hasClass(i[n])) {
            var l = $(".smalShapes ul li." + i[n]).attr("id");
            $(".smalShapes ul li#" + l + " a img").attr("src", s + i[n] + ".jpg"), $(".smalShapes ul li#" + l).removeClass(i[n]);
        }
}
function setClassID(e, t) {
    $("#" + e).hasClass(t) ? $("#" + e).removeClass(t) : $("#" + e).addClass(t);
}
function addToCartSubmitForm(e) {
    (document.getElementById("form1").action = e), document.getElementById("form1").submit();
}
function getOptionLink(e) {
    windlow.location = e;
}
function slidersearchdiamondslist() {
    jQuery("#facebox").show(),
        $("#searchresult").html("&nbsp;"),
        setTimeout(function () {
            $("#searchresult").flexReload();
        }, 4e3);
}
function viewDiamondDtBlock() {
    $("#diamond_more_detail").show(), $(".view_more_detail").hide();
}
function printBlock(e) {
    var t = document.body.innerHTML,
        a = document.getElementById(e).innerHTML;
    (document.body.innerHTML = a), window.print(), (document.body.innerHTML = t);
}
function submitPostForm(e) {
    document.getElementById(e).submit();
}
function rdLink(e) {
    window.document.location.href = document.getElementById(e).value;
}
function viewPendantDiamondDetail(e, t, a, diamond_image, s, i, diamond_shape) {
    // Hilangkan protokol
    diamond_image = diamond_image.replace(/^https?:\/\//, "");

    console.log("di js isi dari diamond image = " + diamond_image);

    // Gunakan query string untuk diamond_image
    const url = base_url + e + "/viewPendantsDiamondDetail/" + t + "/" + a + "/" + s + "/" + i +
                "?diamond_image=" + encodeURIComponent(diamond_image) +
                (diamond_shape ? "&diamond_shape=" + encodeURIComponent(diamond_shape) : "");

    $("#defaults_button").css("display", "none");
    $("#vdiamond_detail").html('<div class="loading_text">Loading.....</div>');

    $.ajax({
        type: "POST",
        url: decodeURI(url),
        success: function (e) {
            $("#vdiamond_detail").html(e);
        },
        error: function () {
            alert("Error");
        }
    });
}
function closeDetail() {
    $("#vdiamond_detail").html(""), $("#defaults_button").show();
}
function setChainSize(e) {
    $("#chain_field").val(e), $(".chain_rowst").html(e + " in Chain Size"), $("#chainRow").hide();
}
function showChainRow() {
    $(".chain_rowst").html("Chain Length"), $("#chainRow").show(), $("#chain_field").val("");
}
function showRingMetal(e) {
    $(".chain_rowst").html(e), $("#chainRow").show(), $("#chain_field").val("");
}
function setRingSize(e) {
    $("#chain_field").val(e), $(".chain_rowst").html(e + " in Ring Size"), $("#ringRow,#ringRow2").hide();
}
function showRingRow() {
    $(".chain_rowst").html("US Ring Sizes"), $("#ringRow,#ringRow2").show(), $("#chain_field").val("");
}
function couplesearchdiamonds() {
    $("#searchresult").html("&nbsp;"), $("#searchresult").flexReload();
}
function searchdiamonds() {
    $("#searchresult").html("&nbsp;"), $("#searchresult").flexReload();
}
function setShapeValue(e) {
    var t, a;
    $("#" + e).toggleClass("active_shape"),
        (a = ""),
        $(".diamond_shapes li").each(function () {
            (t = $(this).attr("id")), $("#" + t).hasClass("active_shape") && (a += t + "_");
        }),
        setsession("shape", a),
        couplesearchdiamonds();
}
function setRectangleBox(e, t, a, s) {
    var i, n;
    $("#" + e).toggleClass(a),
        (n = ""),
        $("." + t + " div").each(function () {
            (i = $(this).attr("id")), $("#" + i).hasClass(a) && (n += i + "_");
        }),
        setsession(s, n),
        couplesearchdiamonds();
}
function showAdvancedSearch() {
    $("#standard_ic").removeClass("activelink"), $("#advanced_ic").addClass("activelink"), $("#advanced_search").show();
}
function showStandardSearch() {
    $("#standard_ic").addClass("activelink"), $("#advanced_ic").removeClass("activelink"), $("#advanced_search").hide();
}
function setShapeInCenterStone(e) {
    $("#" + e)
        .parent()
        .hasClass("activeShape")
        ? ($("#" + e)
              .parent()
              .removeClass("activeShape"),
          $("#" + e)
              .parent()
              .addClass("currShape"))
        : ($("#" + e)
              .parent()
              .addClass("activeShape"),
          $("#" + e)
              .parent()
              .removeClass("currShape"));
    var t = "";
    $("#B_sh").parent().hasClass("activeShape") && (t += "B_"),
        $("#H_sh").parent().hasClass("activeShape") && (t += "H_"),
        $("#E_sh").parent().hasClass("activeShape") && (t += "E_"),
        $("#PR_sh").parent().hasClass("activeShape") && (t += "PR_"),
        $("#R_sh").parent().hasClass("activeShape") && (t += "R_"),
        $("#O_sh").parent().hasClass("activeShape") && (t += "O_"),
        $("#M_sh").parent().hasClass("activeShape") && (t += "M_"),
        $("#AS_sh").parent().hasClass("activeShape") && (t += "AS_"),
        $("#P_sh").parent().hasClass("activeShape") && (t += "P_"),
        $("#C_sh").parent().hasClass("activeShape") && (t += "C_"),
        setsession("shape", t);
}
function postComents() {
    $("#postcoment_form").show(), $("#vcomments_list").hide();
}
function emptyCompareList() {
    return (
        (urllink = base_url + "diamonds/emptyCompareList/"),
        $.ajax({
            type: "POST",
            url: urllink,
            success: function (e) {
                $("#comprForm").submit();
            },
            error: function () {
                alert("Error ");
            },
        }),
        !1
    );
}
function earing_compare_diamond_list(e, t, a, s, i) {
    urllink = base_url + "diamonds/listComparedDimaond/" + e + "/" + t + "/" + a + "/" + s + "/" + i;
    var n = document.diamondList,
        l = $(n).serialize();
    return (
        $("#comparedResult").html('<div style="margin: 0px auto; "><img src="' + base_url + 'images/loading.gif"></div>'),
        $.ajax({
            type: "POST",
            url: urllink,
            data: l,
            success: function (e) {
                $("#comparedResult").html(e);
            },
        }),
        !1
    );
}
function listComparedDimaond(e, t, a, s) {
    urllink = base_url + "diamonds/listComparedDimaond/" + e + "/" + t + "/" + a + "/" + s;
    var i = document.diamondList,
        n = $(i).serialize();
    return (
        $("#comparedResult").html('<div style="margin: 0px auto; "><img src="' + base_url + 'images/loading.gif"></div>'),
        $.ajax({
            type: "POST",
            url: urllink,
            data: n,
            success: function (e) {
                $("#comparedResult").html(e);
            },
        }),
        !1
    );
}
function modifyresult(e, t) {
    $("#facebox").show(),
        (urllink = base_url + "site/setsession/" + e + "/" + t),
        $.ajax({
            type: "POST",
            url: urllink,
            success: function (e) {
                searchdiamonds();
            },
            error: function () {
                alert("Error ");
            },
        });
}
function pagPrint() {
    window.print();
}
function setDiamondTabs(e, t) {
    for (var a = new Array("diamondDetail", "similarDiamod", "diamondPolicies"), s = new Array("dmdetail", "smdiamond", "dmpolicies"), i = 0; i < 3; i++)
        a[i] === e ? ($("#" + e).show(), $("#" + t).addClass("activeBg")) : ($("#" + a[i]).hide(), $("#" + s[i]).removeClass("activeBg")), 0;
}
function setsession(e, t) {
    if (t === undefined || t === null || t === '' || (typeof t === 'number' && isNaN(t)) || t + '' === 'NaN') {
        return; // silently skip invalid values
    }
    (urllink = base_url + "site/setsession/" + e + "/" + t), $.ajax({ type: "POST", url: urllink, success: function (e) {}, error: function () {} });
}
function changeEaringSetting(id_value) {
	//var metaList = '';
	var platin, whgold, ylgold,rdsh,prsh,rg_showall,rg_499,rg_999,rg_1999,rg_2999,rg_3000,urllink,shape_valu,setmetal;
	
	checkSelectedClass(id_value);
	
	platin = ($('#platinum').parent().hasClass('metalList') ? 'platinum' : 'false' );
	whgold = ($('#whitegold').parent().hasClass('metalList') ? '18kwhitegold' : 'false' );
	ylgold = ($('#yellowgold').parent().hasClass('metalList') ? '18kyellowgold' : 'false' );
	
	rdsh = ($('#rdShape').parent().hasClass('metalList') ? 'B' : 'false' );
	prsh = ($('#prShape').parent().hasClass('metalList') ? 'PR' : 'false' );
shape_valu = '';

if ($('#pear').parent().hasClass('metalList')) shape_valu += '_Pear';
if ($('#oval').parent().hasClass('metalList')) shape_valu += '_Oval';
if ($('#marquise').parent().hasClass('metalList')) shape_valu += '_Marquise';
if ($('#heart').parent().hasClass('metalList')) shape_valu += '_Heart';
if ($('#emerald').parent().hasClass('metalList')) shape_valu += '_Emerald';
if ($('#trillion').parent().hasClass('metalList')) shape_valu += '_Trillion';
if ($('#rdShape').parent().hasClass('metalList')) shape_valu += '_Round';
if ($('#prShape').parent().hasClass('metalList')) shape_valu += '_Princess';
	
	setmetal = '';

if ($('#platinum').parent().hasClass('metalList')) setmetal += '_PLAT';
if ($('#PDIUM').parent().hasClass('metalList')) setmetal += '_PDIUM';
if ($('#14KG').parent().hasClass('metalList')) setmetal += '_14KG';
if ($('#14KP').parent().hasClass('metalList')) setmetal += '_14KP';
if ($('#14KW').parent().hasClass('metalList')) setmetal += '_14KW';
if ($('#14KY').parent().hasClass('metalList')) setmetal += '_14KY';
if ($('#18KG').parent().hasClass('metalList')) setmetal += '_18KG';
if ($('#18KP').parent().hasClass('metalList')) setmetal += '_18KP';
if ($('#whitegold').parent().hasClass('metalList')) setmetal += '_18KW';
if ($('#yellowgold').parent().hasClass('metalList')) setmetal += '_18KY';
	
	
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
    url: urllink,
   
    success: function(response) {
        $('#earingresult').html(response);
    },
    error: function(err) {
        console.log(err.responseText); // 🔥 debug
    }
});
	
}
	
	
function changeEaringSetting111(e) {
    var t, a, s, i, n, l, r, c, o, d, u, h, m, g;
    checkSelectedClass(e),
        (t = $("#platinum").parent().hasClass("metalList") ? "platinum" : "false"),
        (a = $("#whitegold").parent().hasClass("metalList") ? "18kwhitegold" : "false"),
        (s = $("#yellowgold").parent().hasClass("metalList") ? "18kyellowgold" : "false"),
        (i = $("#rdShape").parent().hasClass("metalList") ? "B" : "false"),
        (n = $("#prShape").parent().hasClass("metalList") ? "PR" : "false"),
        (m = $("#pear").parent().hasClass("metalList") ? "_Pear" : "false"),
        (m += $("#oval").parent().hasClass("metalList") ? "_Oval" : "false"),
        (m += $("#marquise").parent().hasClass("metalList") ? "_Marquise" : "false"),
        (m += $("#heart").parent().hasClass("metalList") ? "_Heart" : "false"),
        (m += $("#emerald").parent().hasClass("metalList") ? "_Emerald" : "false"),
        (m += $("#trillion").parent().hasClass("metalList") ? "_Trillion" : "false"),
        (m += $("#rdShape").parent().hasClass("metalList") ? "_Round" : "false"),
        (m += $("#prShape").parent().hasClass("metalList") ? "_Princess" : "false"),
        (g = $("#platinum").parent().hasClass("metalList") ? "_PLAT" : "false"),
        (g += $("#PDIUM").parent().hasClass("metalList") ? "_PDIUM" : "false"),
        (g += $("#14KG").parent().hasClass("metalList") ? "_14KG" : "false"),
        (g += $("#14KP").parent().hasClass("metalList") ? "_14KP" : "false"),
        (g += $("#14KW").parent().hasClass("metalList") ? "_14KW" : "false"),
        (g += $("#14KY").parent().hasClass("metalList") ? "_14KY" : "false"),
        (g += $("#18KG").parent().hasClass("metalList") ? "_18KG" : "false"),
        (g += $("#18KP").parent().hasClass("18KP") ? "_18KP" : "false"),
        (g += $("#whitegold").parent().hasClass("metalList") ? "_18KW" : "false"),
        (g += $("#yellowgold").parent().hasClass("metalList") ? "_18KY" : "false"),
        (l = $("#range_showall").parent().hasClass("metalList") ? "show_all" : "false"),
        (r = $("#range_499").parent().hasClass("metalList") ? "0-499" : "false"),
        (c = $("#range_999").parent().hasClass("metalList") ? "500-999" : "false"),
        (o = $("#range_1999").parent().hasClass("metalList") ? "1000-1999" : "false"),
        (d = $("#range_2999").parent().hasClass("metalList") ? "2000-2999" : "false"),
        (u = $("#range_3000").parent().hasClass("metalList") ? "3000" : "false"),
        (h = base_url + "jewelry/setEaringStyles/" + t + "/" + a + "/" + s + "/" + i + "/" + n + "/" + l + "/" + r + "/" + c + "/" + o + "/" + d + "/" + u + "/" + m + "/" + g),
        $("#earingresult").html('<div style="margin: 0px auto; "><img src="' + base_url + 'images/loading.gif"></div>'),
        $.ajax({
            type: "POST",
            url: h,
            success: function (e) {
                $("#earingresult").html(e);
            },
            error: function () {
                alert("Error ");
            },
        });
}
function checkSelectedClass(e) {
    $("#" + e)
        .parent()
        .hasClass("metalList")
        ? ($("#" + e)
              .parent()
              .removeClass("metalList"),
          $("#" + e)
              .parent()
              .addClass("blankCheckbox"))
        : ($("#" + e)
              .parent()
              .addClass("metalList"),
          $("#" + e)
              .parent()
              .removeClass("blankCheckbox"));
}
function Z() {
    $("#searchresult").html("&nbsp;"), $("#searchresult").flexReload();
}
function toggleopacity(e, t) {
    var a = "";
    ($("#SG_icon").parent().hasClass("selected") || $("#SG").is(":checked")) && (a += "SG_"),
        ($("#SL_icon").parent().hasClass("selected") || $("#SL").is(":checked")) && (a += "SL_"),
        ($("#RD_icon").parent().hasClass("selected") || $("#B").is(":checked")) && (a += "B_"),
        ($("#RA_icon").parent().hasClass("selected") || $("#R").is(":checked")) && (a += "R_"),
        ($("#PR_icon").parent().hasClass("selected") || $("#PR").is(":checked")) && (a += "PR_"),
        ($("#CU_icon").parent().hasClass("selected") || $("#C").is(":checked")) && (a += "C_"),
        ($("#AS_icon").parent().hasClass("selected") || $("#AS").is(":checked")) && (a += "AS_"),
        ($("#HS_icon").parent().hasClass("selected") || $("#H").is(":checked")) && (a += "H_"),
        ($("#EC_icon").parent().hasClass("selected") || $("#E").is(":checked")) && (a += "E_"),
        ($("#MQ_icon").parent().hasClass("selected") || $("#M").is(":checked")) && (a += "M_"),
        ($("#OV_icon").parent().hasClass("selected") || $("#O").is(":checked")) && (a += "O_"),
        ($("#PS_icon").parent().hasClass("selected") || $("#P").is(":checked")) && (a += "P_"),
        t ? (modifyresult("shape", a), "B_" == a ? $("#searchresult").flexToggleCol(6, !1) : $("#searchresult").flexToggleCol(6, !0)) : setsession("shape", a);
}
function viewThreestoneRingsDetails(e, t, a, s) {
    (urllink = base_url + "site/threestoneringdetails/" + e + "/" + t + "/" + a + "/" + s),
        $.ajax({
            type: "POST",
            url: urllink,
            success: function (e) {
                $.facebox("<div >" + e + "</div>");
            },
            error: function () {
                alert("Error ");
            },
        });
}
function viewChart(e) {
    (urllink = base_url + "diamonds/viewchart/" + e),
        $.ajax({
            type: "POST",
            url: urllink,
            success: function (e) {
                $.facebox('<div style="width: 880px">' + e + "</div>");
            },
            error: function () {
                alert("Error ");
            },
        });
}
function viewDiamondDetails(e, t, a, s) {
    (urllink = base_url + "diamonds/diamonddetailsajax/" + e + "/" + t + "/" + a),
        "toearring" == t && (urllink = base_url + "jewelry/earringdiamondsajax/" + e + "/" + s + "/" + a + "/" + t),
        $.ajax({
            type: "POST",
            url: urllink,
            success: function (e) {
                $.facebox('<div style="width: 850px">' + e + "</div>");
            },
            error: function () {
                alert("Error ");
            },
        });
}
function rdPage(e) {
    window.location = e;
}
function viewSidestoneDetails(e, t, a, s, i) {
    (urllink = base_url + "diamonds/sidestonedetailsajax/" + e + "/" + t + "/" + a + "/" + s + "/" + i),
        $.ajax({
            type: "POST",
            url: urllink,
            success: function (e) {
                $.facebox('<div style="width: 530px">' + e + "</div>");
            },
            error: function () {
                alert("Error ");
            },
        });
}
function viewRingsDetails(e, t) {
    (urllink = base_url + "site/ringdetails/" + e + "/false/" + t),
        $.ajax({
            type: "POST",
            url: urllink,
            success: function (e) {
                $.facebox("<div >" + e + "</div>");
            },
            error: function () {
                alert("Error ");
            },
        });
}
function viewproductDetails(e, t) {
    (urllink = base_url + "site/productdetails/" + e + "/false/" + t),
        $.ajax({
            type: "POST",
            url: urllink,
            success: function (e) {
                $.facebox("<div >" + e + "</div>");
            },
            error: function () {
                alert("Error ");
            },
        });
}
function viewproductDetails2(e, t) {
    (urllink = base_url + "site/productdetails/" + e + "/false/" + t),
        $.ajax({
            type: "POST",
            url: urllink,
            success: function (e) {
                $.facebox("<div >" + e + "</div>");
            },
            error: function () {
                alert("Error ");
            },
        });
}
function viewearringdiamonddetails(e) {
    (urllink = base_url + "jewelry/earringdiamondsajax/" + e),
        $.ajax({
            type: "POST",
            url: urllink,
            success: function (e) {
                $.facebox('<div style="width: 520px">' + e + "</div>");
            },
            error: function () {
                alert("Error ");
            },
        });
}
function changeslider(e, t, a) {
    $("#" + e).slider("moveTo", t, a);
}
function checkMinMaxPrice(e, t, a, s, i) {
    (id = e.id),
        "min" == i && (parseFloat($("#" + id).val()) < 0 || parseFloat($("#" + id).val()) > parseFloat($("#" + t).val()) ? ($("#" + id).val(0), setsession("searchminprice", 0)) : setsession("searchminprice", e.value)),
        "max" == i && (parseFloat($("#" + id).val()) > 1e6 || parseFloat($("#" + id).val()) < parseFloat($("#" + t).val()) ? ($("#" + id).val(1e6), setsession("searchmaxprice", 1e6)) : setsession("searchmaxprice", e.value));
}
function showhide(e, t) {
    "true" == t && ($("#" + e).show(), $("#expand").hide(), $("#minimize").show()), "false" == t && ($("#" + e).hide(), $("#expand").show(), $("#minimize").hide());
}
function show_diamond_cols(e) {
    $("#searchresult").flexToggleCol(e, !0),
        $(".flexigrid").width($(".flexigrid").width() + 40),
        $(".flexigrid .bDiv").height($(".flexigrid .bDiv").height() + 70),
        $(".flexigrid .nDiv").height($(".flexigrid .nDiv").height() + 70),
        $(".flexigrid .hGrip").height($(".flexigrid .hGrip").height() + 70);
}
function hide_diamond_cols(e, t, a, s) {
    modifyresult(e + "min", t),
        modifyresult(e + "max", a),
        $("#searchresult").flexToggleCol(s, !1),
        $(".flexigrid").width($(".flexigrid").width() - 40),
        $(".flexigrid .bDiv").height($(".flexigrid .bDiv").height() - 70),
        $(".flexigrid .nDiv").height($(".flexigrid .nDiv").height() - 70),
        $(".flexigrid .hGrip").height($(".flexigrid .hGrip").height() - 70);
}
function showhiderow(e, t, a, s, i, n) {
    1 == document.getElementById(e).checked
        ? $("#" + t).show()
        : ($("#" + t).hide(),
          modifyresult(a + "min", s),
          modifyresult(a + "max", i),
          $("#searchresult").flexToggleCol(n, !1),
          $(".flexigrid").width($(".flexigrid").width() - 40),
          $(".flexigrid .bDiv").height($(".flexigrid .bDiv").height() - 70),
          $(".flexigrid .nDiv").height($(".flexigrid .nDiv").height() - 70),
          $(".flexigrid .hGrip").height($(".flexigrid .hGrip").height() - 70));
}
function showlist(e) {
    $("#add_diamond_list").show();
}
function hidelist(e) {
    $("#add_diamond_list").hide();
}
function showhide1(e, t, a, s) {
    "true" == t && ($("#" + e).show(), $("#" + a).hide(), $("#" + s).show()), "false" == t && ($("#" + e).hide(), $("#" + a).show(), $("#" + s).hide());
}
function showdescription(e, t, a, s, i) {
    "true" == t && ($("#" + e).show(), $("#" + s).hide(), $("#" + a).hide(), $("#" + i).show()), "false" == t && ($("#" + e).hide(), $("#" + s).show(), $("#" + a).show(), $("#" + i).hide());
}
function getdiamondlot(e) {
    return alert("ndlkdsflkds"), e;
}

function getringresults(page , rp, orderby){
		
		 lot = $('#hlot').val()
		// alert(lot);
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
                $.facebox('<center><img src="' + base_url + 'images/loading.gif" border="0" alt="loading"></center>');
	     var requestedBuilderShape = dshape;
	     $.ajax({
                 type: "POST",
                 url:urllink,
                 success: function(response) {
                   if ($('.ring-builder-page').length && $('#ringshape').val() !== requestedBuilderShape) return;
                   $('#searchresult').html(response);
                   $.facebox.close();
                },
				error: function(){alert('Error ');}
             });
	}
function getringresults222(e, t, a) {
    var s, i, n, l, r, c, o, d, u, h, m, g, p, f, _, v, k, y, w, x, b, C, E, S, I, B, R, P, T, O, j, L, D, A;
    (lot = $("#hlot").val()),
        $("#searchresult").html('<div style="margin: 200px 0px 0px 300px; "><img src="' + base_url + 'images/loading.gif"></div>'),
        (i = $("#sidestoneschk").attr("checked") ? "sidestones" : "notsidestone"),
        (n = $("#patinumchk").attr("checked") ? "platinum" : "notplatinum"),
        (l = $("#goldchk").attr("checked") ? "gold" : "notgold"),
        (r = $("#whitegoldchk").attr("checked") ? "whitegold" : "notwhitegold"),
        (j = $("#signat_seting").attr("checked") ? "signat_seting" : "false"),
        (A = $("#suport_anyshape").attr("checked") ? "sanyshape" : "false"),
        (L = $("#other_designer").attr("checked") ? "other_designer" : "false"),
        (signatr_sett = "false" != L ? "" : j),
        (c = $("#pricerange1").val()),
        (o = $("#pricerange2").val()),
        (dshape = $("#ringshape").val()),
        (d = $("#marktchk").attr("checked") ? "marktcollection" : "notmarktcollection"),
        (u = $("#erdchk").attr("checked") ? "erdcollection" : "noterdcollection"),
        (h = $("#vatchechk").attr("checked") ? "vatchecollection" : "notvatchecollection"),
        (m = $("#daussichk").attr("checked") ? "daussicollection" : "notdaussicollection"),
        (g = $("#antiquechk").attr("checked") ? "antiquecollection" : "notantiquecollection"),
        (s = $("#pavsechk").attr("checked") ? 49 : "notpave"),
        $("#solitairechk").attr("checked"),
        (p = $("#threestonechk").attr("checked") ? 56 : "notthreestone"),
        (f = $("#halochk").attr("checked") ? 40 : "nothalo"),
        (D = $("[name=styles_option]:checked").val()),
        (_ = $("#mathingchk").attr("checked") ? "matching" : "notmatching"),
        (v = $("#anniversarychk").attr("checked") ? "anniversary" : "notanniversary"),
        (isWeddingband = $("#weddingbandchk").attr("checked") ? "weddingband" : "notweddingband"),
        (k = $("#markUnchk").attr("checked")),
        (zk = $("#marktchk").attr("checked")),
        (O = cleanArray([
            (y = $("#classick").attr("checked") ? "171" : ""),
            (w = $("#sidestck").attr("checked") ? "Engagement_Rings/18" : ""),
            (x = $("#halock").attr("checked") ? "Engagement_Rings" : ""),
            (b = $("#thstoneck").attr("checked") ? "69" : ""),
            (C = $("#bridalck").attr("checked") ? "Bridal_Ring" : ""),
            (E = $("#solitairck").attr("checked") ? "10" : ""),
            (S = $("#antiquck").attr("checked") ? "213" : ""),
            (I = $("#colorstck").attr("checked") ? "264" : ""),
            (B = $("#fancyck").attr("checked") ? "247" : ""),
            (R = $("#semimountck").attr("checked") ? "200" : ""),
            (P = $("#engragck").attr("checked") ? "226" : ""),
            (T = $("#petite").attr("checked") ? "223" : ""),
        ])),
        k && !zk
            ? (urllink =
                  base_url +
                  "jewelleries/getUniquProductList/?cateID=" +
                  (0 != O ? O : "") +
                  "&classic=" +
                  y +
                  "&thre_stone=" +
                  b +
                  "&solitair=" +
                  E +
                  "&color_st=" +
                  I +
                  "&fancy=" +
                  B +
                  "&semi_amt=" +
                  R +
                  "&engraved=" +
                  P +
                  "&petite=" +
                  T +
                  "&slide_stone=" +
                  w +
                  "&hallo=" +
                  x +
                  "&bridal=" +
                  C +
                  "&antique=" +
                  S)
            : (urllink =
                  base_url +
                  "engagement/getringresults/" +
                  s +
                  "/" +
                  D +
                  "/" +
                  i +
                  "/" +
                  n +
                  "/" +
                  l +
                  "/" +
                  r +
                  "/" +
                  v +
                  "/" +
                  isWeddingband +
                  "/" +
                  c +
                  "/" +
                  o +
                  "/" +
                  dshape +
                  "/" +
                  e +
                  "/" +
                  d +
                  "/" +
                  u +
                  "/" +
                  h +
                  "/" +
                  m +
                  "/" +
                  g +
                  "/" +
                  p +
                  "/" +
                  f +
                  "/" +
                  _ +
                  "/" +
                  lot +
                  "/" +
                  j +
                  "/" +
                  L +
                  "/" +
                  A),
        $.facebox('<center><img src="' + base_url + 'images/loading.gif" border="0" alt="loading"></center>'),
        $.ajax({
            type: "POST",
            url: urllink,
            success: function (e) {
                $("#searchresult").html(e), $.facebox.close();
            },
            error: function () {
                alert("Error ");
            },
        });
}
function get_ring_results() {
    window.location = base_url + "engagement/engagement_ring_settings/0/addtoring#paginat_st";
}

function getRingsByCate(id, page_limit) {
		
		var urllink = base_url+'engagement/getRingsByCate/'+id+'/'+page_limit;
		console.log(urllink);
		debugger;
		 $('#searchresult').html('<div style="margin: 200px 0px 0px 300px; "><img src="'+base_url+'images/loading.gif"></div>');
		 $('#vprod_page_limit').html('View Products: <a href="#javascript" onclick="getRingsByCate(\''+id+'\', \'9\')">9</a> | <a href="#javascript" onclick="getRingsByCate(\''+id+'\', \'27\')">27</a> | <a href="#javascript" onclick="getRingsByCate(\''+id+'\', \'54\')">54</a>');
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
	
	
function getRingsByCate111(e, t) {
    var a = base_url + "engagement/getRingsByCate/" + e + "/" + t;
    $("#searchresult").html('<div style="margin: 200px 0px 0px 300px; "><img src="' + base_url + 'images/loading.gif"></div>'),
        $("#vprod_page_limit").html(
            'View Products: <a href="#javascript" onclick="getRingsByCate(\'' +
                e +
                "', '9')\">9</a> | <a href=\"#javascript\" onclick=\"getRingsByCate('" +
                e +
                "', '27')\">27</a> | <a href=\"#javascript\" onclick=\"getRingsByCate('" +
                e +
                "', '54')\">54</a>"
        ),
        $.ajax({
            type: "POST",
            url: a,
            success: function (e) {
                $("#searchresult").html(e);
            },
            error: function () {
                alert("Error ");
            },
        });
}
function viewProdList(e, t) {
    (urllink = base_url + "jewelleries/engagementQuality/" + e + "/0/uniquprod/?cateID=" + t),
        $("#searchresult").html('<div style="margin: 200px 0px 0px 300px; "><img src="' + base_url + 'images/loading.gif"></div>'),
        $.ajax({
            type: "POST",
            url: urllink,
            success: function (e) {
                $("#searchresult").html(e);
            },
            error: function () {
                alert("Error ");
            },
        });
}
function viewRingRs(e) {
    var t, a, s, i, n, l, r, c, o, d, u, h, m, g;
    (m = cleanArray([
        (t = $("#classick").attr("checked") ? "171" : ""),
        (a = $("#sidestck").attr("checked") ? "Engagement_Rings/18" : ""),
        (s = $("#halock").attr("checked") ? "Engagement_Rings" : ""),
        (i = $("#thstoneck").attr("checked") ? "69" : ""),
        (n = $("#bridalck").attr("checked") ? "Bridal_Ring" : ""),
        (l = $("#solitairck").attr("checked") ? "10" : ""),
        (r = $("#antiquck").attr("checked") ? "213" : ""),
        (c = $("#colorstck").attr("checked") ? "264" : ""),
        (o = $("#fancyck").attr("checked") ? "247" : ""),
        (d = $("#semimountck").attr("checked") ? "200" : ""),
        (u = $("#engragck").attr("checked") ? "226" : ""),
        (h = $("#petite").attr("checked") ? "223" : ""),
    ])),
        (g =
            base_url +
            "jewelleries/getUniquProductList/?cateID=" +
            (0 != m ? m : "") +
            "&classic=" +
            t +
            "&thre_stone=" +
            i +
            "&solitair=" +
            l +
            "&color_st=" +
            c +
            "&fancy=" +
            o +
            "&semi_amt=" +
            d +
            "&engraved=" +
            u +
            "&petite=" +
            h +
            "&slide_stone=" +
            a +
            "&hallo=" +
            s +
            "&bridal=" +
            n +
            "&antique=" +
            r +
            "&gp=" +
            e),
        $("#searchresult").html('<div style="margin: 200px 0px 0px 300px; "><img src="' + base_url + 'images/loading.gif"></div>'),
        $.ajax({
            type: "POST",
            url: g,
            success: function (e) {
                $("#searchresult").html(e);
            },
            error: function () {
                alert("Error ");
            },
        });
}
function cleanArray(e) {
    for (var t = new Array(), a = 0; a < e.length; a++) e[a] && t.push(e[a]);
    return 1 === t.length ? t : 0;
}
function getringresults1(e, t) {
    (lot = $("#hlot").val()),
        $("#searchresult").html('<div style="margin: 200px 0px 0px 300px; "><img src="' + base_url + 'images/loading.gif"></div>'),
        $("#pavsechk").attr("checked"),
        $("#solitairechk").attr("checked"),
        $("#sidestoneschk").attr("checked"),
        $("#patinumchk").attr("checked"),
        $("#goldchk").attr("checked"),
        $("#whitegoldchk").attr("checked"),
        $("#pricerange1").val(),
        $("#pricerange2").val(),
        (dshape = $("#ringshape").val()),
        $("#marktchk").attr("checked"),
        $("#erdchk").attr("checked"),
        $("#vatchechk").attr("checked"),
        $("#daussichk").attr("checked"),
        $("#antiquechk").attr("checked"),
        $("#threestonechk").attr("checked"),
        $("#halochk").attr("checked"),
        $("#mathingchk").attr("checked"),
        $("#anniversarychk").attr("checked"),
        (isWeddingband = $("#weddingbandchk").attr("checked") ? "weddingband" : "notweddingband"),
        (urllink = base_url + "engagement/getproductresults/" + t + "/" + e),
        $.ajax({
            type: "POST",
            url: urllink,
            success: function (e) {
                $("#searchresult").html(e);
            },
            error: function () {
                alert("Error ");
            },
        });
}
function getproductresults(e, t, a, s) {
    (lot = $("#hlot").val()),
        $("#searchresult").html('<div style="margin: 200px 0px 0px 300px; "><img src="' + base_url + 'images/loading.gif"></div>'),
        $("#pavsechk").attr("checked"),
        $("#solitairechk").attr("checked"),
        $("#sidestoneschk").attr("checked"),
        $("#patinumchk").attr("checked"),
        $("#goldchk").attr("checked"),
        $("#whitegoldchk").attr("checked"),
        $("#pricerange1").val(),
        $("#pricerange2").val(),
        (dshape = $("#ringshape").val()),
        $("#marktchk").attr("checked"),
        $("#erdchk").attr("checked"),
        $("#vatchechk").attr("checked"),
        $("#daussichk").attr("checked"),
        $("#antiquechk").attr("checked"),
        $("#threestonechk").attr("checked"),
        $("#halochk").attr("checked"),
        $("#mathingchk").attr("checked"),
        $("#anniversarychk").attr("checked"),
        (isWeddingband = $("#weddingbandchk").attr("checked") ? "weddingband" : "notweddingband"),
        (urllink = base_url + "engagement/getproductresults/" + e + "/" + lot),
        $.ajax({
            type: "POST",
            url: urllink,
            success: function (e) {
                $("#searchresult").html(e);
            },
            error: function () {
                alert("Error ");
            },
        });
}
function viewZkorStyle() {
    var e = $("#marktchk").is(":checked"),
        t = $("#markUnchk").is(":checked");
    e ? ($("#zkrCollection").show(), $("#uniqueCollection").hide()) : t ? ($("#zkrCollection").hide(), $("#uniqueCollection").show()) : ($("#zkrCollection").show(), $("#uniqueCollection").hide());
}
function viewUniqueStyles() {
    $("#markUnchk").is(":checked") ? ($("#zkrCollection").hide(), $("#uniqueCollection").show()) : ($("#zkrCollection").show(), $("#uniqueCollection").hide());
}
function setdiamondshape(e) {
    (shapeid = e.id), 1 == document.getElementById(shapeid).checked && setsession("shape", shapeid);
}
function getmetalresult(e) {
    (xshape = e.id),
        $("#searchresult").html('<div style="margin: 20px 0px 0px 200px; "><img src="' + base_url + 'images/loading.gif"></div>'),
        $.ajax({
            type: "POST",
            url: base_url + "jewelry/getMetalHtml/" + xshape,
            success: function (e) {
                $("#searchresult").html(e);
            },
            error: function () {
                alert("Error ");
            },
        });
}
function getstyleresult(e, t) {
    (metalname = e.id),
        $("#styleresult").html('<div style="margin: 20px 0px 0px 200px; "><img src="' + base_url + 'images/loading.gif"></div>'),
        $.ajax({
            type: "POST",
            url: base_url + "jewelry/getStyleHtmlResult/" + metalname + "/" + t,
            success: function (e) {
                $("#styleresult").html(e);
            },
            error: function () {
                alert("Error ");
            },
        });
}
function genericshowhide(e, t) {
    "true" == t ? $("#" + e).show() : $("#" + e).hide();
}
function setShapeInDiamondDetails(e) {
    var t = "url:('" + base_url + "images/tamal/diamond/top_" + e + ".jpg')";
    $("#diamonddetails").css({ backgroundImage: "url(" + t + ")", backgroundRepeat: "no-repeat", backgroundPosition: "top center" });
}
function vieworders(e) {
    (urllink = base_url + "shoppingbasket/getOrderInfoByID/" + e),
        $.ajax({
            type: "POST",
            url: urllink,
            success: function (e) {
                $.facebox('<div style="width: 750px">' + e + "</div>");
            },
            error: function () {
                alert("Error ");
            },
        });
}
function getwatchresults(e, t, a) {
    var s, i, n, l, r, c, o;
    (lot = $("#hlot").val()), $("#searchresult").html('<div style="margin: 200px 0px 0px 300px; "><img src="' + base_url + 'images/loading.gif"></div>');
    var d = "";
    (s = $("#pavsechk").attr("checked") ? "preowned" : "notpreowned"),
        (i = $("#solitairechk").attr("checked") ? "new" : "notnew"),
        (n = $("#patinumchk").attr("checked") ? "ss" : "notss"),
        (l = $("#goldchk").attr("checked") ? "gold" : "notgold"),
        (o = $("#goldsschk").attr("checked") ? "gold_ss" : "notgold_ss"),
        (r = $("#pricerange1").val()),
        (c = $("#pricerange2").val());
    for (var u = 0; u < document.design.marktchk.length; u++) document.design.marktchk[u].checked && document.design.marktchk[u].id && (d += document.design.marktchk[u].id + "___");
    (urllink = base_url + "watches/getwatchresults/" + s + "/" + i + "/" + n + "/" + l + "/" + o + "/" + r + "/" + c + "/" + e + "/" + d + "/" + lot),
        $.ajax({
            type: "POST",
            url: urllink,
            success: function (e) {
                $("#searchresult").html(e);
            },
            error: function () {
                alert("Error ");
            },
        });
}
function viewWatchDetails(e) {
    (urllink = base_url + "watches/watchdetails/" + e + "/addwatch"),
        $.ajax({
            type: "POST",
            url: urllink,
            success: function (e) {
                $.facebox("<div >" + e + "</div>");
            },
            error: function () {
                alert("Error ");
            },
        });
}
function displayother(e) {
    document.getElementById("otherbrand").style.display = "-1" == e ? "block" : "none";
}
function displaystate(e) {
    "country" == e.id
        ? "US" == e.value
            ? ((document.getElementById("citydiv").style.display = "block"), (document.getElementById("citydivtxt").style.display = "none"))
            : ((document.getElementById("citydiv").style.display = "none"), (document.getElementById("citydivtxt").style.display = "block"))
        : "US" == e.value
        ? ((document.getElementById("rcvcitydiv").style.display = "block"), (document.getElementById("rcvcitydivtxt").style.display = "none"))
        : ((document.getElementById("rcvcitydiv").style.display = "none"), (document.getElementById("rcvcitydivtxt").style.display = "block")),
        shippingDiv();
}
function validate_shipping() {
    if (document.getElementById("shipaddress").checked) var e = document.getElementById("shipaddress").value;
    else e = document.getElementById("shipaddressn").value;
    if ("yes" == e) {
        var t = document.getElementById("city").value;
        if ("US" == (n = document.getElementById("country").value)) var a = document.getElementById("state").value;
        else a = document.getElementById("statetxt").value;
        var s = document.getElementById("postcode").value,
            i = document.getElementById("address1").value;
    } else {
        var n;
        t = document.getElementById("rcvcity").value;
        if ("US" == (n = document.getElementById("rcvcountry").value)) a = document.getElementById("rcvstate").value;
        else a = document.getElementById("rcvstatetxt").value;
        (s = document.getElementById("rcvpostcode").value), (i = document.getElementById("rcvaddress1").value);
    }
    if ("" == n) return alert("Please select a country"), !1;
    if ("" == t) return alert("Please enter city"), !1;
    if ("" == a) return alert("Please select a state"), !1;
    if ("" == s) return alert("Please enter Post Code"), !1;
    if (document.getElementById("INTERNATIONALPRIORITY").checked) var l = document.getElementById("INTERNATIONALPRIORITY").value;
    else l = document.getElementById("INTERNATIONALECONOMY").value;
    $("#shipping_details").html('<div style="margin: 200px 0px 0px 300px; "><img src="' + base_url + 'images/loading.gif"></div>'),
        (urllink = base_url + "shoppingbasket/estimateShipping/" + l + "/" + n + "/" + s + "/" + a + "/" + t + "/" + i),
        $.ajax({
            type: "POST",
            url: urllink,
            success: function (e) {
                var t = e.split("~");
                $("#shipping_details").html(t[0]), (document.getElementById("shipping_amoount").value = t[1]);
            },
            error: function () {
                alert("Error ");
            },
        });
}
function shippingDiv() {
    if (document.getElementById("shipaddress").checked) var e = document.getElementById("shipaddress").value;
    else e = document.getElementById("shipaddressn").value;
    "yes" == e
        ? "US" == document.getElementById("country").value
            ? ((document.getElementById("international").style.display = "none"), (document.getElementById("local").style.display = "block"), (document.getElementById("fedex").checked = !0))
            : ((document.getElementById("international").style.display = "block"), (document.getElementById("local").style.display = "none"), (document.getElementById("INTERNATIONALPRIORITY").checked = !0))
        : "US" == document.getElementById("rcvcountry").value
        ? ((document.getElementById("international").style.display = "none"), (document.getElementById("local").style.display = "block"), (document.getElementById("fedex").checked = !0))
        : ((document.getElementById("international").style.display = "block"), (document.getElementById("local").style.display = "none"), (document.getElementById("INTERNATIONALPRIORITY").checked = !0));
    (document.getElementById("shipping_amoount").value = 0), $("#shipping_details").html("");
}
function validate_form() {
    if (document.getElementById("shipaddress").checked) var e = document.getElementById("country").value;
    else e = document.getElementById("rcvcountry").value;
    return "US" == e || ("0" != document.getElementById("shipping_amoount").value && "undefined" != document.getElementById("shipping_amoount").value) || (alert("Please Estimate the shipping before proceeding"), !1);
}
function clearValues() {
    (document.getElementById("shipping_amoount").value = 0), $("#shipping_details").html("");
}
$(document).ready(function () {
    $(".active_view").show(), set_sliders_options("polish_slider"), set_sliders_options("symtry_slider"), set_sliders_options("depth_vslider"), set_sliders_options("table_vslider"), set_sliders_options("floursence_slider");
}),
    $(document).ready(function () {
        $("input[name=qgold_watches]").click(function () {
            var e = $("input[name=qgold_watches]:checked")
                    .map(function () {
                        return this.value;
                    })
                    .get()
                    .join("_ids_"),
                t = base_url + "watches/watches_listings/" + e;
            $("#watch_listings").html('<div style="margin: 0px auto; "><img src="' + base_url + 'images/loading.gif"></div>'),
                $.ajax({
                    type: "POST",
                    url: decodeURI(t),
                    success: function (e) {
                        $("#watch_listings").html(e);
                    },
                    error: function () {
                        alert("Error ");
                    },
                });
        });
    }),
    $(document).ready(function () {
        $("#accordian h3").click(function () {
            $("#accordian ul ul").slideUp(), $(this).next().is(":visible") || $(this).next().slideDown();
        });
    }),
    $(function () {
        $("#adddiamond").hover(showlist, hidelist);
    }),
    $(document).ready(function () {
        $("#carousel_ul li:first").before($("#carousel_ul li:last")),
            $("#right_scroll img").click(function () {
                var e = $("#carousel_ul li").outerWidth() + 10,
                    t = parseInt($("#carousel_ul").css("left")) - e;
                $("#carousel_ul:not(:animated)").animate({ left: t }, 500, function () {
                    $("#carousel_ul li:last").after($("#carousel_ul li:first")), $("#carousel_ul").css({ left: "-210px" });
                });
            }),
            $("#left_scroll img").click(function () {
                var e = $("#carousel_ul li").outerWidth() + 10,
                    t = parseInt($("#carousel_ul").css("left")) + e;
                $("#carousel_ul:not(:animated)").animate({ left: t }, 500, function () {
                    $("#carousel_ul li:first").before($("#carousel_ul li:last")), $("#carousel_ul").css({ left: "-210px" });
                });
            });
    }),
    $(document).ready(function () {
        $("#viewAvanceOption").click(function () {
            $(".advancedOptions").toggle();
        });
    }),
    $(document).ready(function () {
		$(".img_block").click(function (e) {
			e.preventDefault();
			var t = $(this).attr("href");
			window.location.replace(t);
		});
    });
