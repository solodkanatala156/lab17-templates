<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/lib/database_class.php';
require_once __DIR__ . '/lib/shablon_class.php';

$db = new Database(__DIR__ . '/data/site.sqlite');

// Створення тестових даних
if ($db->getCount('sections') == 0) {
    $db->insert('sections', [
        'title' => 'Новини'
    ]);

    $db->insert('sections', [
        'title' => 'Навчання'
    ]);
}

if ($db->getCount('articles') == 0) {
    $db->insert('articles', [
        'section_id' => 1,
        'title' => 'Перша стаття',
        'body' => 'Це приклад статті, отриманої з бази даних.'
    ]);

    $db->insert('articles', [
        'section_id' => 2,
        'title' => 'Друга стаття',
        'body' => 'Дані статті відображаються за допомогою шаблону.'
    ]);
}

if ($db->getCount('banners') == 0) {
    $db->insert('banners', [
        'title' => 'Навчальний банер',
        'code' => 'banner001'
    ]);
}

if ($db->getCount('menu') == 0) {
    $db->insert('menu', [
        'title' => 'Головна',
        'link' => '/'
    ]);

    $db->insert('menu', [
        'title' => 'Новини',
        'link' => '#news'
    ]);
}

// Створення та запуск шаблонізатора
$site = new Shablon($db);

echo $site->render();