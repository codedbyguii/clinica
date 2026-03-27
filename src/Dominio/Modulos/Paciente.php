<?php

namespace Luizlins\Projeto01\Dominio\Modulos;

use DateTimeImmutable;

class Paciente {

    
    public function __construct(
        private string $cpf,
        private string $nome,
        private array $telefone,
        private DateTimeImmutable $dataNascimento
    ) {}

    
    
    public function recuperarId(): string 
    {
        return $this->cpf;
    }

    public function recuperarNome(): string 
    {
        return $this->nome;
    }

    public function recuperarIdade(): int 
    {
        
        $hoje = new DateTimeImmutable();
        return $this->dataNascimento->diff($hoje)->y;
    }
}