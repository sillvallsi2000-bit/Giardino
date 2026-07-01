<?php
$page = basename($_SERVER['SCRIPT_NAME'], '.php');

$schemaMap = [
    'index' => 'index.json',
    'piante' => 'piante.json',
    'Mediterranee' => 'Mediterranee.json',
    'Alberi' => 'Alberi.json',
    'Coltivate' => 'Coltivate.json',
    'Ornamentali' => 'Ornamentali.json',
    'giardini' => 'giardini.json',
    'cura' => 'cura.json',
    'Potatura_olivo' => 'Potatura_olivo.json',
    'Consigli' => 'Consigli.json',
	'/Consigli/alendario_lunare' => 'alendario_lunare.json'
	

];

if (isset($schemaMap[$page])) {
    $jsonPath = __DIR__ . '/json/' . $schemaMap[$page];

    if (file_exists($jsonPath)) {
        echo '<script type="application/ld+json">';
        echo file_get_contents($jsonPath);
        echo '</script>';
    }
}
?>