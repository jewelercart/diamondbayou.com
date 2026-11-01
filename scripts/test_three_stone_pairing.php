<?php
// Run with: php scripts/test_three_stone_pairing.php
class CI_Model {}
require dirname(__DIR__).'/application/models/Diamondmodel.php';

$model = (new ReflectionClass('Diamondmodel'))->newInstanceWithoutConstructor();
$center = array('lot'=>'center', 'shape'=>'B', 'carat'=>1.00, 'color'=>'E', 'clarity'=>'VS1', 'Cert'=>'GIA');
$side1 = array('lot'=>'side1', 'shape'=>'B', 'carat'=>0.27, 'color'=>'D', 'clarity'=>'VVS2', 'Cert'=>'GIA', 'price'=>500, 'Meas'=>'3.10x5.00x4.00');
$side2 = array('lot'=>'side2', 'shape'=>'B', 'carat'=>0.23, 'color'=>'F', 'clarity'=>'VS2', 'Cert'=>'GIA', 'price'=>520, 'Meas'=>'3.20x5.10x4.10');

$cases = array(
    'valid 0.27 + 0.23 pair' => array($side1, $side2, true),
    'valid 0.25 + 0.25 pair' => array(array_merge($side1, array('carat'=>0.25)), array_merge($side2, array('carat'=>0.25)), true),
    'valid 0.30 + 0.30 pair' => array(array_merge($side1, array('carat'=>0.30)), array_merge($side2, array('carat'=>0.30)), true),
    'under 50 percent' => array($side1, array_merge($side2, array('carat'=>0.22)), false),
    'over 60 percent' => array($side1, array_merge($side2, array('carat'=>0.34)), false),
    'wrong certificate' => array($side1, array_merge($side2, array('Cert'=>'IGI')), false),
    'color two grades away' => array($side1, array_merge($side2, array('color'=>'G')), false),
    'clarity two grades away' => array($side1, array_merge($side2, array('clarity'=>'SI1')), false),
    'measurements too far apart' => array($side1, array_merge($side2, array('Meas'=>'3.21x5.10x4.10')), false),
    'measurements absent' => array($side1, array_merge($side2, array('Meas'=>'')), false),
    'duplicate stone' => array($side1, array_merge($side2, array('lot'=>'side1')), false),
);

$princessCenter = array_merge($center, array('shape'=>'Princess', 'color'=>'J', 'clarity'=>'SI1'));
$princessSide1 = array_merge($side1, array('shape'=>'PR', 'color'=>'I', 'clarity'=>'VS2', 'Meas'=>'4.30x4.20x2.80'));
$princessSide2 = array_merge($side2, array('shape'=>'Princess', 'color'=>'K', 'clarity'=>'SI2', 'Meas'=>'4.21x4.39x2.89'));
$cases['princess aliases and reversed dimensions'] = array($princessSide1, $princessSide2, true);
$cases['different side shapes remain rejected by default'] = array($side1, $side2, false);

foreach ($cases as $name => $case) {
    $activeCenter = in_array($name, array('princess aliases and reversed dimensions', 'different side shapes remain rejected by default'), true) ? $princessCenter : $center;
    $actual = $model->isValidThreeStoneSidePair($activeCenter, $case[0], $case[1]);
    if ($actual !== $case[2]) {
        fwrite(STDERR, "FAIL: {$name}\n");
        exit(1);
    }
    echo "PASS: {$name}\n";
}

$roundSide1 = array_merge($side1, array('color'=>'I', 'clarity'=>'VS2'));
$roundSide2 = array_merge($side2, array('color'=>'K', 'clarity'=>'SI2'));
if (!$model->isValidThreeStoneSidePair($princessCenter, $roundSide1, $roundSide2, true)) {
    fwrite(STDERR, "FAIL: round side-stone fallback for princess center\n");
    exit(1);
}
if ($model->isValidThreeStoneSidePair($princessCenter, $roundSide1, $princessSide2, true)) {
    fwrite(STDERR, "FAIL: mixed side-stone shapes\n");
    exit(1);
}
echo "PASS: round side-stone fallback for princess center\nPASS: mixed side-stone shapes rejected\n";
