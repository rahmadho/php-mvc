<?php 
namespace Rahmadho\Projects\Utils;

final class Database
{
    use \Rahmadho\Projects\Utils\Contracts\Query;
    
    private string $host;
    private string $db_name;
    private string $username;
    private string $password;
    private $connection;

    public function __construct(
        string $host = 'localhost', 
        string $db_name = 'projects', 
        string $username = 'root', 
        string $password = ''
    ) {
        $this->host = $host;
        $this->db_name = $db_name;
        $this->username = $username;
        $this->password = $password;
    }
}
