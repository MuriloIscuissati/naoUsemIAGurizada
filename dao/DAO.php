<?php

require(__DIR__ . "/../util/Connection.php");
class DAO{
    public function getDados(){
        //estabelecer conexao com banco
        $conn = Connection::getConnection();
        //obter nomes das tabelas

        $sql = "SHOW TABLES";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $tabelas = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        //realizar busca pelos dados
        $dados = array();

        foreach($tabelas as $tabela){
            $sql = "SELECT * FROM $tabela";
            $stmt = $conn->prepare($sql);
            $stmt->execute();

            $dados[$tabela] = $stmt->fetchAll();
        }

        return $dados;
    }

    public function corrigir(string $tabela, string $coluna, $id, $valorNovo): mixed{
        //1 estabelecer conexao com o bd

        $conn = Connection::getConnection();

        //2 verificar se nao ha sql injection ou alguma outra maliciosidade

        if(!preg_match("/^[A-Za-z_][A-Za-z0-9_]*$/", $tabela) or !preg_match("/^[A-Za-z_][A-Za-z0-9_]*$/", $coluna))
            throw new InvalidArgumentException("Nome da tabela ou da coluna inválidos");
    
        //3 executar o ziguiriguidum
        $sql = "UPDATE $tabela
                SET $coluna = :valorNovo
                WHERE id = :id";

        $stmt = $conn->prepare($sql);

        $stmt->bindValue(":valorNovo", $valorNovo);
        $stmt->bindValue(":id", $id);
        return $stmt->execute();

        //stmt->execute retona um booleano (true ou false)
    }
}
