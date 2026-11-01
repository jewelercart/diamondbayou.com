<?php
$cause_options = array(
    'clean-water' => array('label' => 'Clean Water', 'image' => 'cause-clean-water.jpg'),
    'clean-air' => array('label' => 'Clean Air', 'image' => 'cause-clean-air.jpg'),
    'education' => array('label' => 'Education', 'image' => 'cause-education.jpg'),
    'poverty' => array('label' => 'Poverty', 'image' => 'cause-poverty.jpg'),
    'hunger' => array('label' => 'Hunger', 'image' => 'cause-hunger.jpg'),
);
$cause_rate = 0.025;
$cause_subtotal = isset($cause_subtotal) ? (float) $cause_subtotal : 0;
$selected_cause = (string) $this->session->userdata('checkout_cause');
if (!isset($cause_options[$selected_cause])) {
    $selected_cause = 'clean-water';
}
$cause_amount = round($cause_subtotal * $cause_rate, 2);
?>
<style>
  .db-cause-picker{margin:18px 0 10px;padding:18px;border:1px solid #d7e0e8;background:#fff}.db-cause-picker__head{text-align:center;margin-bottom:14px}.db-cause-picker__head h3{margin:0 0 5px;color:#062e4f;font-size:20px}.db-cause-picker__head p{margin:0;color:#566675;font-size:13px}.db-cause-picker__grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:8px}.db-cause-card{position:relative;display:block;margin:0;cursor:pointer}.db-cause-card input{position:absolute;opacity:0;pointer-events:none}.db-cause-card__body{height:100%;border:2px solid #e1e6eb;border-radius:4px;overflow:hidden;background:#fff;transition:border-color .15s,box-shadow .15s}.db-cause-card img{display:block;width:100%;height:74px;object-fit:cover}.db-cause-card__label{display:block;padding:8px 4px;text-align:center;color:#102f49;font-size:12px;font-weight:600}.db-cause-card input:checked+.db-cause-card__body{border-color:#062e4f;box-shadow:0 0 0 1px #062e4f}.db-cause-picker__result{margin:14px 0 0;text-align:center;color:#263b4c;font-size:13px}.db-cause-picker__result strong{color:#062e4f}@media(max-width:767px){.db-cause-picker__grid{grid-template-columns:repeat(2,minmax(0,1fr))}.db-cause-card:last-child{grid-column:1/-1}.db-cause-card img{height:88px}}
</style>
<section class="db-cause-picker" data-subtotal="<?= htmlspecialchars(number_format($cause_subtotal, 2, '.', ''), ENT_QUOTES, 'UTF-8'); ?>" data-rate="<?= $cause_rate; ?>" aria-labelledby="db-cause-heading">
  <div class="db-cause-picker__head">
    <h3 id="db-cause-heading">Pick Your Stand</h3>
    <p>Diamond Bayou gives 2.5% of your purchase to the cause you choose.</p>
  </div>
  <div class="db-cause-picker__grid">
    <?php foreach ($cause_options as $cause_key => $cause_option) { ?>
      <label class="db-cause-card">
        <input type="radio" name="cause" value="<?= htmlspecialchars($cause_key, ENT_QUOTES, 'UTF-8'); ?>" <?= $selected_cause === $cause_key ? 'checked' : ''; ?>>
        <span class="db-cause-card__body">
          <img src="<?= base_url('assets/giving_back/img/' . $cause_option['image']); ?>" alt="">
          <span class="db-cause-card__label"><?= htmlspecialchars($cause_option['label'], ENT_QUOTES, 'UTF-8'); ?></span>
        </span>
      </label>
    <?php } ?>
  </div>
  <p class="db-cause-picker__result">Your selection: <strong data-cause-name></strong> &mdash; Diamond Bayou contribution: <strong>$<span data-cause-amount><?= number_format($cause_amount, 2); ?></span></strong></p>
  <input type="hidden" name="cause_amount" value="<?= number_format($cause_amount, 2, '.', ''); ?>" data-cause-amount-input>
</section>
<script>
(function () {
  var picker = document.currentScript.previousElementSibling;
  if (!picker || !picker.classList.contains('db-cause-picker')) return;
  var labels = <?= json_encode(array_map(function ($option) { return $option['label']; }, $cause_options)); ?>;
  var allowed = Object.keys(labels);
  var subtotal = parseFloat(picker.getAttribute('data-subtotal')) || 0;
  var rate = parseFloat(picker.getAttribute('data-rate')) || 0;
  var amountText = picker.querySelector('[data-cause-amount]');
  var amountInput = picker.querySelector('[data-cause-amount-input]');
  var nameText = picker.querySelector('[data-cause-name]');

  function selectCause(value) {
    if (allowed.indexOf(value) === -1) return;
    var input = picker.querySelector('input[name="cause"][value="' + value + '"]');
    if (input) input.checked = true;
  }
  function render() {
    var selected = picker.querySelector('input[name="cause"]:checked');
    var amount = Math.max(0, subtotal * rate).toFixed(2);
    amountText.textContent = amount;
    amountInput.value = amount;
    nameText.textContent = selected ? labels[selected.value] : '';
  }

  try {
    var queryCause = new URLSearchParams(window.location.search).get('cause');
    var rememberedCause = window.localStorage.getItem('db_cause');
    selectCause(queryCause || rememberedCause || '');
  } catch (e) {}

  picker.addEventListener('change', function (event) {
    if (event.target.name !== 'cause') return;
    try { window.localStorage.setItem('db_cause', event.target.value); } catch (e) {}
    render();
  });
  window.dbCauseSetSubtotal = function (value) {
    subtotal = Math.max(0, parseFloat(value) || 0);
    render();
  };
  render();
}());
</script>
