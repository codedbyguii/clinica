<?php

require_once "vendor/autoload.php";

use Luizlins\Projeto01\Dominio\Modulos\Consulta;
use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Dominio\Modulos\Medico;
use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioConsulta;

// 1. Cria o Paciente (CPF, Nome, Telefone [Array], Data [Objeto])
$paciente = new Paciente(
    '456.789.458-00', 
    'João Chaves', 
    ['86995421260'], 
    new DateTimeImmutable('2004-08-14')
);

// 2. Cria o Médico (Ajustado para 4 argumentos - verifique a ordem na sua classe Medico)
// Adicionei um ID '1' no começo, que costuma ser o que falta.
$medico = new Medico(
    1, 
    'CRM-12345', 
    'Dr. Arnaldo', 
    'Cardiologia'
);

// 3. Cria a Consulta (Objeto Paciente, Objeto Medico, Data [Objeto], Observação)
$consulta = new Consulta(
    $paciente, 
    $medico, 
    new DateTimeImmutable('2026-05-10 14:00:00'), 
    'Paciente com dor no peito'
);

// 4. Salva no banco
$repo = new RepositorioConsulta();
var_dump($repo->inserir($consulta));