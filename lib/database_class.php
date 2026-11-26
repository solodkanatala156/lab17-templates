<?php

class Database {
    private PDO $connection;

    public function __construct($file) {
        $directory = dirname($file);

        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        $this->connection = new PDO('sqlite:' . $file);

        $this->connection->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        $this->createTables();
    }

    private function createTables() {
        $sql = [
            "CREATE TABLE IF NOT EXISTS sections (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL
            )",

            "CREATE TABLE IF NOT EXISTS articles (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                section_id INTEGER,
                title TEXT NOT NULL,
                body TEXT
            )",

            "CREATE TABLE IF NOT EXISTS banners (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT,
                code TEXT
            )",

            "CREATE TABLE IF NOT EXISTS menu (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT,
                link TEXT
            )",

            "CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                login TEXT UNIQUE,
                password TEXT,
                regdate INTEGER
            )",

            "CREATE TABLE IF NOT EXISTS messages (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT,
                message TEXT
            )"
        ];

        foreach ($sql as $query) {
            $this->connection->exec($query);
        }
    }

    public function insert($table, $data) {
        $fields = array_keys($data);
        $columns = implode(', ', $fields);
        $placeholders = ':' . implode(', :', $fields);

        $sql = "INSERT INTO $table ($columns)
                VALUES ($placeholders)";

        $stmt = $this->connection->prepare($sql);
        $stmt->execute($data);

        return $this->connection->lastInsertId();
    }

    public function updateID($table, $id, $data) {
        $sets = [];

        foreach ($data as $field => $value) {
            $sets[] = "$field = :$field";
        }

        $sql = "UPDATE $table SET " .
               implode(', ', $sets) .
               " WHERE id = :id";

        $data['id'] = $id;

        $stmt = $this->connection->prepare($sql);
        return $stmt->execute($data);
    }

    public function deleteID($table, $id) {
        $stmt = $this->connection->prepare(
            "DELETE FROM $table WHERE id = :id"
        );

        return $stmt->execute(['id' => $id]);
    }

    public function deleteAll($table) {
        return $this->connection->exec("DELETE FROM $table");
    }

    public function getField($table, $field, $value) {
        $stmt = $this->connection->prepare(
            "SELECT * FROM $table WHERE $field = :value LIMIT 1"
        );

        $stmt->execute(['value' => $value]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getFieldOnID($table, $id, $field) {
        $stmt = $this->connection->prepare(
            "SELECT $field FROM $table WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);

        return $stmt->fetchColumn();
    }

    public function getAll($table, $order = 'id ASC') {
        return $this->connection
            ->query("SELECT * FROM $table ORDER BY $order")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllOnField($table, $field, $value) {
        $stmt = $this->connection->prepare(
            "SELECT * FROM $table WHERE $field = :value"
        );

        $stmt->execute(['value' => $value]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getElementOnID($table, $id) {
        return $this->getField($table, 'id', $id);
    }

    public function getLastID($table) {
        return (int)$this->connection
            ->query("SELECT MAX(id) FROM $table")
            ->fetchColumn();
    }

    public function getCount($table) {
        return (int)$this->connection
            ->query("SELECT COUNT(*) FROM $table")
            ->fetchColumn();
    }

    public function isExists($table, $field, $value) {
        return $this->getField($table, $field, $value) !== false;
    }

    public function getAllFields($table, $field, $value) {
        return $this->getAllOnField($table, $field, $value);
    }
}
