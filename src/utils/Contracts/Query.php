<?php 
namespace Rahmadho\Projects\Utils\Contracts;

trait Query
{    
    public function connect() {
        try {
            $this->connection = new \PDO("mysql:host=$this->host;dbname=$this->db_name", $this->username, $this->password);
            $this->connection->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            return true;
        } catch (\PDOException $e) {
            echo "Koneksi gagal: " . $e->getMessage();
            return false;
        }
    }

    public function disconnect() {
        if ($this->connection) {
            $this->connection = null;
        }
    }

    public function query($sql, $params = []) {
        if (!$this->connection) {
            return false;
        }

        try {
            $statement = $this->connection->prepare($sql);
            $statement->execute($params);
            return $statement;
        } catch (\PDOException $e) {
            echo "Permintaan gagal: " . $e->getMessage();
            return false;
        }
    }

    public function get($sql, $params = []) {
        if (!$this->connection || !$sql) {
            return false;
        }
        $statement = $this->connection->prepare($sql);
        $statement->execute($params);
        $results = $statement->fetchAll(\PDO::FETCH_OBJ);
        $statement->closeCursor();
        return $results;
    }

    public function first($sql, $params = []) {
        if (!$this->connection || !$sql) {
            return false;
        }
        $statement = $this->connection->prepare($sql);
        $statement->execute($params);
        $results = $statement->fetch(\PDO::FETCH_OBJ);
        $statement->closeCursor();
        return $results;
    }

    public function lastInsertId() {
        if (!$this->connection) {
            return false;
        }

        return $this->connection->lastInsertId();
    }
}

