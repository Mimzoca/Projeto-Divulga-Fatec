<?php
declare(strict_types=1);

// Pessoa guarda os dados comuns de quem participa do portal.
class Pessoa {
    protected string $nome;
    protected string $email;

    public function __construct(string $nome, string $email) {
        $this->nome = $nome;
        $this->email = $email;
    }

    public function getNome(): string {
        return $this->nome;
    }

    public function apresentar(): string {
        return $this->nome . ' (' . $this->email . ')';
    }
}

// Autor herda nome e e-mail e acrescenta a classificação (Autor, Coautor, Revisor).
class Autor extends Pessoa {
    private string $classificacao;

    public function __construct(string $nome, string $email, string $classificacao) {
        parent::__construct($nome, $email);
        $this->classificacao = $classificacao;
    }

    public function getClassificacao(): string {
        return $this->classificacao;
    }

    public function apresentar(): string {
        return parent::apresentar() . ' - ' . $this->classificacao;
    }
}

// Publicação guarda o título e o tipo vindo da tabela tipos_publicacao.
class Publicacao {
    private string $titulo;
    private string $tipo;

    public function __construct(string $titulo, string $tipo) {
        $this->titulo = $titulo;
        $this->tipo = $tipo;
    }

    public function resumo(): string {
        return $this->titulo . ' | ' . $this->tipo;
    }
}
