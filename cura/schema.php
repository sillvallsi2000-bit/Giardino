<?php
$page = basename($_SERVER['SCRIPT_NAME'], '.php');

$schemaMap = [
	'Potatura_olivo'    => 'Potatura_olivo.json',
	'Consigli'    => 'Consigli.json'
];

if (isset($schemaMap[$page])) {
    $jsonPath = $_SERVER['DOCUMENT_ROOT'] . '/json/' . $schemaMap[$page];
    if (file_exists($jsonPath)) {
        echo '<script type="application/ld+json">';
        echo file_get_contents($jsonPath);
        echo '</script>';
    }
}
?>
