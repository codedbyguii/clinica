<?php
require_once "vendor/autoload.php";

use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioConsulta;

$repo = new RepositorioConsulta();
$lista = $repo->listar();

foreach ($lista as $consulta) {
    echo "ID: " . $consulta['id'] . " | Paciente: " . $consulta['cpf_paciente'] . " | Data: " . $consulta['data_hora'] . PHP_EOL;
}