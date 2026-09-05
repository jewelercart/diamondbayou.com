<style>
.uje-wrap { padding: 10px 15px 30px; max-width: 900px; }
.uje-wrap h1 { margin: 0 0 8px; font-size: 22px; }
.uje-meta { color: #666; margin-bottom: 14px; font-size: 13px; }
.uje-msg {
    padding: 10px 14px; margin-bottom: 16px; border-radius: 4px;
    background: #eaf6ea; border: 1px solid #b7dfb7; color: #2c662d; font-size: 13px;
}
.uje-slot {
    display: flex; gap: 16px; align-items: flex-start;
    padding: 14px 0; border-bottom: 1px solid #e5e5e5;
}
.uje-slot label.uje-title { font-weight: 600; font-size: 13px; display: block; margin-bottom: 6px; }
.uje-preview {
    width: 110px; height: 110px; object-fit: cover; border: 1px solid #ddd;
    border-radius: 4px; background: #f5f5f5; flex-shrink: 0;
}
.uje-preview-empty {
    width: 110px; height: 110px; border: 1px dashed #ccc; border-radius: 4px;
    display: flex; align-items: center; justify-content: center;
    color: #aaa; font-size: 11px; text-align: center; flex-shrink: 0;
}
.uje-hint { font-size: 11px; color: #888; margin-top: 6px; }
.uje-actions { margin-top: 20px; }
.uje-actions button, .uje-actions a.btn-secondary {
    padding: 8px 16px; border-radius: 4px; text-decoration: none; cursor: pointer; font-size: 13px;
}
.uje-actions button { border: 1px solid #337ab7; background: #337ab7; color: #fff; }
.uje-actions a.btn-secondary { border: 1px solid #ccc; background: #fff; color: #333; margin-left: 8px; }
</style>

<?php
if (!isset($row)) { $row = array(); }
if (!isset($gallery)) { $gallery = array('', '', '', ''); }
if (!isset($back_url)) { $back_url = SITE_URL . 'urban_jewelry_admin/listing?pc=tpj&cp=tpj22'; }

function uje_preview($url)
{
    $url = trim((string) $url);
    if ($url === '') {
        echo '<div class="uje-preview-empty">No image</div>';
        return;
    }
    echo '<img class="uje-preview" src="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" alt="" />';
}
?>

<div class="inner">
  <div class="contentpanel">
    <div><?php echo function_exists('admin_main_menu_list') ? admin_main_menu_list() : ''; ?></div>

    <div class="uje-wrap">
      <h1>Edit Images</h1>
      <div class="uje-meta">
        <?php echo htmlspecialchars((string) (isset($row['product_name']) ? $row['product_name'] : ''), ENT_QUOTES, 'UTF-8'); ?>
        &nbsp;|&nbsp; SKU: <b><?php echo htmlspecialchars((string) (isset($row['sku']) ? $row['sku'] : ''), ENT_QUOTES, 'UTF-8'); ?></b>
        &nbsp;|&nbsp; ID: <?php echo (int) (isset($row['id']) ? $row['id'] : 0); ?>
      </div>

      <?php if (!empty($msg)) { ?>
        <div class="uje-msg"><?php echo htmlspecialchars($msg, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php } ?>

      <form method="post" enctype="multipart/form-data" action="<?php echo SITE_URL; ?>urban_jewelry_admin/save_image">
        <input type="hidden" name="id" value="<?php echo (int) (isset($row['id']) ? $row['id'] : 0); ?>" />

        <div class="uje-slot">
          <?php uje_preview(isset($row['image_main_url']) ? $row['image_main_url'] : ''); ?>
          <div>
            <label class="uje-title">Main Image</label>
            <input type="file" name="main_image" accept="image/*" />
            <div class="uje-hint">Recommended size: 800 &times; 800px (square). Leave blank to keep the current image.</div>
          </div>
        </div>

        <?php for ($i = 0; $i < 4; $i++) { ?>
          <div class="uje-slot">
            <?php uje_preview(isset($gallery[$i]) ? $gallery[$i] : ''); ?>
            <div>
              <label class="uje-title">Gallery Image <?php echo $i + 1; ?></label>
              <input type="file" name="gallery_image_<?php echo $i; ?>" accept="image/*" />
              <div class="uje-hint">Recommended size: 800 &times; 800px (square). Leave blank to keep the current image.</div>
            </div>
          </div>
        <?php } ?>

        <div class="uje-actions">
          <button type="submit">Save Images</button>
          <a class="btn-secondary" href="<?php echo htmlspecialchars($back_url, ENT_QUOTES, 'UTF-8'); ?>">Back to Listing</a>
        </div>
      </form>
    </div>
  </div>
</div>
