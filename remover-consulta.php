<?php
require_once "vendor/autoload.php";

use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioConsulta;

$repo = new RepositorioConsulta();
// Remove a consulta com ID 1
var_dump($repo->remover(1));