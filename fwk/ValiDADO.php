<?php

require_once(__DIR__ . "/Regras.php");
require_once(__DIR__ . "/../dao/DAO.php");
require_once(__DIR__ . "/Validacao.php");
class ValiDADO
{
    private Regras $regras;
    private DAO $dao;
    private array $dados;
    private array $regrasSimulacao = [];
    //Métodos

    public function __construct()
    {
        $this->regras = new Regras();
        $this->dao = new DAO();
        $this->dados = $this->dao->getDados();
    }

    // public function definirRegras(string $tipo, string $gravidade, array $condicao = array())
    // {
    //     $this->regras->setTipo($tipo)->setGravidade($gravidade)->setCondicao($condicao);
    // }

    public function definirRegras(string $tipo, string $gravidade, array $condicao = array())
    {
        $regra = new Regras();

        $regra->setTipo($tipo)
            ->setGravidade($gravidade)
            ->setCondicao($condicao);

        $this->regrasSimulacao[] = $regra;

        $this->regras = $regra;
    }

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
        } elseif ($tipo == "trim") {
            return Validacao::trim($dados, $atributo);
        }
    }

    // Começa simular();
    public function simular(string $tabela, string $atributo): array
    {
        $dados = $this->dados[$tabela] ?? [];

        $valores = [];
        $valoresAtuais = [];

        foreach ($dados as $dado) {
            $valoresAtuais[$dado["id"]] = $dado[$atributo];
        }

        // 1- Percorre todas as regras cadastradas
        foreach ($this->regrasSimulacao as $regra) {

            $tipo = $regra->getTipo();
            $condicao = $regra->getCondicao();

            // 2- Monta uma matriz com os valores atuais
            $dadosAtuais = [];

            foreach ($dados as $dado) {
                $dado[$atributo] = $valoresAtuais[$dado["id"]];
                $dadosAtuais[] = $dado;
            }

            // 3- Aplica a regra correspondente
            if ($tipo == "trim") {

                $resultado = Validacao::trim(
                    $dadosAtuais,
                    $atributo
                );
            } elseif ($tipo == "normCase") {

                $resultado = Validacao::normCase(
                    $dadosAtuais,
                    $atributo,
                    $condicao[0]
                );
            } elseif ($tipo == "minlen") {

                $resultado = [];

                foreach ($dadosAtuais as $dado) {
                    $valor = $dado[$atributo];

                    $resultado[] = str_pad(
                        $valor,
                        $condicao[0],
                        "X"
                    );
                }
            } elseif ($tipo == "maxlen") {

                $resultado = [];

                foreach ($dadosAtuais as $dado) {
                    $valor = $dado[$atributo];

                    $resultado[] = substr(
                        $valor,
                        0,
                        $condicao[0],
                    );
                }
            } else {
                throw new InvalidArgumentException(
                    "A regra {$tipo} ainda nao possui tratamento de correcao na simulacao."
                );
            }

            // 4- Atualiza os valores atuais para a próxima regra
            foreach ($dadosAtuais as $indice => $dado) {
                $valoresAtuais[$dado["id"]] = $resultado[$indice];
            }
        }

        // 5- Monta a matriz final
        foreach ($dados as $dado) {
            $valores[] = [
                "tabela" => $tabela,
                "coluna" => $atributo,
                "id" => $dado["id"],
                "valor_novo" => $valoresAtuais[$dado["id"]]
            ];
        }

        return $valores;
    }
    // Termina simular();
    public function correcao(string $tabela, string $coluna, $id, $valorNovo)
    {
        $this->dao->corrigir($tabela, $coluna, $id, $valorNovo);
    }

    public function corrigirAll(string $tabela, string $coluna, array $dadosNovos)
    {
        //1 criar conexao e abrir a transacao

        $conn = Connection::getConnection();
        $conn->beginTransaction();

        try {

            //2.1 fazer as correcoes
            foreach ($dadosNovos as $dadoNovo) {
                $this->correcao($tabela, $coluna, $dadoNovo["id"], $dadoNovo["valorNovo"]);
            }

            //3 confirmar as correcoes
            $conn->commit();

            return true;
        } catch (Exception $e) {

            //2.2 desfazer as correcoes
            $conn->rollBack();
            return false;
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
