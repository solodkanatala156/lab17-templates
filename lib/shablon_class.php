<?php

require_once __DIR__ . '/section_class.php';
require_once __DIR__ . '/article_class.php';
require_once __DIR__ . '/banner_class.php';
require_once __DIR__ . '/menu_class.php';
require_once __DIR__ . '/user_class.php';
require_once __DIR__ . '/message_class.php';

class Shablon {

    protected $db;
    protected $config;
    protected $section;
    protected $article;
    protected $banner;
    protected $menu;
    protected $user;
    protected $message;

    public function __construct($db) {

        $this->db = $db;
        $this->config = new Config();

        $this->section = new Section($db);
        $this->article = new Article($db);
        $this->banner = new Banner($db);
        $this->menu = new Menu($db);
        $this->user = new User($db);
        $this->message = new Message();
    }

    public function getContent() {

        $data = [
            'title' => $this->config->sitename,
            'sections' => $this->section->getAll(),
            'articles' => $this->article->getAll(),
            'banners' => $this->banner->getAll(),
            'menu' => $this->menu->getAll()
        ];

        return $this->getTemplate(
            'home.php',
            $data
        );
    }

    protected function getTemplate($name, $data = []) {

        $file = $this->config->dir_temp . $name;

        if (!file_exists($file)) {
            return 'Шаблон не знайдено';
        }

        extract($data, EXTR_SKIP);

        ob_start();

        include $file;

        return ob_get_clean();
    }

    public function render() {

        $content = $this->getContent();

        return $this->getTemplate(
            'main.php',
            [
                'title' => $this->config->sitename,
                'content' => $content
            ]
        );
    }
}
