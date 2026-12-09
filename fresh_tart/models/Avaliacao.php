<?php

require_once __DIR__ . '/../config/Database.php';

class Avaliacao
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function salvar(string $nome, int $nota, string $texto)
    {
        $sql = "INSERT INTO avaliacoes (nome, nota, texto) VALUES (:nome, :nota, :texto)";
        $stnt = $this->db->prepare($sql);

        $values = [
            "nome" => $nome,
            "nota" => $nota,
            "texto" => $texto
        ];

        return $stnt->execute($values);
    }

    public function recentes(int $limite = 3)
    {
        $stnt = $this->db->prepare("SELECT * FROM avaliacoes ORDER BY id DESC LIMIT :limite");
        $stnt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stnt->execute();
        return $stnt->fetchAll();
    }

    public function listar()
    {
        $stnt = $this->db->query("SELECT * FROM avaliacoes ORDER BY id DESC");
        return $stnt->fetchAll();
    }

    public function excluir(int $id)
    {
        $stnt = $this->db->prepare("DELETE FROM avaliacoes WHERE id = :id");
        return $stnt->execute(["id" => $id]);
    }
}
