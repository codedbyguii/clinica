<?php

namespace Luizlins\Projeto01\Dominio\Repositorios;

use Luizlins\Projeto01\Dominio\Modulos\Consulta;

interface RepositorioConsultaInterface
{
    public function inserir(Consulta $consulta): bool;
    public function recuperar(int $id): array;
    public function remover(int $id): bool;
    public function listar(): array;
    public function atualizar(Consulta $consulta, int $id): bool;
}