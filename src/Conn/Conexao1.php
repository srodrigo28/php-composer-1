<?php

namespace App\Conn;

require '../vendor/autoload';

class Conexao
{
     private string $host = 'localhost';
     private string $user = 'root';
     private string $pass = '';
     private string $db = 'rev';

     public function conectar()
     {
          try {
               $conn = new \PDO("mysql:host=$this->host;dbname=$this->db", $this->user, $this->pass);
               $conn->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
               return $conn;
          } catch (\PDOException $e) {
               echo "Connection failed: " . $e->getMessage();
               return null;
          }
     }
}