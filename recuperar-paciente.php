<?php

use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioPaciente;

require_once "vendor/autoload.php";


$paciente = new Paciente(
    '456-789-458.00', 
    'joao chaves', 
    ['86995421260'], 
    new DateTimeImmutable('2004-08-14')
);

$repo = new RepositorioPaciente();
print_r($repo->recuperar($paciente));