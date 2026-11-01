<?php
class CI_Model {}
class FixedBuilderTestDb {
    public function list_fields($table) {
        if ($table !== 'filtered_diamond_products_fixed') throw new Exception('Wrong inventory table');
        return array('id', 'sku', 'carat', 'color', 'clarity', 'shape',
            'cut', 'polish', 'symmetry', 'fluorescence',
            'certificate_number', 'retail_price', 'image_url', 'video_url');
    }
    public function escape($value) { return "'".str_replace("'", "''", $value)."'"; }
}
require dirname(__DIR__).'/application/models/Diamondmodel.php';
$model = (new ReflectionClass('Diamondmodel'))->newInstanceWithoutConstructor();
$model->db = new FixedBuilderTestDb();
$method = new ReflectionMethod('Diamondmodel', 'builderFixedSource');
$method->setAccessible(true);
$sql = $method->invoke($model);
foreach (array('filtered_diamond_products_fixed', '`shape`', '`carat`',
    '`color`', '`clarity`', '`cut`', 'certificate_number',
    'NULLIF(CAST', 'COALESCE', 'ROUND%', 'PRINCESS%',
    'CUSHION%', 'RADIANT%', 'EMERALD%', 'PEAR%', 'OVAL%',
    'ASSCHER%', 'MARQUISE%', 'HEART%') as $expected) {
    if (strpos($sql, $expected) === false) throw new Exception('Missing projection: '.$expected);
}
if (strpos($sql, "'' AS Cert") === false) throw new Exception('Unverified lab must not be marked GIA');
echo "PASS: fixed builder projection and all ten displayed shapes\n";
