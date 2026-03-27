<?php

namespace Luizlins\Projeto01\Infraestrutura\Repositorios;

use Luizlins\Projeto01\Dominio\Modulos\Consulta;
use Luizlins\Projeto01\Dominio\Repositorios\RepositorioConsultaInterface;
use Luizlins\Projeto01\Infraestrutura\Persistencia\FabricaConexao;
use PDO;

class RepositorioConsulta implements RepositorioConsultaInterface
{
    private PDO $conexao;

    public function __construct()
    {
        $this->conexao = FabricaConexao::criarConexao();
    }

    public function inserir(Consulta $consulta): bool
    {
        $sql = "INSERT INTO consultas (cpf_paciente, crm_medico, data_hora, observacoes) VALUES (?, ?, ?, ?);";
        $stmt = $this->conexao->prepare($sql);
        
        return $stmt->execute([
            $consulta->recuperarPaciente()->recuperarId(),
            $consulta->recuperarMedico()->recuperarCrm(),
            $consulta->recuperarDataHora()->format('Y-m-d H:i:s'),
            $consulta->recuperarObservacoes()
        ]);
    }

    public function recuperar(int $id): array
    {
        $sql = "SELECT * FROM consultas WHERE id = ?;";
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function listar(): array
    {
        $sql = "SELECT * FROM consultas;";
        $stmt = $this->conexao->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function remover(int $id): bool
    {
        $sql = "DELETE FROM consultas WHERE id = ?;";
        $stmt = $this->conexao->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function atualizar(Consulta $consulta, int $id): bool
    {
        $sql = "UPDATE consultas SET data_hora = ?, observacoes = ? WHERE id = ?;";
        $stmt = $this->conexao->prepare($sql);
        return $stmt->execute([
            $consulta->recuperarDataHora()->format('Y-m-d H:i:s'),
            $consulta->recuperarObservacoes(),
            $id
        ]);
    }
}