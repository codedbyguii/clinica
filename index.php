<?php

use Luizlins\Projeto01\Dominio\Modulos\Medico;
use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Dominio\Modulos\Consulta;
use Luizlins\Projeto01\Infraestrutura\Configuracoes\Telefone;

require_once "./vendor/autoload.php";

$medico = new Medico(
    24546,
    "CRM/PI 24546",
    "Luiz Lins",
    "Oftomologista"
);

$telefone = new Telefone("86999920976");

$dataNascimento = new DateTimeImmutable("1985-10-27");
$paciente = new Paciente(
    "006 237 863 54",
    "Maria Antonia",
    [$telefone, $telefone, $telefone, $telefone],
    $dataNascimento
);

$dataConsulta = new DateTimeImmutable("2026-03-01 13:00"); 
$consulta = new Consulta(
    $paciente,      // Paciente vem primeiro
    $medico,        // Medico vem depois
    $dataConsulta,
    "400.00"
);

var_dump($consulta);