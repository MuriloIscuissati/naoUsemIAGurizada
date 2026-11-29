<?php

require_once(__DIR__ . "/Regras.php");
require_once(__DIR__ . "/../dao/DAO.php");
require_once(__DIR__ . "/Validacao.php");
class ValiDADO
{
    private Regras $regras;
    private DAO $dao;
    private array $dados;

    //Métodos

    public function __construct()
    {
        $this->regras = new Regras();
        $this->dao = new DAO();
        $this->dados = $this->dao->getDados();
    }

    public function definirRegras(string $tipo, string $gravidade, array $condicao = array())
    {
        $this->regras->setTipo($tipo)->setGravidade($gravidade)->setCondicao($condicao);
    }

    public function notNUll() {}
    public function intervalo() {}

    public function validar(string $tabela, string $atributo)
    {
        $tipo = $this->regras->getTipo();
        $gravidade = $this->regras->getGravidade();
        $condicao = $this->regras->getCondicao();

        foreach ($this->dados as $key => $dado) {
            if ($key == $tabela)
                $dados = $dado;
        }

        // print_r($dados);

        if ($tipo == "not null") {
            return Validacao::notNull($dados, $atributo, $gravidade);
        } elseif ($tipo == "intervalo") {
            //executar validacao de intervalo
            $min = $condicao[0];
            $max = $condicao[1];

            return Validacao::intervalo($dados, $atributo, $gravidade, $min, $max);
        } elseif ($tipo == "fk") {
            $chaveFk = $condicao[0];
            foreach ($this->dados as $key => $dado) {
                if ($key == $chaveFk)
                    $tabelaFk = $dado;
            }
            return Validacao::foreignKey($dados, $tabelaFk, $atributo, $gravidade);
        } elseif ($tipo == "normCase") {
            $tipoCase = $condicao[0];

            return Validacao::normCase($dados, $atributo, $tipoCase);
        } elseif ($tipo == "unique") {

            return Validacao::unique($dados, $atributo, $gravidade);
        } elseif ($tipo == "minlen") {
            $min = $condicao[0];

            return Validacao::minlen($dados, $atributo, $gravidade, $min);
        } elseif ($tipo == "maxlen") {
            $max = $condicao[0];

            return Validacao::maxlen($dados, $atributo, $gravidade, $max);
        } elseif ($tipo == "validType") {
            $tipo = $condicao[0];

            return Validacao::validType($dados, $atributo, $tipo, $gravidade);
        } elseif($tipo == "trim"){
            return Validacao::trim($dados, $atributo);
        }
    }


    //Getters e Setters
    public function getRegras(): Regras
    {
        return $this->regras;
    }

    public function setRegras(Regras $regras): self
    {
        $this->regras = $regras;

        return $this;
    }
}
