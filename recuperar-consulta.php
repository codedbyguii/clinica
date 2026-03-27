<?php
require_once "vendor/autoload.php";

use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioConsulta;

$repo = new RepositorioConsulta();
$dados = $repo->recuperar(1); 
print_r($dados);