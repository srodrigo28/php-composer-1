<?php

namespace App;

require "../vendor/autoload.php";

class Crud
{

    private PDO $conecta;

    public function __construct()
    {
        $this->conecta = (new Conexao()) ->conectar();
    }

    public function criar(){
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";
        $stmt = $this->conecta->prepare($sql);
        $stmt->execute( ['Usuario teste', 'teste@teste.com', '12345678'] );

        print_r($stmt->rowCount());
        print_r("Usuário cadastrado com sucesso!");
    }
    public function listar(){
        $sql = "SELECT * FROM usuarios";
        $stmt = $this->conecta->prepare($sql);
        $stmt->execute();

        print_r($stmt->fetchAll());
    }
    public function atualizar(){}
    public function deletar(){}
}