<?php

class AvaliacaoController
{
    private $model;

    public function __construct()
    {
        $this->model = new Avaliacao();
    }

    public function avalie()
    {
        $dados = ['nome' => '', 'nota' => '', 'texto' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados['nome'] = trim($_POST['nome'] ?? '');
            $dados['texto'] = trim($_POST['texto'] ?? '');
            $dados['nota'] = filter_input(INPUT_POST, 'nota', FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1, 'max_range' => 5]
            ]);

            $erros = [];
            if (mb_strlen($dados['nome']) < 2 || mb_strlen($dados['nome']) > 80) {
                $erros[] = 'Informe um nome entre 2 e 80 letras.';
            }
            if (!$dados['nota']) {
                $erros[] = 'Escolha uma nota de 1 a 5.';
            }
            if (mb_strlen($dados['texto']) < 5 || mb_strlen($dados['texto']) > 1000) {
                $erros[] = 'Escreva a avaliação com 5 a 1000 caracteres.';
            }

            if ($erros) {
                Flash::set('danger', implode(' ', $erros));
            } else {
                try {
                    $this->model->salvar($dados['nome'], $dados['nota'], $dados['texto']);

                    Flash::set('success', 'Obrigado! Sua avaliação foi enviada.');

                    header('Location: ' . BASE_URL . '/avalie');
                    exit;
                } catch (PDOException $e) {
                    Flash::set('danger', 'Não foi possível salvar a avaliação agora. Tente de novo mais tarde.');
                }
            }
        }

        require __DIR__ . '/../views/avalie/index.php';
    }


    public function index()
    {
        $avaliacoes = $this->model->listar();
        require __DIR__ . '/../views/admin/avaliacoes/index.php';
    }

    public function excluir()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            $this->model->excluir($id);
            Flash::set('success', 'Avaliação excluída.');
        }

        header('Location: ' . BASE_URL . '/avaliacoes');
        exit;
    }
}
