<?php

require_once(__DIR__ . "/Regras.php");
require_once(__DIR__ . "/../dao/DAO.php");
require_once(__DIR__ . "/Validacao.php");
class ValiDADO
{
    private ?Regras $regras;
    private ?DAO $dao;
    private ?array $dados;
    private ?array $regrasSimulacao = [];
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

    public function limparRegras(){
        $this->regrasSimulacao = array();
    }

    public function validar(string $tabela, string $atributo, bool $dashboard = false)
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
            $falhas = Validacao::notNull($dados, $atributo, $gravidade);
            $idsComErro = [];
            $erro = [];

            // O validador retorna cada falha como ID, mensagem e gravidade.
            foreach ($falhas as $falha) {
                foreach ($falha as $id => $mensagem) {
                    if ($id !== "gravidade") {
                        $idsComErro[$id] = true;
                    }
                }
            }

            // Mantém no resultado somente os registros que violaram a regra.
            foreach ($dados as $registro) {
                if (!isset($idsComErro[$registro["id"]])) {
                    continue;
                }

                $erro[] = [
                    "tabela" => $tabela,
                    "campo" => $atributo,
                    "id" => $registro["id"],
                    "regra" => $tipo,
                    "valor_original" => $registro[$atributo],
                    "valor_corrigido" => null,
                    "gravidade" => $gravidade
                ];
            }

            if ($dashboard) {

                $this->gerarDashboard($erro, $this->simular($tabela, $atributo));
            }

