<?php

use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioPaciente;
use DateTimeImmutable;

require_once "vendor/autoload.php";

$paciente = new Paciente(
    '123.456.789-00', 
    '', 
    [], 
    new DateTimeImmutable()
);

$repo = new RepositorioPaciente();
var_dump($repo->deletar($paciente));