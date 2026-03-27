
<?php

use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioPaciente;

require_once "vendor/autoload.php";

$repo = new RepositorioPaciente();
print_r($repo->listar());
