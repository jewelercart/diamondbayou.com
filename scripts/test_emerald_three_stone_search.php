<?php
// Run with: php scripts/test_emerald_three_stone_search.php
class CI_Model {}
class SearchSession {
    public $shape = 'emerald';
    public function userdata($key) {
        $values = array(
            'ringID' => 'overnight-18760',
            'three_stone_included_sides' => array('shape' => $this->shape),
            'three_stone_selected_shape' => $this->shape,
            'shape' => $this->shape === 'emerald' ? 'E' : 'B',
            'three_stone_quality' => 'si1_si2',
            'searchminprice' => 150, 'searchmaxprice' => 1000000,
            'caratmin' => 0.5, 'caratmax' => 15,
            'cutmin' => 0, 'cutmax' => 3,
            'colormin' => 0, 'colormax' => 8,
            'claritymin' => 0, 'claritymax' => 9
        );
        return isset($values[$key]) ? $values[$key] : null;
    }
}
class SearchResult {
    public function result_array() { return array(); }
    public function row_array() { return array('cnt' => 0); }
}
class SearchDb {
    public $queries = array();
    public function query($sql) { $this->queries[] = $sql; return new SearchResult(); }
}
class SearchCache {
    public function get($key) { return false; }
    public function save($key, $value, $seconds) {}
}
function config_item($key) { return $key === 'table_perfix' ? 'dev_' : null; }
define('BASEPATH', dirname(__DIR__) . '/system/');
require dirname(__DIR__) . '/application/models/Diamondmodel.php';
$model = (new ReflectionClass('Diamondmodel'))->newInstanceWithoutConstructor();
$model->session = new SearchSession();
$model->db = new SearchDb();
$model->cache = new SearchCache();
$model->getSearchBomi(1, 10, 'price', 'asc', '', 'title', '', 'tothreestone');
$emeraldSql = $model->db->queries[0];
if (strpos($emeraldSql, "UPPER(TRIM(COALESCE(dev_index.cut, ''))) NOT IN") !== false
    || strpos($emeraldSql, "dev_index.shape in ('Emerald','E')") === false
    || strpos($emeraldSql, "UPPER(TRIM(dev_index.color)) IN ('G','H')") === false) {
    throw new Exception('Emerald center search filters are incorrect');
}
$model->session->shape = 'round';
$model->db->queries = array();
$model->getSearchBomi(1, 10, 'price', 'asc', '', 'title', '', 'tothreestone');
if (stripos($model->db->queries[1], 'dev_index.cut') !== false) {
    throw new Exception('Round center search must not filter Cut');
}
$model->session->shape = 'princess';
$model->db->queries = array();
$model->getSearchBomi(1, 10, 'price', 'asc', '', 'title', '', 'tothreestone');
if (stripos($model->db->queries[1], 'dev_index.cut') !== false) {
    throw new Exception('Princess center search must not filter Cut');
}
echo "PASS: Emerald, Round and Princess allow blank Cut\n";
