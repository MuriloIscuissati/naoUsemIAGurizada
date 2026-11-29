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
}
