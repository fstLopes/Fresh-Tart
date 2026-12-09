<?php

require_once __DIR__ . '/../config/Database.php';
class Produto
{

    private $db;

    const SELECT_COM_CATEGORIA = "SELECT p.*, c.categoria
                                  FROM produtos p
                                  LEFT JOIN categorias c ON c.id = p.categoria_id";

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listar()
    {

        $stnt = $this->db->query(self::SELECT_COM_CATEGORIA . " ORDER BY p.id DESC");

        return $stnt->fetchALL();
    }

    public function destaques(int $limite = 6)
    {
        $sql = self::SELECT_COM_CATEGORIA . " WHERE p.imagem IS NOT NULL ORDER BY RAND() LIMIT :limite";
        $stnt = $this->db->prepare($sql);
        $stnt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stnt->execute();

        return $stnt->fetchAll();
    }

    public function listarPorCategoria(?int $categoriaId = null)
    {
        $sql = self::SELECT_COM_CATEGORIA;
        $values = [];

        if ($categoriaId) {
            $sql .= " WHERE p.categoria_id = :categoria_id";
            $values["categoria_id"] = $categoriaId;
        }

        $sql .= " ORDER BY p.categoria_id IS NULL, p.categoria_id, p.id";

        $stnt = $this->db->prepare($sql);
        $stnt->execute($values);

        return $stnt->fetchAll();
    }

    public function salvar(string $produto, float $valor, string $descricao, ?int $categoriaId, ?string $imagem)
    {

        $sql = "insert into produtos (produto, valor, descricao, categoria_id, imagem)
                values (:produto, :valor, :descricao, :categoria_id, :imagem)";
        $stnt = $this->db->prepare($sql);
        $values = [

            "produto" => $produto,
            "valor" => $valor,
            "descricao" => $descricao,
            "categoria_id" => $categoriaId,
            "imagem" => $imagem

        ];

        return $stnt->execute($values);
    }

    public function atualizar(string $produto, float $valor, string $descricao, ?int $categoriaId, ?string $imagem, int $id)
    {

        $sql = "UPDATE produtos SET produto = :produto, valor = :valor, descricao = :descricao,
                    categoria_id = :categoria_id, imagem = :imagem
                WHERE id = :id";
        $stnt = $this->db->prepare($sql);
        $values = [

            "produto" => $produto,
            "valor" => $valor,
            "descricao" => $descricao,
            "categoria_id" => $categoriaId,
            "imagem" => $imagem,
            "id" => $id

        ];

        return $stnt->execute($values);
    }

    public function buscarPorId(int $id)
    {

        $sql = self::SELECT_COM_CATEGORIA . " WHERE p.id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["id" => $id];

        $stnt->execute($values);
        return $stnt->fetch();
    }

    public function buscarPorIds(array $ids)
    {
        if (!$ids) {
            return [];
        }

        $interrogacoes = implode(', ', array_fill(0, count($ids), '?'));
        $sql = self::SELECT_COM_CATEGORIA . " WHERE p.id IN ($interrogacoes)";
        $stnt = $this->db->prepare($sql);
        $stnt->execute(array_values(array_map('intval', $ids)));

        return $stnt->fetchAll();
    }

    public function excluir(int $id)
    {

        $sql = "DELETE FROM produtos WHERE id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["id" => $id];

        return $stnt->execute($values);
    }
}
