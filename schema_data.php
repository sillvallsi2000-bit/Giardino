<?php
// Встановлюємо header для JSON
header('Content-Type: application/json; charset=utf-8');

// Підключаємо JSON-файл із даними
$jsonFile = __DIR__ . '/json/index.json';

if (file_exists($jsonFile)) {
    echo file_get_contents($jsonFile);
} else {
    echo json_encode([
        "error" => "Файл JSON не знайдено"
    ]);
}
