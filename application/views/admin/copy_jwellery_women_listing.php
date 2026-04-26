<div class="inner">
	<div class="contentpanel">

		<!-- main menu start -->
		<div><?php echo admin_main_menu_list(); ?></div>
		<!-- main menu end -->

		<?php if ($action == 'add' || $action == 'edit'): ?>

			<h2 style="padding:10px 0">Edit Jewelry Women Item</h2>

			<div class="blue_man">
				<div class="blue_admin_box1">
					<div class="addcountry_box">
						
						<?php if (isset($details)): ?>
							<?php 
								$id           = $details['id'];
								$title        = $details['Titles'];
								$desc         = $details['Description'];
								$detail       = $details['Product_Detail'];
								$info         = $details['Information'];
								$price        = $details['Price'];
								$sku          = $details['Skus'];
								$video        = $details['Vedio'];

								$imgs = [];
								for ($i=1; $i<=12; $i++){
									$f = "img".$i;
									if (!empty($details[$f])) {
										$imgs[] = $details[$f];
									}
								}
							?>
						<?php endif; ?>

						<form method="post" enctype="multipart/form-data">
							<table width="80%" border="0" cellspacing="0" cellpadding="8" class="table_border">

								<tr>
									<td align="right">Title</td>
									<td><?= $title ?></td>
								</tr>

								<tr>
									<td align="right">Product Detail</td>
									<td><?= $detail ?></td>
								</tr>

								<tr>
									<td align="right">Information</td>
									<td><?= nl2br($info) ?></td>
								</tr>

								<tr>
									<td align="right">Description</td>
									<td><?= nl2br($desc) ?></td>
								</tr>

								<tr>
									<td align="right">Price</td>
									<td>$<?= number_format($price,2) ?></td>
								</tr>

								<tr>
									<td align="right">SKU</td>
									<td><?= $sku ?></td>
								</tr>

								<tr>
									<td align="right">Video</td>
									<td>
										<?php if (!empty($video)): ?>
											<a href="<?= $video ?>" target="_blank"><?= $video ?></a>
										<?php else: ?>
											No video
										<?php endif; ?>
									</td>
								</tr>

								<tr>
									<td align="right">Images</td>
									<td>
										<?php foreach ($imgs as $img): ?>
											<img src="<?= $img ?>" width="90" style="margin-right:5px;border:1px solid #ccc">
										<?php endforeach; ?>
									</td>
								</tr>

								<tr>
									<td></td>
									<td>
										<button type="submit" name="btn" class="search_but">Save</button>
										<button type="button" onclick="history.go(-1)" class="search_but">Back</button>
									</td>
								</tr>

							</table>
						</form>

					</div>
				</div>
			</div>

		<?php else: ?>

			<!-- LISTING MODE -->

			<script src="<?= SITE_URL ?>js/jquery.popup.js"></script>

			<style>.flexigrid{width:100%!important;}</style>

			<input type="hidden" id="viewType" value="<?= $view_type ?>">
			<input type="hidden" id="categoryId" value="<?= $category_id ?>">
			<input type="hidden" id="filterID" value="<?= $filter_id_no ?>">

			<div class="set_cate_options">

				<input type="hidden" id="get_filter_id_no" value="<?= $filter_id_no ?>">

				Select Category:
				<select onchange="set_option_lists(this.value)" id="get_main_category_value">
					<option value="" <?= ($category_id == '' ? 'selected' : '') ?>>All</option>

					<?php foreach ($categories as $cat): ?>
						<?php 
							$catname = $cat['Category'];
							$sel = ($category_id == $catname) ? 'selected' : '';
						?>
						<option value="<?= $catname ?>" <?= $sel ?>><?= $catname ?></option>
					<?php endforeach; ?>
				</select>

				<!-- AUTO DYNAMIC FILTERS -->
				<select name="Line_Item_Type" onchange="applyFilterAndRefresh();"></select>
				<select name="Setting_Type" onchange="applyFilterAndRefresh();"></select>
				<select name="Chain_Type" onchange="applyFilterAndRefresh();"></select>
				<select name="Clasp" onchange="applyFilterAndRefresh();"></select>
				<select name="Width" onchange="applyFilterAndRefresh();"></select>
			</div>

			<br>

			<div class="ebayExportResponse"></div>
			<table id="results" style="display:none;"></table>

			<!-- FLEXIGRID CONFIG -->
			<script>
				var SITE_URL = "<?= SITE_URL ?>";

				document.addEventListener("DOMContentLoaded", function(){
					loadDynamicFilters();
				});

				function set_option_lists(category){
					let cleanCat = encodeURIComponent(category.trim());
					let base = "<?= SITE_URL ?>admin/jwellery_women/view/HD/";
					let filter_id = $('#get_filter_id_no').val() || 0;

					window.location = base + filter_id + "/" + cleanCat + "/";
				}

				function clean(v){
					if (!v || v == "null") return "";
					return v;
				}

				function applyFilterAndRefresh(){
					let current = new URL(window.location.href);
					let params  = current.searchParams;

					let keys = ['Line_Item_Type','Setting_Type','Chain_Type','Clasp','Width'];

					keys.forEach(k => {
						let v = clean($('select[name='+k+']').val());
						if (v == "") params.delete(k);
						else params.set(k,v);
					});

					window.location = current.pathname + "?" + params.toString();
				}

				function loadDynamicFilters(){
					let urlp = new URL(window.location.href).searchParams;

					let params = {
						category: clean($('#get_main_category_value').val()),
						Line_Item_Type: clean(urlp.get('Line_Item_Type')),
						Setting_Type:   clean(urlp.get('Setting_Type')),
						Chain_Type:     clean(urlp.get('Chain_Type')),
						Clasp:          clean(urlp.get('Clasp')),
						Width:          clean(urlp.get('Width'))
					};

					$.get(SITE_URL + "admin/jwellery_women/getDynamicFilters", params, function(data){
						fillSel('Line_Item_Type', data.Line_Item_Type);
						fillSel('Setting_Type',   data.Setting_Type);
						fillSel('Chain_Type',     data.Chain_Type);
						fillSel('Clasp',          data.Clasp);
						fillSel('Width',          data.Width);
					}, 'json');
				}

				function fillSel(name, arr){
					let current = clean(new URL(window.location.href).searchParams.get(name));
					let html = '<option value="">All '+name.replace(/_/g, " ")+'</option>';

					if (Array.isArray(arr)){
						arr.forEach(v=>{
							let sel = (current == v) ? 'selected' : '';
							html += `<option value="${v}" ${sel}>${v}</option>`;
						});
					}

					let s = $('select[name='+name+']');
					s.html(html);

					if (current !== "" && !arr.includes(current)){
						s.append(`<option value="${current}" selected>${current}</option>`);
					}
				}
			</script>

		<?php endif; ?>
	</div>
</div>