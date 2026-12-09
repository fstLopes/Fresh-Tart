<?php

require_once __DIR__ . '/../config/Database.php';

class Curriculo
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function salvar(array $dados, ?string $arquivo, ?string $arquivoOriginal)
    {
        $sql = "INSERT INTO curriculos
                    (nome, nascimento, endereco, telefone, documento, escolaridade, experiencia, arquivo, arquivo_original)
                VALUES
                    (:nome, :nascimento, :endereco, :telefone, :documento, :escolaridade, :experiencia, :arquivo, :arquivo_original)";
        $stnt = $this->db->prepare($sql);

        $values = [
            "nome" => $dados['nome'],
            "nascimento" => $dados['nascimento'],
            "endereco" => $dados['endereco'],
            "telefone" => $dados['telefone'],
            "documento" => $dados['documento'],
            "escolaridade" => $dados['escolaridade'],
            "experiencia" => $dados['experiencia'] !== '' ? $dados['experiencia'] : null,
            "arquivo" => $arquivo,
            "arquivo_original" => $arquivoOriginal
        ];

        return $stnt->execute($values);
    }

    public function listar()
    {
        $stnt = $this->db->query("SELECT * FROM curriculos ORDER BY id DESC");
        return $stnt->fetchAll();
    }

    public function buscarPorId(int $id)
    {
        $stnt = $this->db->prepare("SELECT * FROM curriculos WHERE id = :id");
        $stnt->execute(["id" => $id]);
        return $stnt->fetch();
    }

    public function atualizarStatus(int $id, string $status)
    {
        $stnt = $this->db->prepare("UPDATE curriculos SET status = :status WHERE id = :id");
        return $stnt->execute(["status" => $status, "id" => $id]);
    }

    public function excluir(int $id)
    {
        $stnt = $this->db->prepare("DELETE FROM curriculos WHERE id = :id");
        return $stnt->execute(["id" => $id]);
    }
}
