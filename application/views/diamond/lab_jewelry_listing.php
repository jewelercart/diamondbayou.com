<style>
.ljp-wrap { max-width: 1200px; margin: 0 auto; padding: 30px 15px 60px; }
.ljp-wrap h1 { font-size: 26px; margin: 0 0 6px; }
.ljp-meta { color: #777; margin-bottom: 24px; font-size: 13px; }
.ljp-grid {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 22px;
}
.ljp-card {
    border: 1px solid #eee; border-radius: 4px; padding: 12px; text-align: center;
    background: #fff;
}
.ljp-card img.ljp-thumb, .ljp-card video.ljp-thumb {
    width: 100%; height: 200px; object-fit: cover; border-radius: 3px; background: #f5f5f5;
}
.ljp-card .ljp-name { margin: 10px 0 4px; font-size: 14px; color: #333; }
.ljp-card .ljp-price { font-weight: 600; color: #a97142; }
.ljp-empty { padding: 60px 0; text-align: center; color: #888; }
.ljp-paging { margin-top: 30px; text-align: center; }
.ljp-paging a, .ljp-paging span {
    display: inline-block; padding: 6px 12px; margin: 0 3px;
    border: 1px solid #ddd; border-radius: 3px; text-decoration: none; color: #333;
}
.ljp-paging a.active { background: #333; color: #fff; border-color: #333; }
</style>

<?php
if (!isset($rows)) { $rows = array(); }
if (!isset($name_col)) { $name_col = ''; }
if (!isset($price_col)) { $price_col = ''; }
if (!isset($image_col)) { $image_col = ''; }
if (!isset($video_col)) { $video_col = ''; }
if (!isset($table_missing)) { $table_missing = false; }
if (!isset($lab_jewelry_label)) { $lab_jewelry_label = 'All Lab Jewelry'; }

if (!function_exists('ljp_is_http_url')) {
    function ljp_is_http_url($v)
    {
        $v = trim((string) $v);
        return (stripos($v, 'http://') === 0 || stripos($v, 'https://') === 0) ? $v : '';
    }
}
?>

<div class="ljp-wrap">
    <h1><?php echo htmlspecialchars($lab_jewelry_label, ENT_QUOTES, 'UTF-8'); ?></h1>
    <div class="ljp-meta"><?php echo (int) $total; ?> item<?php echo ((int) $total === 1) ? '' : 's'; ?></div>

    <?php if ($table_missing) { ?>
        <div class="ljp-empty">Lab Jewelry catalog isn't available right now. Please check back soon.</div>
    <?php } elseif (empty($rows)) { ?>
        <div class="ljp-empty">No items found in this collection yet.</div>
    <?php } else { ?>
        <div class="ljp-grid">
            <?php foreach ($rows as $row) {
                $name  = $name_col !== '' && isset($row[$name_col]) ? (string) $row[$name_col] : '';
                $price = $price_col !== '' && isset($row[$price_col]) ? $row[$price_col] : '';
                $image_url = $image_col !== '' && isset($row[$image_col]) ? ljp_is_http_url($row[$image_col]) : '';
                $video_url = $video_col !== '' && isset($row[$video_col]) ? ljp_is_http_url($row[$video_col]) : '';
            ?>
            <div class="ljp-card">
                <?php if ($image_url !== '') { ?>
                    <img class="ljp-thumb" src="<?php echo htmlspecialchars($image_url, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" />
                <?php } elseif ($video_url !== '') { ?>
                    <video class="ljp-thumb" controls preload="none" src="<?php echo htmlspecialchars($video_url, ENT_QUOTES, 'UTF-8'); ?>"></video>
                <?php } ?>
                <div class="ljp-name"><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php if ($price !== '') { ?>
                    <div class="ljp-price">$<?php echo htmlspecialchars(number_format((float) $price, 2), ENT_QUOTES, 'UTF-8'); ?></div>
                <?php } ?>
            </div>
            <?php } ?>
        </div>

        <?php
          $totp = max(1, (int) $total_pages);
          $cur  = (int) $page;
          $base = SITE_URL . 'diamonds/lab-jewelry/' . rawurlencode($slug) . '?page=';
        ?>
        <?php if ($totp > 1) { ?>
        <div class="ljp-paging">
          <?php if ($cur > 1) { ?><a href="<?php echo $base . ($cur - 1); ?>">&laquo; Prev</a><?php } ?>
          <?php
            $start = max(1, $cur - 2);
            $end   = min($totp, $cur + 2);
            for ($i = $start; $i <= $end; $i++) {
                $cls = ($i === $cur) ? 'active' : '';
                echo '<a class="' . $cls . '" href="' . $base . $i . '">' . $i . '</a>';
            }
          ?>
          <?php if ($cur < $totp) { ?><a href="<?php echo $base . ($cur + 1); ?>">Next &raquo;</a><?php } ?>
        </div>
        <?php } ?>
    <?php } ?>
</div>
