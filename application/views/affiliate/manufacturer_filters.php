<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="manufacturer-filter-panel">
  <h4>Manufacturer filters</h4>
  <label for="manufacturer_search">Search products</label>
  <div class="manufacturer-filter-search">
    <input id="manufacturer_search" type="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>" placeholder="SKU or product name" />
    <button type="button" class="manufacturer-filter-search-button">Search</button>
  </div>
  <?php foreach ($groups as $group) { ?>
    <div class="manufacturer-filter-group" data-source="<?php echo htmlspecialchars($group['source'], ENT_QUOTES, 'UTF-8'); ?>">
      <h5><?php echo htmlspecialchars($group['label'], ENT_QUOTES, 'UTF-8'); ?></h5>
      <button type="button" class="manufacturer-filter-reset" data-source="<?php echo htmlspecialchars($group['source'], ENT_QUOTES, 'UTF-8'); ?>">Reset filters</button>
      <?php if ($group['categories']) { ?>
        <label>Category
          <select class="manufacturer-category" data-source="<?php echo htmlspecialchars($group['source'], ENT_QUOTES, 'UTF-8'); ?>">
            <option value="">All categories</option>
            <?php foreach ($group['categories'] as $category) { ?>
              <option value="<?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $category === $group['category'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?></option>
            <?php } ?>
          </select>
        </label>
      <?php } else { ?>
        <p>Use search to refine products.</p>
      <?php } ?>
      <?php foreach ($group['facets'] as $facet) { ?>
        <?php if (!empty($facet['multi'])) { ?>
          <fieldset class="manufacturer-facet-set">
            <legend><?php echo htmlspecialchars($facet['label'], ENT_QUOTES, 'UTF-8'); ?></legend>
            <?php foreach ($facet['options'] as $option) { ?>
              <label><input type="checkbox" class="manufacturer-facet-multi" data-source="<?php echo htmlspecialchars($group['source'], ENT_QUOTES, 'UTF-8'); ?>" data-key="<?php echo htmlspecialchars($facet['key'], ENT_QUOTES, 'UTF-8'); ?>" value="<?php echo htmlspecialchars($option, ENT_QUOTES, 'UTF-8'); ?>" <?php echo in_array($option, $facet['value'], true) ? 'checked' : ''; ?> /> <?php echo htmlspecialchars($option, ENT_QUOTES, 'UTF-8'); ?></label>
            <?php } ?>
          </fieldset>
        <?php } else { ?>
        <label><?php echo htmlspecialchars($facet['label'], ENT_QUOTES, 'UTF-8'); ?>
          <select class="manufacturer-facet" data-source="<?php echo htmlspecialchars($group['source'], ENT_QUOTES, 'UTF-8'); ?>" data-key="<?php echo htmlspecialchars($facet['key'], ENT_QUOTES, 'UTF-8'); ?>">
            <option value="">All <?php echo htmlspecialchars($facet['label'], ENT_QUOTES, 'UTF-8'); ?></option>
            <?php foreach ($facet['options'] as $option) { ?>
              <option value="<?php echo htmlspecialchars($option, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $option === $facet['value'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($option, ENT_QUOTES, 'UTF-8'); ?></option>
            <?php } ?>
          </select>
        </label>
        <?php } ?>
      <?php } ?>
    </div>
  <?php } ?>
</div>
