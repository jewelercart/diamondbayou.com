<div class="inner">
	<div class="contentpanel">

		<!-- main menu start -->
		<div><?php echo admin_main_menu_list(); ?></div>
		<!-- main menu end -->

		<?php if ($action == 'add' || $action == 'edit'): ?>

			<h2 style="padding:10px 0">Edit Jewelry Unlimited Product</h2>

			<div class="blue_man">
				<div class="blue_admin_box1">
					<div class="addcountry_box">
						
						<?php if (isset($details)): ?>
							<?php 
								$id                 = $details['id'];
								$ebayid             = $details['ebayid'];
								$product_url        = $details['product_url'];
								$title              = $details['product_name'];
								$category           = $details['product_category'];
								$subcategory        = $details['product_sub_category'];
								$brand              = $details['product_brand'];
								$gender             = $details['product_gender'];
								$price              = $details['product_price'];
								$prices_variation   = $details['variation_prices'];
								$sku                = $details['product_sku'];
								$spec               = $details['product_specification'];
								$detail             = $details['product_details'];

								$main_img           = $details['product_main_img'];
								$gallery_images     = json_decode($details['product_gallery_imges'], true);

								if (!is_array($gallery_images)) $gallery_images = [];
							?>
						<?php endif; ?>

						<form method="post" enctype="multipart/form-data">
							<table width="90%" border="0" cellspacing="0" cellpadding="8" class="table_border">

								<tr>
									<td align="right">Product Name</td>
									<td><?= htmlspecialchars($title) ?></td>
								</tr>

								<tr>
									<td align="right">SKU</td>
									<td><?= htmlspecialchars($sku) ?></td>
								</tr>

								<tr>
									<td align="right">Category</td>
									<td><?= htmlspecialchars($category) ?> / <?= htmlspecialchars($subcategory) ?></td>
								</tr>

								<tr>
									<td align="right">Brand</td>
									<td><?= htmlspecialchars($brand) ?></td>
								</tr>

								<tr>
									<td align="right">Gender</td>
									<td><?= htmlspecialchars($gender) ?></td>
								</tr>

								<tr>
									<td align="right">Price</td>
									<td>$<?= number_format($price,2) ?></td>
								</tr>

								<tr>
									<td align="right">Product Specification</td>
									<td><?= nl2br(htmlspecialchars($spec)) ?></td>
                                </tr>

                                <tr>
									<td align="right">Product Details</td>
									<td><?= nl2br(htmlspecialchars($detail)) ?></td>
								</tr>

                                <tr>
									<td align="right">Main Image</td>
									<td>
										<?php if (!empty($main_img)): ?>
											<img src="<?= $main_img ?>" width="120" style="border:1px solid #ccc">
										<?php endif; ?>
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

			<style>.flexigrid {width:100%!important;}</style>

			<input type="hidden" id="viewType" value="<?= $view_type ?>">
			<input type="hidden" id="filterID" value="<?= $filter_id_no ?>">

			<div class="set_cate_options">
				<input type="hidden" id="get_filter_id_no" value="<?= $filter_id_no ?>">

				Filter SKU:
				<select onchange="applyFilterAndRefresh();" name="product_sku">
					<option value="">All SKU</option>
					<?php foreach ($opt_sku as $row): ?>
						<?php $sel = ($_GET['product_sku'] ?? '') == $row ? 'selected' : ''; ?>
						<option value="<?= $row ?>" <?= $sel ?>><?= $row ?></option>
					<?php endforeach; ?>
				</select>

				Filter Name:
				<select onchange="applyFilterAndRefresh();" name="product_name">
					<option value="">All Name</option>
					<?php foreach ($opt_name as $row): ?>
						<?php $sel = ($_GET['product_name'] ?? '') == $row ? 'selected' : ''; ?>
						<option value="<?= $row ?>" <?= $sel ?>><?= $row ?></option>
					<?php endforeach; ?>
				</select>

				Filter Category:
				<select onchange="applyFilterAndRefresh();" name="product_category">
					<option value="">All Category</option>
					<?php foreach ($opt_category as $row): ?>
						<?php $sel = ($_GET['product_category'] ?? '') == $row ? 'selected' : ''; ?>
						<option value="<?= $row ?>" <?= $sel ?>><?= $row ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<br>

			<table id="results" style="display:none;"></table>

			<script>
				function clean(v){
					if (!v || v === "null") return "";
					return v;
				}

				function applyFilterAndRefresh(){
					let params = new URL(window.location.href).searchParams;
					let keys = ['product_sku','product_name','product_category'];

					keys.forEach(k => {
						let v = clean($('select[name='+k+']').val());
						if (v == "") params.delete(k); else params.set(k,v);
					});

					window.location = window.location.pathname + "?" + params.toString();
				}
			</script>

		<?php endif; ?>
	</div>
</div>