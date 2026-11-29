<?php

require_once(__DIR__ . "/dao/DAO.php");
require_once(__DIR__ . "/fwk/ValiDADO.php");

$dao = new DAO();

$dados = $dao->getDados();

// print_rPre($dados);

$validado = new ValiDADO();

// print_rPre(Validacao::normCase($dados["poder_executivo"], "nome", "title"));

// $validado->definirRegras("", "alta", ["poder_executivo"]);

// $validacao = $validado->validar("poder_judiciario", "executivo_responsavel_id");

// $validado->definirRegras("intervalo", "baixa", ["min" => 0, "max" => 100]);
// print_rPre($validacao);
// $validado->validar("poder_judiciario", "salario");

// $validado->definirRegras("trim", "media");

// $validacao = $validado->validar("poder_executivo", "nome");

// print_rPre($validacao);




$validado->definirRegras("normCase", "media", ["lower"]);
$resultado = $validado->simular("poder_executivo", "nome");

print_rPre($resultado);

function print_rPre(?array $info){
    print "<pre>";
    print_r($info);
    print "</pre>";
}