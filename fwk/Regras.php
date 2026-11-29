<?php

class Regras{
    private string $tipo = "";
    private string $gravidade = "";
    private array $condicao = array();

    

    public function getTipo(): string
    {
        return $this->tipo;
    }

    public function setTipo(string $tipo): self
    {
        $this->tipo = $tipo;

        return $this;
    }

    public function getGravidade(): string
    {
        return $this->gravidade;
    }

    public function setGravidade(string $gravidade): self
    {
        $this->gravidade = $gravidade;

        return $this;
    }

    public function getCondicao(): array
    {
        return $this->condicao;
    }

    public function setCondicao(array $condicao): self
    {
        $this->condicao = $condicao;

        return $this;
    }
}