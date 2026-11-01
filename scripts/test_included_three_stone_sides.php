<?php
// Run with: php scripts/test_included_three_stone_sides.php
class CI_Model {}
class TestSession {
    public $quality = 'si1_si2';
    public function userdata($key) { return $key === 'three_stone_quality' ? $this->quality : null; }
}
define('BASEPATH', dirname(__DIR__) . '/system/');
require dirname(__DIR__) . '/application/models/Ringbuildermodel.php';

$model = (new ReflectionClass('Ringbuildermodel'))->newInstanceWithoutConstructor();
$model->session = new TestSession();
$setting = array('id' => 18986, 'SideDiamondNumber' => 2,
    'TotalDiamondWeight' => '2.2100 ct', 'supported_shape' => 'Round');
$included = $model->includedSideDiamonds($setting);
if (!$included || $included['center_min'] !== 3.68 || $included['center_max'] !== 4.42
    || $included['total'] !== 2.21 || $included['shape'] !== 'round') {
    throw new Exception('Wrong range for the 2.21 ct included pair');
}
$baguetteSetting = array('SideDiamondNumber' => 2, 'TotalDiamondWeight' => '2.4600',
    'NoOfGemstones' => 2, 'GemstoneType' => 'Diamond', 'GemstoneCaratWeight' => '0.23000',
    'fractioncenter' => '2 ct tw', 'fractionsemimount' => '1/2 ct tw', 'supported_shape' => 'Emerald');
$baguetteSides = $model->includedSideDiamonds($baguetteSetting);
if ($baguetteSides['total'] !== 0.46 || $baguetteSides['total_label'] !== '0.46'
    || $baguetteSides['center_min'] !== 0.77 || $baguetteSides['center_max'] !== 0.92) {
    throw new Exception('Nominal center was included in the baguette side weight');
}
$alreadySideOnly = $baguetteSetting;
$alreadySideOnly['TotalDiamondWeight'] = '0.4600';
if ($model->includedSideDiamonds($alreadySideOnly)['total'] !== 0.46) {
    throw new Exception('Side-only weight was incorrectly reduced');
}
$fractionalCenter = $baguetteSetting;
$fractionalCenter['TotalDiamondWeight'] = '0.9900';
$fractionalCenter['GemstoneCaratWeight'] = '0.12000';
$fractionalCenter['fractioncenter'] = '3/4 ct tw';
$fractionalCenter['fractionsemimount'] = '1/4 ct tw';
if ($model->includedSideDiamonds($fractionalCenter)['total'] !== 0.24) {
    throw new Exception('Fractional nominal center was not removed');
}
$otherShape = $baguetteSetting;
$otherShape['TotalDiamondWeight'] = '2.1400';
$otherShape['GemstoneCaratWeight'] = '0.07000';
$otherShape['fractionsemimount'] = '1/8 ct tw';
if ($model->includedSideDiamonds($otherShape)['total'] !== 0.14) {
    throw new Exception('Two-carat nominal center was not removed for another shape');
}
foreach (array(3.68, 4.00, 4.42) as $carat) {
    if (!$model->centerFitsIncludedSides($setting, array('carat' => $carat, 'shape' => 'B', 'clarity' => 'SI1', 'color' => 'G', 'cut' => 'Excellent'))) {
        throw new Exception('Compatible center rejected: ' . $carat);
    }
}
foreach (array(3.67, 4.43) as $carat) {
    if ($model->centerFitsIncludedSides($setting, array('carat' => $carat, 'shape' => 'B', 'clarity' => 'SI1', 'color' => 'G', 'cut' => 'Excellent'))) {
        throw new Exception('Out-of-range center accepted: ' . $carat);
    }
}
if ($model->centerFitsIncludedSides($setting, array('carat' => 4.00, 'shape' => 'PR', 'clarity' => 'SI1', 'color' => 'G', 'cut' => 'Excellent'))) {
    throw new Exception('Wrong center shape accepted');
}
if ($model->centerFitsIncludedSides($setting, array('carat' => 4.00, 'shape' => 'B', 'clarity' => 'VS1', 'color' => 'F', 'cut' => 'Excellent'))) {
    throw new Exception('Premium quality accepted for default setting');
}
$model->session->quality = 'vs1_vs2';
if (!$model->centerFitsIncludedSides($setting, array('carat' => 4.00, 'shape' => 'B', 'clarity' => 'VVS2', 'color' => 'F', 'cut' => 'Excellent'))
    || $model->centerFitsIncludedSides($setting, array('carat' => 4.00, 'shape' => 'B', 'clarity' => 'SI1', 'color' => 'H', 'cut' => 'Excellent'))) {
    throw new Exception('Premium quality matching is wrong');
}
if (!$model->centerFitsIncludedSides($setting, array('carat' => 4.00, 'shape' => 'B', 'clarity' => 'VVS2', 'color' => 'F', 'cut' => 'N/A'))) {
    throw new Exception('Missing Cut grade rejected');
}
$emeraldSetting = array('SideDiamondNumber' => 2, 'TotalDiamondWeight' => '2.2100', 'supported_shape' => 'Emerald');
$model->session->quality = 'si1_si2';
if (!$model->centerFitsIncludedSides($emeraldSetting, array('carat' => 4.00, 'shape' => 'Emerald', 'clarity' => 'VS2', 'color' => 'G', 'cut' => ''))) {
    throw new Exception('Emerald with blank Cut was rejected');
}
echo "PASS: included sides give a fixed 3.68–4.42 ct Round center range\n";
