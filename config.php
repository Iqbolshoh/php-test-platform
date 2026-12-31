<?php
define("DB_SERVER", "localhost");
define("DB_USERNAME", "root");
define("DB_PASSWORD", "");
define("DB_NAME", "test_platform");

define("SITE_PATH", (($_SERVER['REQUEST_SCHEME'] ?? '') ?: ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http')) . "://" . $_SERVER['HTTP_HOST']);
date_default_timezone_set('Etc/GMT-5');

const ROLES = [
    'user' => '/user/'
];

// Escapes a value for HTML output.
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

class Database
{
    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

        if ($this->conn->connect_error) {
            die("Database connection error: " . $this->conn->connect_error);
        }
    }

    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    public function executeQuery($sql, $params = [], $types = "")
    {
        $result = $this->conn->prepare($sql);

        if (!$result) {
            return "SQL error: " . $this->conn->error;
        }

        if ($params) {
            $result->bind_param($types, ...$params);
        }

        if (!$result->execute()) {
            return "Execution error: " . $result->error;
        }

        return $result;
    }

    function validate($value)
    {
        return htmlspecialchars(trim(stripslashes($value)), ENT_QUOTES, 'UTF-8');
    }

    public function select($table, $columns = "*", $condition = "", $params = [], $types = "")
    {
        $sql = "SELECT $columns FROM $table" . ($condition ? " WHERE $condition" : "");
        $result = $this->executeQuery($sql, $params, $types);

        if (is_string($result)) {
            return $result;
        }

        return $result->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function insert($table, $data)
    {
        $keys = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO $table ($keys) VALUES ($placeholders)";
        $types = str_repeat('s', count($data));

        $result = $this->executeQuery($sql, array_values($data), $types);
        if (is_string($result)) {
            return $result;
        }

        return $this->conn->insert_id;
    }

    public function update($table, $data, $condition = "", $params = [], $types = "")
    {
        $set = implode(", ", array_map(function ($k) {
            return "$k = ?";
        }, array_keys($data)));
        $sql = "UPDATE $table SET $set" . ($condition ? " WHERE $condition" : "");
        $types = str_repeat('s', count($data)) . $types;

        $result = $this->executeQuery($sql, array_merge(array_values($data), $params), $types);
        if (is_string($result)) {
            return $result;
        }

        return $this->conn->affected_rows;
    }

    public function delete($table, $condition = "", $params = [], $types = "")
    {
        $sql = "DELETE FROM $table" . ($condition ? " WHERE $condition" : "");

        $result = $this->executeQuery($sql, $params, $types);
        if (is_string($result)) {
            return $result;
        }

        return $this->conn->affected_rows;
    }

    public function hashPassword($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    // Accepts bcrypt/argon hashes and the legacy HMAC-SHA256 hashes of older installs.
    public function verifyPassword($password, $hash)
    {
        if (password_get_info($hash)['algo'] !== null) {
            return password_verify($password, $hash);
        }

        return hash_equals($hash, hash_hmac('sha256', $password, 'iqbolshoh'));
    }

    // Restores a login from the "remember me" cookies only when the session token
    // still belongs to that user in active_sessions.
    public function userFromCookies()
    {
        $username = $_COOKIE['username'] ?? '';
        $token = $_COOKIE['session_token'] ?? '';
        if ($username === '' || $token === '') {
            return null;
        }

        $rows = $this->select(
            'users u JOIN active_sessions s ON s.user_id = u.id',
            'u.id, u.username, u.role',
            'u.username = ? AND s.session_token = ?',
            [$username, $token],
            'ss'
        );

        return is_array($rows) ? ($rows[0] ?? null) : null;
    }

    public function checkUserSession($role)
    {
        if (($_SESSION['loggedin'] ?? false) !== true || ($_SESSION['role'] ?? '') !== $role) {
            header("Location: " . SITE_PATH . "/login/");
            exit;
        }

        if (!$this->select('active_sessions', '*', 'session_token = ?', [session_id()], 's')) {
            header("Location: " . SITE_PATH . "/logout/");
            exit;
        }
    }
}
