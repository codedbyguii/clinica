<?php
require_once "vendor/autoload.php";

use Luizlins\Projeto01\Dominio\Modulos\Consulta;
use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioConsulta;

// Para atualizar, você cria o objeto com os novos dados
// (Aqui os objetos Medico e Paciente podem ser "fakes" se você só for mudar a data)
$repo = new RepositorioConsulta();
$consultaAtualizada = new Consulta($paciente, $medico, new DateTimeImmutable('2026-06-01 10:00:00'), 'Data alterada pelo paciente');

var_dump($repo->atualizar($consultaAtualizada, 1));