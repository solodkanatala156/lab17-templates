
<?php

require_once __DIR__ . '/database_class.php';
require_once __DIR__ . '/config_class.php';
require_once __DIR__ . '/checkvalid_class.php';

abstract class GlobalClass {
    protected $db;
    protected $table_name;
    protected $config;
    protected $valid;

    public function __construct($table_name, $db) {
        $this->table_name = $table_name;
        $this->db = $db;
        $this->config = new Config();
        $this->valid = new Checkvalid($this->config);
    }

    protected function add($new_values) {
        return $this->db->insert($this->table_name, $new_values);
    }

    protected function edit($id, $upd_fields) {
        return $this->db->updateID($this->table_name, $id, $upd_fields);
    }

    public function delete($id) {
        return $this->db->deleteID($this->table_name, $id);
    }

    public function deleteAll() {
        return $this->db->deleteAll($this->table_name);
    }

    protected function getField($field, $value) {
        return $this->db->getField($this->table_name, $field, $value);
    }

    protected function getFieldOnID($id, $field) {
        return $this->db->getFieldOnID($this->table_name, $id, $field);
    }

    public function get($id) {
        return $this->db->getElementOnID($this->table_name, $id);
    }

    public function getAll($order = 'id ASC') {
        return $this->db->getAll($this->table_name, $order);
    }

    protected function getAllOnField($field, $value) {
        return $this->db->getAllOnField($this->table_name, $field, $value);
    }

    public function getLastID() {
        return $this->db->getLastID($this->table_name);
    }

    public function getCount() {
        return $this->db->getCount($this->table_name);
    }

    protected function isExists($field, $value) {
        return $this->db->isExists($this->table_name, $field, $value);
    }
}

