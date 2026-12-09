<?php
require_once __DIR__ . '/../config/database.php';

class Model {
    protected PDO $db;
    public function __construct() {
        $this->db = getPDO();
    }
    protected function query(string $sql, array $params = []): PDOStatement {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}
