<?php

namespace Luizlins\Projeto01\Infraestrutura\Repositorios;

use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Dominio\Repositorios\RepositorioPacienteInterface;
use Luizlins\Projeto01\Infraestrutura\Persistencia\FabricaConexao;
use PDO;
use PDOStatement;

class RepositorioPaciente implements RepositorioPacienteInterface
{
    private PDO $conexao;

    public function __construct()
    {
        $this->conexao = FabricaConexao::criarConexao();
    }

    public function listar(): array
    {
        $stmt = $this->conexao->query("SELECT * FROM pacientes;");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function inserir(Paciente $paciente): bool
    {
        $stmt = $this->conexao->prepare(
            "INSERT INTO pacientes (nome, idade) VALUES (:nome, :idade);"
        );

        return $stmt->execute([
            ':nome' => $paciente->recuperarNome(),
            ':idade' => $paciente->recuperarIdade(),
        ]);
    }

    public function deletar(Paciente $paciente)
    {
        $stmt = $this->conexao->prepare("DELETE FROM pacientes WHERE id = ?;");
        $stmt->bindValue(1, $paciente->recuperarId(), PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function atualizar(Paciente $paciente)
    {
        $stmt = $this->conexao->prepare(
            "UPDATE pacientes SET nome = :nome, idade = :idade WHERE id = :id;"
        );

        return $stmt->execute([
            ':nome' => $paciente->recuperarNome(),
            ':idade' => $paciente->recuperarIdade(),
            ':id' => $paciente->recuperarId()
        ]);
    }

    public function recuperar(Paciente $paciente)
    {
        $stmt = $this->conexao->prepare("SELECT * FROM pacientes WHERE id = ?;");
        $stmt->bindValue(1, $paciente->recuperarId(), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}