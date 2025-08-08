<?php 
namespace Rahmadho\Projects\Utils;
use \PDO;
use \PDOStatement;

class DB
{
    /** @var PDO|null */
    protected static $pdo = null;

    /** @var PDOStatement|null */
    protected static $statement = null;

    protected static $instance = null;

    protected static $table = null;

    /** @var string|null */
    protected $select = '*';

    /** @var array */
    protected $whereClauses = [];

    /** @var array */
    protected $orderByClauses = [];

    /** @var int|null */
    protected $limit = null;

    /** @var array */
    protected $parameters = [];

    /**
     * Metode untuk membuat koneksi PDO secara statis.
     */
    protected static function connect()
    {
        if (self::$pdo === null) {
            try {
                $host = env('DB_HOST');
                $db_name = env('DB_NAME');
                $username = env('DB_USERNAME');
                $password = env('DB_PASSWORD');
                $port = env('DB_PORT');
                $options = [
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ];
                self::$pdo = new PDO("mysql:host=$host;port=$port;dbname=$db_name", $username, $password, $options);
            } catch (\Exception $e) {
                die("Koneksi database gagal: " . $e->getMessage());
            }
        }
    }

    /**
     * Membuat instance dari kelas ini untuk method chaining.
     * * @return DB
     */
    protected static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new static();
        }
        return self::$instance;
    }
    
    /**
     * Memulai query builder untuk tabel tertentu.
     * @param string $table
     * @return DB
     */
    public static function table(string $table)
    {
        self::connect();
        self::$table = $table;
        return self::getInstance();
    }

    /**
     * Menjalankan query SQL dengan parameter binding.
     * * @param string $sql
     * @param array $params
     * @return PDOStatement
     */
    public static function query(string $sql, array $params = [])
    {
        self::connect();

        $statement = self::$pdo->prepare($sql);
        $statement->execute($params);
        return $statement;
    }

    /**
     * Menambahkan klausa SELECT.
     * @param string ...$columns
     * @return DB
     */
    public function select(...$columns)
    {
        $this->select = implode(', ', $columns);
        return $this;
    }

    /**
     * Menambahkan klausa WHERE.
     * @param string $column
     * @param mixed $operator
     * @param mixed $value
     * @return DB
     */
    public function where(string $column, $operator, $value = null)
    {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }

        $this->whereClauses[] = "`$column` $operator ?";
        $this->parameters[] = $value;

        return $this;
    }

    /**
     * Menambahkan klausa ORDER BY.
     * @param string $column
     * @param string $direction
     * @return DB
     */
    public function orderBy(string $column, string $direction = 'ASC')
    {
        $this->orderByClauses[] = "`$column` " . strtoupper($direction);
        return $this;
    }

    /**
     * Menambahkan klausa LIMIT.
     * @param int $limit
     * @return DB
     */
    public function limit(int $limit)
    {
        $this->limit = $limit;
        return $this;
    }

    // --- EXECUTION METHODS (SELECT) ---

    /**
     * Menggabungkan semua klausa menjadi satu query SQL.
     * @return string
     */
    protected function buildQuery()
    {
        $table = self::$table;
        $sql = "SELECT {$this->select} FROM `$table`";

        if (!empty($this->whereClauses)) {
            $sql .= " WHERE " . implode(' AND ', $this->whereClauses);
        }

        if (!empty($this->orderByClauses)) {
            $sql .= " ORDER BY " . implode(', ', $this->orderByClauses);
        }

        if ($this->limit !== null) {
            $sql .= " LIMIT {$this->limit}";
        }

        return $sql;
    }

    /**
     * Mengambil satu baris hasil query.
     * * @return object|null
     */
    public function first()
    {
        $this->limit(1);
        $result = $this->get();
        return $result[0] ?? null;
    }

    /**
     * Mengambil satu baris hasil query.
     * * @return object|null
     */
    public function firstOrFail()
    {
        $this->limit(1);
        $result = $this->get();
        if (empty($result)) {
            view("errors/404", ['message' => 'Data tidak ditemukan']);
            exit();
        }
        return $result[0];
    }

    /**
     * Mengambil semua baris hasil query.
     * * @return array
     */
    public function get()
    {
        $sql = $this->buildQuery();
        $statement = self::$pdo->prepare($sql);
        $statement->execute($this->parameters);
        return $statement->fetchAll(PDO::FETCH_OBJ);
    }

    
    // --- INSERT, UPDATE, DELETE METHODS ---

    /**
     * Melakukan operasi INSERT.
     * @param array $data
     * @return int|bool
     */
    public function insert(array $data)
    {
        $table = self::$table;
        $columns = implode('`, `', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        
        $sql = "INSERT INTO `$table` (`{$columns}`) VALUES ({$placeholders})";
        
        $statement = self::$pdo->prepare($sql);
        $insert = $statement->execute(array_values($data));
        return $insert ? self::$pdo->lastInsertId() : false;
    }

    /**
     * Melakukan operasi UPDATE.
     * @param array $data
     * @return int
     */
    public function update(array $data)
    {
        if (empty($this->whereClauses)) {
            throw new \Exception("Metode update() harus memiliki klausa where.");
        }
        
        $setClauses = [];
        $updateParams = [];
        foreach ($data as $column => $value) {
            $setClauses[] = "`$column` = ?";
            $updateParams[] = $value;
        }

        $table = self::$table;
        
        $sql = "UPDATE `$table` SET " . implode(', ', $setClauses) . " WHERE " . implode(' AND ', $this->whereClauses);
        
        $statement = self::$pdo->prepare($sql);
        $statement->execute(array_merge($updateParams, $this->parameters));
        return $statement->rowCount();
    }

    /**
     * Melakukan operasi DELETE.
     * @return int
     */
    public function delete()
    {
        if (empty($this->whereClauses)) {
            throw new \Exception("Metode delete() harus memiliki klausa where.");
        }
        
        $sql = "DELETE FROM `{$this->table}` WHERE " . implode(' AND ', $this->whereClauses);
        
        $statement = self::$pdo->prepare($sql);
        $statement->execute($this->parameters);
        return $statement->rowCount();
    }

}