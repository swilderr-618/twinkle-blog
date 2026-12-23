<?php
class AdminDB
{
    private static $instance = null;
    private $conn;

    private function __construct()
    {
        require_once __DIR__ . '/../admin_config.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli(A_DB_HOST, A_DB_USER, A_DB_PASS, A_DB_NAME, A_DB_PORT);
        $this->conn->set_charset('utf8mb4');
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function bind($sql, $types, $data)
    {
        $stmt = $this->conn->prepare($sql);
        if (!empty($data)) {
            if ($types === '') {
                $types = str_repeat('s', count($data));
            }
            $stmt->bind_param($types, ...$data);
        }
        return $stmt;
    }

    public function fetchAll($sql, $types = '', $data = array())
    {
        $stmt = $this->bind($sql, $types, $data);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function fetchRow($sql, $types = '', $data = array())
    {
        $rows = $this->fetchAll($sql, $types, $data);
        return isset($rows[0]) ? $rows[0] : null;
    }

    public function fetchColumn($sql, $types = '', $data = array())
    {
        $row = $this->fetchRow($sql, $types, $data);
        return $row ? reset($row) : null;
    }

    public function execute($sql, $types = '', $data = array())
    {
        $stmt = $this->bind($sql, $types, $data);
        $stmt->execute();
        $n = $stmt->affected_rows;
        $stmt->close();
        return $n;
    }

    public function insert($sql, $types = '', $data = array())
    {
        $this->execute($sql, $types, $data);
        return $this->conn->insert_id;
    }
}