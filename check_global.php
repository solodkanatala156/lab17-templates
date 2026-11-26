<?php

$file = __DIR__ . '/lib/global_class.php';

echo "Шлях до файлу: " . realpath($file) . "<br>";

echo "Файл існує: ";
var_dump(file_exists($file));

require $file;

echo "<br>Файл підключено успішно!";

echo "<br>Клас GlobalClass існує: ";
var_dump(class_exists('GlobalClass', false));

echo "<br>Підключені файли:";
print_r(get_included_files());
