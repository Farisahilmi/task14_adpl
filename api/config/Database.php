<?php
class Database {
    private static $host = 'db';
    private static $db_name = 'hospital_care';
    private static $username = 'postgres';
    private static $password = 'postgres';
    private static $conn;

    public static function getConnection() {
        if (self::$conn == null) {
            try {
                self::$conn = new PDO("pgsql:host=" . self::$host . ";dbname=" . self::$db_name, self::$username, self::$password);
                self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch(PDOException $e) {
                echo "Connection error: " . $e->getMessage();
            }
        }
        return self::$conn;
    }

    public static function query($sql, $params = []) {
        $stmt = self::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function fetchAll($sql, $params = []) {
        return self::query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function fetch($sql, $params = []) {
        return self::query($sql, $params)->fetch(PDO::FETCH_ASSOC);
    }

    public static function insert($table, $data) {
        $keys = array_keys($data);
        $fields = implode(", ", $keys);
        $placeholders = implode(", ", array_fill(0, count($keys), "?"));
        
        $sql = "INSERT INTO {$table} ({$fields}) VALUES ({$placeholders})";
        self::query($sql, array_values($data));
        
        $data['id'] = self::getConnection()->lastInsertId();
        return $data;
    }

    public static function update($table, $data, $whereClause, $whereParams) {
        $setFields = [];
        foreach (array_keys($data) as $key) {
            $setFields[] = "{$key} = ?";
        }
        $setString = implode(", ", $setFields);
        
        $sql = "UPDATE {$table} SET {$setString} WHERE {$whereClause}";
        $params = array_merge(array_values($data), $whereParams);
        
        self::query($sql, $params);
        return true;
    }

    public static function delete($table, $whereClause, $whereParams) {
        $sql = "DELETE FROM {$table} WHERE {$whereClause}";
        self::query($sql, $whereParams);
        return true;
    }
}
?>
