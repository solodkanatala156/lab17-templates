<?php

require_once __DIR__ . '/lib/database_class.php';

$db = new Database(__DIR__ . '/data/site.sqlite');

echo "Базу даних успішно створено!<br>";

echo "Кількість розділів: " . $db->getCount('sections');
