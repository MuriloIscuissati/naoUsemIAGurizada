<?php

require_once(__DIR__ . "/fwk/ValiDADO.php");

$v = new ValiDADO();
$v->limparDashboard();

$v->definirRegras("not null", "alta");
$v->validar("servidores", "nome", true);

$v->limparRegras();


$v->definirRegras("intervalo", "media", [16, 100]);
$v->validar("servidores", "idade", true);

$v->limparRegras();


$v->definirRegras("fk", "alta", ["secretarias"]);
$v->validar("servidores", "secretaria_id", true);

$v->limparRegras();


$v->definirRegras("unique", "alta");
$v->validar("servidores", "cpf", true);

$v->limparRegras();


$v->definirRegras("maxlen", "baixa", [11]);
$v->validar("servidores", "cpf", true);

$v->limparRegras();

$v->definirRegras("trim", "baixa");
$v->validar("servidores", "nome", true);