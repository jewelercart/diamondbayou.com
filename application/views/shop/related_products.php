<?php defined('BASEPATH') OR exit('No direct script access allowed');
$items = isset($related_products) && is_array($related_products) ? $related_products : array();
if (empty($items)) { return; }
?>
<section class="db-related" aria-labelledby="db-related-title">
  <div class="db-related-head">
    <h2 id="db-related-title">You May Also Like</h2>
    <div class="db-related-controls">
      <button type="button" aria-label="Previous products" onclick="dbRelatedMove(-1)">&#8249;</button>
      <button type="button" aria-label="Next products" onclick="dbRelatedMove(1)">&#8250;</button>
    </div>
  </div>
  <div class="db-related-track" id="db-related-track">
    <?php foreach ($items as $item) {
      $price = isset($item['price']) ? (float) preg_replace('/[^0-9.]/', '', (string) $item['price']) : 0;
    ?>
      <a class="db-related-card" href="<?php echo htmlspecialchars($item['detail_url'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="db-related-image"><img src="<?php echo htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy"></span>
        <span class="db-related-name"><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></span>
        <span class="db-related-price"><?php echo $price > 0 ? '$' . number_format($price, 2, '.', ',') : 'Price on request'; ?></span>
      </a>
    <?php } ?>
  </div>
</section>
<style>
.db-related{max-width:1400px;margin:0 auto;padding:56px 24px 64px;color:#152c44}
.db-related-head{display:flex;justify-content:space-between;align-items:center;gap:20px;margin-bottom:28px}
.db-related h2{font-family:Georgia,serif;font-size:clamp(28px,3vw,40px);font-weight:400;margin:0}
.db-related-controls{display:flex}
.db-related-controls button{width:48px;height:44px;border:1px solid #d4d6d8;background:#f4f4f2;color:#152c44;font-size:30px;line-height:1;cursor:pointer}
.db-related-controls button+button{border-left:0}
.db-related-controls button:hover{background:#e6e8e9}
.db-related-track{display:grid;grid-auto-flow:column;grid-auto-columns:calc((100% - 72px)/4);gap:24px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none}
.db-related-track::-webkit-scrollbar{display:none}
.db-related-card{display:block;min-width:0;color:inherit;text-decoration:none;scroll-snap-align:start}
.db-related-image{display:block;aspect-ratio:1/1;background:#f6f5f3;overflow:hidden}
.db-related-image img{width:100%;height:100%;object-fit:contain}
.db-related-name{display:block;margin:15px 0 8px;font-size:16px;line-height:1.35;min-height:44px}
.db-related-price{display:block;font-size:15px}
@media(max-width:900px){.db-related-track{grid-auto-columns:calc((100% - 20px)/2);gap:20px}}
@media(max-width:560px){.db-related{padding:38px 16px 48px}.db-related-track{grid-auto-columns:78%;gap:14px}.db-related-controls button{width:40px;height:38px}}
</style>
<script>
function dbRelatedMove(direction){
  var track=document.getElementById('db-related-track');
  if(!track){return;}
  var card=track.querySelector('.db-related-card');
  if(!card){return;}
  var gap=parseFloat(window.getComputedStyle(track).columnGap)||0;
  track.scrollBy({left:direction*(card.getBoundingClientRect().width+gap),behavior:'smooth'});
}
</script>
