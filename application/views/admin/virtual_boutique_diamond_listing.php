<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

?><div class="inner">
	<div class="contentpanel">
		<div><?php echo admin_main_menu_list(); ?></div>
		<div>
			<div>
				<script language="javascript" src="<?php echo SITE_URL; ?>js/jquery.popup.js" type="text/javascript"></script>
				<style>
				.flexigrid{width:100% !important;}
				</style>
				<input type="hidden" name="txt_viewtype" id="viewType" value="<?php echo $view_type; ?>" />
				<input type="hidden" name="category_id" id="categoryId" value="<?php echo $category_id; ?>" />
				<input type="hidden" name="filterID" id="filterID" value="" />
				<div id="item_popup_block"></div>

					<script type="text/javascript" >
					function update_market_id(itemID, checkbox_id, checkbox_field) {
						var check_box_id;
						if( $("#" + checkbox_id).is(":checked") ) {
							check_box_id = checkbox_id;
						} else {
							check_box_id = 0;
						}

						var url_link = base_url + 'admin_listings/update_market_id/' + itemID + '/' + checkbox_field + '/' + check_box_id;
						$.ajax({
							type:"POST",
							url:url_link,
							success:function(response) {
								//$("#searchresult").html(response);
								//alert(response);
							},
							error:function(){alert('Error ');}
						});
					}

					(function($){
						$(document).ready(function(){
							$(".ebayExportResponse").html("").hide();
							$("a.send_batch_ebay").click(function(e){
								var frm=$("form#cash_limit_form");
								var ids=new Array();
								var cash_limit= $(frm).find("#cash_limit").val().replace(",","");
								$("input.bookid:checked").each(function(){
									ids.push($(this).attr("value")); 
								});
								//validation
								var msg="";
								if(ids.length==0) {
									msg+="Please select at least one item. <br/>";
								}
								if( $.trim(cash_limit)=="" || isNaN(cash_limit) || parseFloat(cash_limit) <=0 ) {
									msg+="Cash Limit must be a numeric value and greater than 0. <br/>";
								}

								if($.trim(msg)!=""){
									$(".ebayExportResponse").html('<div style="width:400px; text-align:center;color:red;">'+msg+'</div>').show();
									$("#ebay_return_mesage").html('<div style="width:400px; text-align:center;color:red;">'+msg+'</div>');
									return false;
								}

								$(".ebayExportResponse").html('<div style="width:200px; text-align:center;"><img src="<?php echo SITEIMG_URL . 'images/loading.gif'; ?>"></div>').show();
								$("#ebay_return_mesage").html('<div style="width:200px; text-align:center;"><img src="<?php echo SITEIMG_URL . 'images/loading.gif'; ?>"></div>');
								$(frm).find("#ids").attr("value",ids.join(","));
								var post_={
									ids: $(frm).find("#ids").val(),
									cash_limit : parseFloat(cash_limit)
								};
								$(".ebayExportResponse").html('<div style="width:200px; text-align:center;">Jewelercart.com is Processing your Diamonds to Ebay.com Please Standby</div>').show();
								$(".ebay_return_mesage").html('<div style="width:200px; text-align:center;">Jewelercart.com is Processing your Diamonds to Ebay.com Please Standby</div>');
								$.post(
								'<?php echo SITE_URL . 'send_stuller_fashionjew_item_toebay/send_bulk_item_jewelry_toebay' ?>',
								post_,
								function(data){
									if(data){
										//$.facebox('<div style="width:200px; text-align:center;">'+data+'</div>');
										$(".ebayExportResponse").html('<h1>Total '+ids.length+' rings item(s) added/updated. </h1><br>' + data).show();
										$("#ebay_return_mesage").html('<h1>Total '+ids.length+' rings item(s) added/updated. </h1><br>' + data);
										$("#chkBox").attr("checked",false);
										$("#mywatchfrm .flexigrid .pReload").click();
									} else {
										//$.facebox('<div style="width:200px; text-align:center;color:red;">Due to technical problem information cannot be processed. Please try again.</div>');
										$(".ebayExportResponse").html('<div style="width:200px; text-align:center;color:red;">Due to technical problem information cannot be processed. Please try again.</div>');
									}
								});
							});

							///check/uncheck items
							$("#chkBox").change(function(){
								var v=$(this).is(":checked");
								$("input.bookid").each(function(){
									$(this).attr("checked",v); 
								});
							});

							$("a.delete_batch_ebay").click(function(e){
								var frm=$("form#cash_limit_form");
								var ids=new Array();
								$(".ebayExportResponse").html("").hide();
								$("input.bookid:checked").each(function(){
									ids.push($(this).attr("value")); 
								});
								//validation
								var msg="";
								if(ids.length==0) {
									msg+="Please select at least one item. <br/>";
								}

								if($.trim(msg)!=""){
									//alert(msg);
									$.facebox('<div style="width:400px; text-align:center;color:red;">'+msg+'</div>');
									e.preventDefault();
									return false;
								}

								$.facebox('<div style="width:200px; text-align:center;"><img src="<?php SITEIMG_URL."images/loading.gif"; ?>"></div>');
								////submitting form
								$(frm).find("#ids").attr("value",ids.join(","));

								var post_={
									ids: $(frm).find("#ids").val()
								};
								//ajax post  
								$.post(
								'<?php print site_url("admin/deleteRapdiamondToEbay"); ?>', 
								post_,
								function(data){
									if(data){
										$.facebox('<div style="width:200px; text-align:center;">'+data+'</div>');
										$(".ebayExportResponse").html(data).show();
										$("#chkBox").attr("checked",false);
										$("#mywatchfrm .flexigrid .pReload").click();
									} else {
										$.facebox('<div style="width:200px; text-align:center;color:red;">Due to technical problem information cannot be processed. Please try again.</div>');
									}
								});
							});
						});
					})(jQuery);
					</script>
					<script>
					function selectedProd(checkid) {
						///check/uncheck items
						$("#"+checkid).change(function(){
							var v=$(this).is(":checked");
							$("input.bookid").each(function(){
								$(this).prop("checked",v); 
							});
						});  
					}

					function set_option_lists(option_value) {
						window.location = option_value;
					}

					function update_jewitem_value(item_id) {
						var embedLink = $('#video_'+item_id).val();
						var url_link = base_url + 'admin_listings/update_jewelry_item/'+item_id+'/?embed_value='+embedLink;

						$.ajax({
							type:"POST",
							url:url_link,
							success:function(response) {
								//$("#searchresult").html(response);
							},
							error:function(){alert('Error ');}
						});
					}

					function update_jcarat_value(item_id) {
						var c_carat = $('#ctcarat_'+item_id).val();
						var s_carat = $('#scarat_'+item_id).val();
						var center_carat = ( c_carat !== '' ? c_carat : '' );
						var side_carat = ( s_carat !== '' ? s_carat : '' );
						var url_link = base_url + 'admin_listings/update_jewcarat_value/'+item_id+'/?center_carat='+center_carat+'&side_carat='+side_carat;

						$.ajax({
							type:"POST",
							url:url_link,
							success:function(response) {
							//$("#searchresult").html(response);
							},
							error:function(){alert('Error ');}
						});
					}

					function update_new_price(item_id) {
						var itemPrice = $('#new_price_'+item_id).val();
						var url_link = base_url + 'admin_listings/update_item_newprice/'+item_id+'/'+itemPrice;

						$.ajax({
							type:"POST",
							url:url_link,
							success:function(response) {
								//$("#searchresult").html(response);
							},
							error:function(){alert('Error ');}
						});
					}

					function update_mainitem_price(item_id) {
						var itemPrice = $('#price_box_'+item_id).val();
						var url_link = base_url + 'admin_listings/update_mainitem_price/'+item_id+'/'+itemPrice;

						$.ajax({
							type:"POST",
							url:url_link,
							success:function(response) {
								//$("#searchresult").html(response);
							},
							error:function(){alert('Error ');}
						});
					}

					function show_change_block(item_id) {
						var url_link = base_url + 'admin_listings/get_itemlist_popup/'+item_id;
						$.ajax({
							type:"POST",
							url:url_link,
							success:function(response) {
								$("#item_popup_block").html(response);
							},
							error:function(){alert('Error ');}
						});
					}

					function change_item_diamondinfo(item_id, diamondID, rowsType) {
						var url_link = base_url + 'admin_listings/changeItemDiamondInfo/'+item_id+'/'+diamondID;
						var view_type = $('#viewType').val();
						var item_category = $('#categoryId').val();
						var filterID = $('#filterID').val();
						if( rowsType === 1 ) {
							$('#un_row_'+diamondID).addClass('tbcols_selected');
						} else {
							$('#uns_row_'+diamondID).addClass('tbcols_selected');
						}

						$.ajax({
							type:"POST",
							url:url_link,
							success:function(response) {
								$("#viewErorMsg").html(response);
								window.location = base_url + 'admin_listings/heart_collection_items/view/' + view_type + '/' + filterID + '/' + item_category;
							},
							error:function(){alert('Error ');}
						});
					}

					function findCenterDiamondList(item_id, item_price) {
						var item_shape = $('#diamond_shape_'+item_id).val();
						var item_carat = $('#diamond_carats_'+item_id).val();
						var url_link = base_url + 'admin_listings/getCenterDiamondViaCaratSearch/'+item_id+'/'+item_shape+'/'+item_price+'/'+item_carat;
						$('#center_list_'+item_id).html('<b><i>Loading Diamond List Please be patience....</i></b>');

						$.ajax({
							type:"POST",
							url:url_link,
							success:function(response) {
								$('#center_list_'+item_id).html(response);
							},
							error:function(){ 
								//alert('Error ');
							}
						});
					}

					function findCenterDiamondListViaPrice(item_id, item_price, search_type) {
						var item_shape = $('#diamond_shape_'+item_id).val();
						var item_carat = $('#diamnd_carat_'+item_id).val();
						var min_price = $('#diamond_minprice_'+item_id).val();
						var max_price = $('#diamond_maxprice_'+item_id).val();
						var min_carat = $('#diamond_mincarat_'+item_id).val();
						var max_carat = $('#diamond_maxcarat_'+item_id).val();
						var n_min_carat = $('#new_mincarat_'+item_id).val();
						var n_max_carat = $('#new_maxcarat_'+item_id).val();
						var n_min_price = $('#new_minprice_'+item_id).val();
						var n_max_price = $('#new_maxprice_'+item_id).val();

						if( search_type === 1 ) {
							if( min_price === '' ) {
								$('#diamond_minprice_'+item_id).focus();
								$('#view_mesage_'+item_id).html('Plz enter the minimum price');
								return false;
							}
							if( max_price === '' ) {
								$('#diamond_maxprice_'+item_id).focus();
								$('#view_mesage_'+item_id).html('Plz enter the maximum price');
								return false;
							}        
						} else if( search_type === 2 ) {
							if( min_carat === '' ) {
								$('#diamond_mincarat_'+item_id).focus();
								$('#view_mesage_'+item_id).html('Plz enter the minimum carat');
								return false;
							}
							if( max_carat === '' ) {
								$('#diamond_maxcarat_'+item_id).focus();
								$('#view_mesage_'+item_id).html('Plz enter the maximum carat');
								return false;
							}
						} else if( search_type === 3 ) {
							if( n_min_carat === '' ) {
								$('#new_mincarat_'+item_id).focus();
								$('#view_mesage_'+item_id).html('Plz enter the new minimum carat');
								return false;
							}
							if( n_max_carat === '' ) {
								$('#new_maxcarat_'+item_id).focus();
								$('#view_mesage_'+item_id).html('Plz enter the new maximum carat');
								return false;
							}
						} else if( search_type === 4 ) {
							if( n_min_price === '' ) {
								$('#new_minprice_'+item_id).focus();
								$('#view_mesage_'+item_id).html('Plz enter the new minimum price');
								return false;
							}
							if( n_max_price === '' ) {
								$('#new_maxprice_'+item_id).focus();
								$('#view_mesage_'+item_id).html('Plz enter the new maximum price');
								return false;
							}
						}

						var search_string = item_id+'/'+item_shape+'/'+item_price+'/'+item_carat+'/' + min_price + '/' + max_price+'/?mincarat='+min_carat+'&maxcarat='+max_carat+'&new_min_carat='+n_min_carat+'&new_max_carat='+n_max_carat+'&new_min_price='+n_min_price+'&new_max_price='+n_max_price;
						var url_link = base_url + 'admin_listings/getCenterDiamondViaCaratSearch/' + search_string; //alert(url_link);
						$('#center_stone_list_'+item_id).html('<b><i>Loading Diamond List Please be patience....</i></b>');
						$.ajax({
							type:"POST",
							url:url_link,
							success:function(response) {
								$('#center_stone_list_'+item_id).html(response);
							},
							error:function(){ 
								//alert('Error ');
							}
						});
					}

					function update_jitem_price(item_id) {
						var item_price = $('#jitem_price_'+item_id).val();
						var url_link = base_url + 'admin_listings/update_jitems_price/'+item_id+'/'+item_price;
						$.ajax({
							type:"POST",
							url:url_link,
							success:function(response) {
								//$('#center_list_'+item_id).html(response);
							},
							error:function(){ 
								//alert('Error ');
							}
						});
					}

					function updateJitemPriceMW(geVall){
						var product_id		= geVall;
						var ringsMetalPrice	= $('#over_mounting_price_'+geVall).val();

						$.ajax({
							type: 'post',
							dataType : 'html',
							url: '<?php echo base_url(); ?>jcart_fashion_jewelry/update_prive_retail_by_id_wise/?product_id='+product_id+'&ringsMetalPrice='+ringsMetalPrice,
							success: function (data) {
								// DO WHAT YOU WANT WITH THE RESPONSE
								//var result = data.split('|');
								//$("#price").val(result[0]);
								//$("#jitem_ringsMetal_price_"+geVall).val(result[1]);
							}
						});
					}
					
					function applyFilters() {
                    
                        var baseUrl = "<?= site_url('admin/virtual_boutique_diamond_listing') ?>";
                    
                        var params = new URLSearchParams({
                            category_id   : document.getElementById('get_main_category_value').value,
                            category_name : document.getElementById('filter_category').value,
                            carat_range   : document.getElementById('filter_carat').value,
                            color_metal   : document.getElementById('filter_color_metal').value,
                            type          : document.getElementById('filter_type').value // ← FILTER BARU
                        });
                    
                        window.location = baseUrl + "?" + params.toString();
                    }
                    
                    function set_option_sub_category_lists() {
                        applyFilters();
                    }
					</script>
					<div style="margin-top:10px; display:flex; gap:20px; align-items:center;">
                        <!-- FILTER CATEGORY -->
                        <div>
                            <label><b>Category:</b></label><br>
                            <select id="filter_category" onchange="applyFilters()" style="padding:4px; width:180px;">
                                <option value="">All Category</option>
                                <?= $cat_list ?>
                            </select>
                        </div>
                    
                    
                        <div class="set_cate_options">
    						<input type="hidden" id="get_filter_id_no" value="">
    						<label><b>Shape:</b></label><br>
    						<select onchange="set_option_sub_category_lists()" id="get_main_category_value" style="padding:4px; width:180px;">
    							<?php echo $category_list; ?>
    						</select>
    						<form action="<?= SITE_URL .'stuller_fashion_jewelry/downloadcsvbycategory'; ?>" method="GET" enctype="multipart/form-data">
    							<input type="hidden" name="maincat_id" id="maincat_id" value="3">
    							<input type="hidden" name="cat_id" id="cat_id" value="<?= $category_id ?>">
    							<input type="hidden" name="subcat_id" id="subcat_id" value="">
    						</form>
    					</div>
    					
    					<div>
                            <label><b>Type:</b></label><br>
                            <select id="filter_type" onchange="applyFilters()" style="padding:4px; width:180px;">
                                <option value="">All Types</option>
                                <option value="Natural Diamonds" <?= ($type=='Natural Diamonds')?'selected':'' ?>>Natural Diamonds</option>
                                <option value="Color Diamonds" <?= ($type=='Color Diamonds')?'selected':'' ?>>Color Diamonds</option>
                                <option value="Lab Natural Diamonds" <?= ($type=='Lab Natural Diamonds')?'selected':'' ?>>Lab Natural Diamonds</option>
                                <option value="Color Lab Diamonds" <?= ($type=='Color Lab Diamonds')?'selected':'' ?>>Color Lab Diamonds</option>
                            </select>
                        </div>
    					
    					<div>
                            <label><b>Color:</b></label><br>
                            <select id="filter_color_metal" onchange="applyFilters()" style="padding:4px; width:180px;">
                                <?= $color_metal_list ?>
                            </select>
                        </div>
                    
                        <!-- FILTER CARAT -->
                        <div>
                            <label><b>Carat:</b></label><br>
                            <select id="filter_carat" onchange="applyFilters()" style="padding:4px; width:180px;">
                                <option value="">All Carat</option>
                                <option value="lte1"  <?= ($carat_range=='lte1')?'selected':'' ?>>≤ 1</option>
                                <option value="1_2"   <?= ($carat_range=='1_2')?'selected':'' ?>>1 - 2</option>
                                <option value="3_4"   <?= ($carat_range=='3_4')?'selected':'' ?>>3 - 4</option>
                                <option value="4_5"   <?= ($carat_range=='4_5')?'selected':'' ?>>4 - 5</option>
                                <option value="5_6"   <?= ($carat_range=='5_6')?'selected':'' ?>>5 - 6</option>
                                <option value="7_8"   <?= ($carat_range=='7_8')?'selected':'' ?>>7 - 8</option>
                                <option value="8_9"   <?= ($carat_range=='8_9')?'selected':'' ?>>8 - 9</option>
                                <option value="gt10"  <?= ($carat_range=='gt10')?'selected':'' ?>>> 10</option>
                            </select>
                        </div>
                    </div>
					<div class="ebayExportResponse"></div>
					<br>
					<table id="results" style="display:none; "></table>

					
					<?php if (!empty($diamond_rows)): ?>
                        <table class="table table-bordered table-striped" style="margin-top:20px;">
                            <thead>
                                <tr>
                                    <th width="40">
                                        <input type="checkbox" id="chkBox" />
                                    </th>
                                    <th>Internal Ref</th>
                                    <th>Category</th>
                                    <th>Shape</th>
                                    <th>Type</th>
                                    <th>Color</th>
                                    <th>Carat</th>
                                    <th>Clarity</th>
                                    <th>Cut</th>
                                    <th>Price</th>
                                    <th>Image</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($diamond_rows as $row): ?>
                                    <tr>
                    
                                        <!-- checkbox -->
                                        <td>
                                            <input 
                                                type="checkbox" 
                                                name="selected[]" 
                                                value="<?= $row['Internal_Reference']; ?>"
                                                class="bookid"
                                            />
                                        </td>
                    
                                        <!-- main columns -->
                                        <td><?= $row['Internal_Reference']; ?></td>
                                        <td><?= $row['Category']; ?></td>
                                        <td><?= $row['Shape']; ?></td>
                                        <td><?= $row['Type']; ?></td>
                                        <td><?= $row['Color_Metal']; ?></td>
                                        <td><?= $row['Carat']; ?></td>
                                        <td><?= $row['Clarity']; ?></td>
                                        <td><?= $row['Cut']; ?></td>
                    
                                        <!-- price + update -->
                                        <td>
                                            <?= number_format($row['Sale_Price'], 2); ?>
                                            <br>
                                            <input 
                                                type="text" 
                                                id="price_box_<?= $row['Internal_Reference']; ?>" 
                                                value="<?= $row['Sale_Price']; ?>" 
                                                style="width:90px;" 
                                            />
                                            <a href="javascript:void(0);" 
                                               onclick="update_mainitem_price('<?= $row['Internal_Reference']; ?>')">
                                                Update
                                            </a>
                                        </td>
                    
                                        <!-- image -->
                                        <td>
                                            <?php if (!empty($row['Image_URL'])): ?>
                                                <img src="<?= $row['Image_URL']; ?>" width="70" height="70" style="object-fit:cover;">
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p style="margin-top:20px; font-weight:bold;">No data found.</p>
                    <?php endif; ?>
                    					
					<div></div>
			</div>
		</div>
	</div>
</div>