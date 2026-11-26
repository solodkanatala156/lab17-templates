<?php

class Config {

    public $sitename = 'Лабораторна №17';

    public $address = 'http://localhost:8000';

    public $secret = 'lab17_secret_key';

    public $db_file = __DIR__ . '/../data/site.sqlite';

    public $admin_login = 'admin';

    public $admin_password = 'admin123';

    public $admin_name = 'Administrator';

    public $admin_email = 'admin@example.com';

    public $dir_text = __DIR__ . '/text/';

    public $dir_temp = __DIR__ . '/../templates/';

    public $count_blog = 3;

    public $min_login = 3;

    public $max_login = 30;
}
