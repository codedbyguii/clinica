<?php

namespace Luizlins\Projeto01\Dominio\Modulos;

use DateTimeImmutable;

class Consulta {

    public function __construct(
        private Paciente $paciente,
        private Medico $medico,
        private DateTimeImmutable $dataHora,
        private string $observacoes
    ) {}

    public function recuperarPaciente(): Paciente 
    {
        return $this->paciente;
    }

    public function recuperarMedico(): Medico 
    {
        return $this->medico;
    }

    public function recuperarDataHora(): DateTimeImmutable 
    {
        return $this->dataHora;
    }

    public function recuperarObservacoes(): string 
    {
        return $this->observacoes;
    }
}