            // retorna o resultado da
            return $erro;
        } elseif ($tipo == "intervalo") {
            $min = $condicao[0];
            $max = $condicao[1];

            $falhas = Validacao::intervalo($dados, $atributo, $gravidade, $min, $max);
            $idsComErro = [];
            $erro = [];

            // As falhas de intervalo também vêm como uma lista de IDs.
            foreach ($falhas as $falha) {
                foreach ($falha as $id => $mensagem) {
                    if ($id !== "gravidade") {
                        $idsComErro[$id] = true;
                    }
                }
            }

            foreach ($dados as $registro) {
                if (!isset($idsComErro[$registro["id"]])) {
                    continue;
                }

                $erro[] = [
                    "tabela" => $tabela,
                    "campo" => $atributo,
                    "id" => $registro["id"],
                    "regra" => $tipo,
                    "valor_original" => $registro[$atributo],
                    "valor_corrigido" => null,
                    "gravidade" => $gravidade
                ];
            }

            if ($dashboard) {
                $this->gerarDashboard($erro, $this->simular($tabela, $atributo));
            }

            return $erro;
        } elseif ($tipo == "fk") {
            $chaveFk = $condicao[0];
            $tabelaFk = null;

            foreach ($this->dados as $key => $dado) {
                if ($key == $chaveFk) {
                    $tabelaFk = $dado;
                    break;
                }
            }

            $idsComErro = [];

            if ($tabelaFk === null) {
                foreach ($dados as $registro) {
                    $idsComErro[$registro["id"]] = true;
                }
            } else {
                $falhas = Validacao::foreignKey($dados, $tabelaFk, $atributo, $gravidade);

                // Cada falha contém o ID do registro e uma mensagem.
                foreach ($falhas as $falha) {
                    foreach ($falha as $id => $mensagem) {
                        if ($id !== "gravidade") {
                            $idsComErro[$id] = true;
                        }
                    }
                }
            }

            $erro = [];

            foreach ($dados as $registro) {
                if (!isset($idsComErro[$registro["id"]])) {
                    continue;
                }

                $erro[] = [
                    "tabela" => $tabela,
                    "campo" => $atributo,
                    "id" => $registro["id"],
                    "regra" => $tipo,
                    "valor_original" => $registro[$atributo],
                    "valor_corrigido" => null,
                    "gravidade" => $gravidade
                ];
            }

            if ($dashboard) {
                $this->gerarDashboard($erro, $this->simular($tabela, $atributo));
            }

            return $erro;
        } elseif ($tipo == "unique") {
            $falhas = Validacao::unique($dados, $atributo, $gravidade);
            $erro = [];

            // unique retorna somente os registros duplicados, indexados pelo ID.
            foreach ($dados as $registro) {
                $id = $registro["id"];

                if (!array_key_exists($id, $falhas)) {
                    continue;
                }

                $erro[] = [
                    "tabela" => $tabela,
                    "campo" => $atributo,
                    "id" => $id,
                    "regra" => $tipo,
                    "valor_original" => $registro[$atributo],
                    "valor_corrigido" => null,
                    "gravidade" => $gravidade
                ];
            }

            if ($dashboard) {
                $this->gerarDashboard($erro, $this->simular($tabela, $atributo));
            }

            return $erro;
        } elseif ($tipo == "minlen") {
            $min = $condicao[0];

            $falhas = Validacao::minlen($dados, $atributo, $gravidade, $min);
            $erro = [];

            // minlen retorna somente IDs de valores abaixo do mínimo.
            foreach ($dados as $registro) {
                $id = $registro["id"];

                if (!array_key_exists($id, $falhas)) {
                    continue;
                }

                $erro[] = [
                    "tabela" => $tabela,
                    "campo" => $atributo,
                    "id" => $id,
                    "regra" => $tipo,
                    "valor_original" => $registro[$atributo],
                    "valor_corrigido" => null,
                    "gravidade" => $gravidade
                ];
            }

            if ($dashboard) {
                $this->gerarDashboard($erro, $this->simular($tabela, $atributo));
            }

            return $erro;
        } elseif ($tipo == "maxlen") {
            $max = $condicao[0];

            $falhas = Validacao::maxlen($dados, $atributo, $gravidade, $max);
            $erro = [];

            // maxlen retorna somente IDs de valores acima do máximo.
            foreach ($dados as $registro) {
                $id = $registro["id"];

                if (!array_key_exists($id, $falhas)) {
                    continue;
                }

                $erro[] = [
                    "tabela" => $tabela,
                    "campo" => $atributo,
                    "id" => $id,
                    "regra" => $tipo,
                    "valor_original" => $registro[$atributo],
                    "valor_corrigido" => null,
                    "gravidade" => $gravidade
                ];
            }

            if ($dashboard) {
                $this->gerarDashboard($erro, $this->simular($tabela, $atributo));
            }

            return $erro;
        } elseif ($tipo == "validType") {
            $tipoEsperado = $condicao[0];

            $falhas = Validacao::validType($dados, $atributo, $tipoEsperado, $gravidade);
            $erro = [];

            // validType retorna somente IDs cujo tipo não corresponde ao esperado.
            foreach ($dados as $registro) {
                $id = $registro["id"];

                if (!array_key_exists($id, $falhas)) {
                    continue;
                }

                $erro[] = [
                    "tabela" => $tabela,
                    "campo" => $atributo,
                    "id" => $id,
                    "regra" => $tipo,
                    "valor_original" => $registro[$atributo],
                    "valor_corrigido" => null,
                    "gravidade" => $gravidade
                ];
            }

            if ($dashboard) {
                $this->gerarDashboard($erro, $this->simular($tabela, $atributo));
            }

            return $erro;
        } elseif ($tipo == "trim") {
            // obtém os valores corrigidos da classe Validação
            $valoresCorrigidos = Validacao::trim($dados, $atributo);

            // Monta o resultado apenas para os valores que precisam de trim.
            $erro = [];

            foreach ($dados as $i => $registro) {
                $original = $registro[$atributo];
                $corrigido = $valoresCorrigidos[$i];

                if ($original === $corrigido) {
                    continue;
                }

                $erro[] = [
                    "tabela" => $tabela,
                    "campo" => $atributo,
                    "id" => $registro["id"],
                    "regra" => $tipo,
                    "valor_original" => $original,
                    "valor_corrigido" => $corrigido,
                    "gravidade" => $gravidade
                ];
            }

            if ($dashboard && !empty($erro)) {
                $this->gerarDashboard($erro, $this->simular($tabela, $atributo));
            }

            return $erro;
        }
    }

    // Começa simular();
    public function simular(string $tabela, string $atributo): array
    {
        $dados = $this->dados[$tabela] ?? [];

        $valores = [];
        $valoresAtuais = [];
        $simulacaoSuportada = true;

        foreach ($dados as $dado) {
            $valoresAtuais[$dado["id"]] = $dado[$atributo];
        }

        // 1- Percorre todas as regras cadastradas
        foreach ($this->regrasSimulacao as $regra) {

            $tipo = $regra->getTipo();
            $condicao = $regra->getCondicao();
            $resultado = [];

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


                foreach ($dadosAtuais as $dado) {
                    $valor = $dado[$atributo];

                    $resultado[] = str_pad(
                        $valor,
                        $condicao[0],
                        "X"
                    );
                }
            } elseif ($tipo == "maxlen") {


                foreach ($dadosAtuais as $dado) {
                    $valor = $dado[$atributo];

                    $resultado[] = mb_substr(
                        $valor,
                        0,
                        $condicao[0],
                    );
                }
            } else {
                $simulacaoSuportada = false;
                foreach ($dadosAtuais as $dado) {
                    $resultado[] = $dado[$atributo];
                }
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
                "valor_novo" => $valoresAtuais[$dado["id"]],
                "simulacao_suportada" => $simulacaoSuportada
            ];
        }

        return $valores;
    }
    // Termina simular();
    public function correcao(string $tabela, string $coluna, $id, $valorNovo)
    {
        $this->dao->corrigir($tabela, $coluna, $id, $valorNovo);
    }

    public function corrigirAll(array $dadosNovos)
    {
        //1 criar conexao e abrir a transacao

        $conn = Connection::getConnection();
        $conn->beginTransaction();

        try {

            //2.1 fazer as correcoes
            foreach ($dadosNovos as $dadoNovo) {
                $this->correcao($dadoNovo["tabela"], $dadoNovo["coluna"], $dadoNovo["id"], $dadoNovo["valor_novo"]);
            }

            //3 confirmar as correcoes
            $conn->commit();

            return true;
        } catch (Throwable $e) {

            //2.2 desfazer as correcoes
            $conn->rollBack();
            return false;
        }
    }

    public function limparDashboard(): void
    {
        $caminho = __DIR__ . "/dashboard.html";
        $conteudo = "<head><style>body { font-family: Arial, sans-serif; padding: 20px; }</style></head><h1>Dashboard - ValiDADO</h1><p>Ative o dashboard para visualizar as validações.</p>";

        // tendo definido o caminho e o conteúdo do arquivo vazio, ele começa o arquivo do zero

        file_put_contents($caminho, $conteudo);
    }

    public function gerarDashboard(array $validacoes, array $dadosNovos): void
    {
        if (empty($validacoes)) {
            return;
        }

        $caminho = __DIR__ . "/dashboard.html";

        // variável que leva o que vai ser adicionado no dashboard.php
        $conteudo = "";
        $tabela = $validacoes[0]['tabela'] ?? "Sem dados";

        $conteudo .= "<hr>";
        $conteudo .= "<h3>Tabela: " . $tabela . "</h3>";
        $conteudo .= "<h4>Regra: " . $validacoes[0]['regra'] . "</h4>";

        $conteudo .= "<table border='1' cellpadding='15' cellspacing='0'>";
        $conteudo .= "<thead><tr><th>Campo</th><th>ID</th><th>Regra</th><th>Valor Original</th><th>Valor Corrigido</th><th>Gravidade</th></tr></thead>";
        $conteudo .= "<tbody>";

        foreach ($validacoes as $validacao) {
            $valor_corrigido = "";
            $conteudo .= "<tr>";
            $conteudo .= "<td>" . ($validacao['campo'] ?? "") . "</td>";
            $conteudo .= "<td>" . ($validacao['id'] ?? "") . "</td>";
            $conteudo .= "<td>" . ($validacao['regra'] ?? "") . "</td>";
            $conteudo .= "<td>" . ($validacao['valor_original'] ?? "") . "</td>";

            foreach ($dadosNovos as $dadoNovo) {
                if ($dadoNovo["id"] == $validacao["id"]) {
                    if ($dadoNovo["simulacao_suportada"] ?? false) {
                        $valor_corrigido = $dadoNovo["valor_novo"] ?? "";
                    }
                    break;
                }
            }
            $conteudo .= "<td>" . ($valor_corrigido ?? "") . "</td>";
            $conteudo .= "<td>" . ($validacao['gravidade'] ?? "") . "</td>";
            $conteudo .= "</tr>";
        }

        $conteudo .= "</tbody>";
        $conteudo .= "</table>";

        file_put_contents($caminho, $conteudo, FILE_APPEND); //FILE_APPEND adiciona o conteudo no final, e nao sobrescreve (mt aura)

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
