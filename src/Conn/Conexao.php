<?php

namespace App\Conn;

require '../vendor/autoload';

use PDO;
use PDOException;

class Conexao
{
     private string $host = 'localhost';
     private string $db = 'rev';
     private string $usuario = 'root';
     private string $senha = '';

     public function conectar()
     {
          try {
               return new PDO('mysql:host=' . $this->host . ';dbname=' . $this->db, $this->usuario, $this->senha);
          } catch (PDOException $e) {
               print_r("Error: " . $e->getMessage());

               return null;
          }
     }
}