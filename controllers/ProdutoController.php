<?php

class ProdutoController
{

    private $model;
    private $categoriaModel;

    public function __construct()
    {
        $this->model = new Produto();
        $this->categoriaModel = new Categoria();
    }

    public function index()
    {

        $produtos = $this->model->listar();
        require_once __DIR__ . '/../views/admin/produtos/index.php';
    }

    private function categoriaDoFormulario(): ?int
    {
        $categoriaId = filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT);

        if ($categoriaId && $this->categoriaModel->buscarPorId($categoriaId)) {
            return $categoriaId;
        }
        return null;
    }

    public function adicionar()
    {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $produto = filter_input(INPUT_POST, 'produto', FILTER_SANITIZE_SPECIAL_CHARS);
            $valor = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
            $descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);
            $categoriaId = $this->categoriaDoFormulario();

            if ($produto && $valor && $descricao) {

                $imagem = Upload::imagem('imagem');

                if ($imagem === false) {
                    Flash::set('danger', Upload::$erro);
                } else {
                    $this->model->salvar($produto, $valor, $descricao, $categoriaId, $imagem);

                    Flash::set('success', 'Produto cadastrado com sucesso.');

                    header('Location: ' . BASE_URL . '/produtos');
                    exit;
                }
            }
        }

        $categorias = $this->categoriaModel->listarOrdemCadastro();
        require_once __DIR__ . '/../views/admin/produtos/form.php';
    }

    public function editar()
    {

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {

            header('Location: ' . BASE_URL . '/produtos');
            exit;
        }

        $produtos = $this->model->buscarPorId($id);

        if (!$produtos) {
            header('Location: ' . BASE_URL . '/produtos');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $produto = filter_input(INPUT_POST, 'produto', FILTER_SANITIZE_SPECIAL_CHARS);
            $valor = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
            $descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);
            $categoriaId = $this->categoriaDoFormulario();

            if ($produto && $valor && $descricao) {

                $novaImagem = Upload::imagem('imagem');

                if ($novaImagem === false) {
                    Flash::set('danger', Upload::$erro);
                } else {
                    $imagem = $novaImagem ?? $produtos['imagem'];

                    $this->model->atualizar($produto, $valor, $descricao, $categoriaId, $imagem, $id);

                    if ($novaImagem) {
                        Upload::apagar($produtos['imagem']);
                    }

                    Flash::set('success', 'Produto atualizado com sucesso.');

                    header('Location: ' . BASE_URL . '/produtos');
                    exit;
                }
            }
        }

        $categorias = $this->categoriaModel->listarOrdemCadastro();
        require_once __DIR__ . '/../views/admin/produtos/form.php';
    }

    public function excluir()
    {

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id) {

            $produto = $this->model->buscarPorId($id);

            $this->model->excluir($id);

            if ($produto) {
                Upload::apagar($produto['imagem']);
            }

            Flash::set('success', 'Produto excluído.');
        }

        header('Location: ' . BASE_URL . '/produtos');
        exit;
    }
}
