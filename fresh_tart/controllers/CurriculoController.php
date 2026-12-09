<?php

class CurriculoController
{
    const ESCOLARIDADES = [
        'Ensino fundamental incompleto',
        'Ensino fundamental completo',
        'Ensino médio incompleto',
        'Ensino médio completo',
        'Ensino técnico',
        'Ensino superior incompleto',
        'Ensino superior completo',
        'Pós-graduação',
    ];

    const STATUS = [
        'Novo'       => 'secondary',
        'Entrevista' => 'warning',
        'Aprovado'   => 'success',
        'Recusado'   => 'danger',
    ];

    private $model;

    public function __construct()
    {
        $this->model = new Curriculo();
    }

    public function trabalheConosco()
    {
        $campos = ['nome', 'nascimento', 'endereco', 'telefone', 'documento', 'escolaridade', 'experiencia'];
        $dados = array_fill_keys($campos, '');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_POST) && ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
                Flash::set('danger', 'O currículo pode ter no máximo 5 MB.');
                require __DIR__ . '/../views/trabalhe-conosco/index.php';
                return;
            }

            foreach ($campos as $campo) {
                $dados[$campo] = trim($_POST[$campo] ?? '');
            }

            $erros = $this->validar($dados);

            if ($erros) {
                Flash::set('danger', implode(' ', $erros));
            } else {
                $arquivo = Upload::documento('curriculo');

                if ($arquivo === false) {
                    Flash::set('danger', Upload::$erro);
                } else {
                    $nomeOriginal = $arquivo ? mb_substr(basename($_FILES['curriculo']['name']), 0, 255) : null;

                    try {
                        $this->model->salvar($dados, $arquivo, $nomeOriginal);

                        Flash::set('success', 'Currículo enviado! Vamos analisar seus dados e entraremos em contato.');

                        header('Location: ' . BASE_URL . '/trabalhe-conosco');
                        exit;
                    } catch (PDOException $e) {
                        Upload::apagarCurriculo($arquivo);
                        Flash::set('danger', 'Não foi possível enviar o currículo agora. Tente de novo mais tarde.');
                    }
                }
            }
        }

        require __DIR__ . '/../views/trabalhe-conosco/index.php';
    }


    public function index()
    {
        $curriculos = $this->model->listar();
        require __DIR__ . '/../views/admin/curriculos/index.php';
    }

    public function ver()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $curriculo = $id ? $this->model->buscarPorId($id) : false;

        if (!$curriculo) {
            Flash::set('warning', 'Currículo não encontrado.');
            header('Location: ' . BASE_URL . '/curriculos');
            exit;
        }

        require __DIR__ . '/../views/admin/curriculos/ver.php';
    }

    public function status()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/curriculos');
            exit;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $status = $_POST['status'] ?? '';

        if ($id && array_key_exists($status, self::STATUS) && $this->model->buscarPorId($id)) {
            $this->model->atualizarStatus($id, $status);
            Flash::set('success', 'Status do currículo alterado para "' . $status . '".');
        } else {
            Flash::set('danger', 'Não foi possível alterar o status.');
        }

        header('Location: ' . BASE_URL . '/curriculos/ver?id=' . (int) $id);
        exit;
    }

    public function baixar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $curriculo = $id ? $this->model->buscarPorId($id) : false;
        $caminho = $curriculo && $curriculo['arquivo']
            ? Upload::PASTA_CURRICULOS . basename($curriculo['arquivo'])
            : null;

        if (!$caminho || !is_file($caminho)) {
            Flash::set('warning', 'Arquivo do currículo não encontrado.');
            header('Location: ' . BASE_URL . '/curriculos');
            exit;
        }

        $tipos = [
            'pdf'  => 'application/pdf',
            'doc'  => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ];
        $extensao = strtolower(pathinfo($caminho, PATHINFO_EXTENSION));

        $nomeDownload = preg_replace('/[^\w.\- ]/u', '_', $curriculo['arquivo_original'] ?: basename($caminho));

        header('Content-Type: ' . ($tipos[$extensao] ?? 'application/octet-stream'));
        header('Content-Length: ' . filesize($caminho));
        header('Content-Disposition: attachment; filename="' . $nomeDownload . '"');
        header('X-Content-Type-Options: nosniff');
        readfile($caminho);
        exit;
    }

    public function excluir()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            $curriculo = $this->model->buscarPorId($id);
            $this->model->excluir($id);

            if ($curriculo) {
                Upload::apagarCurriculo($curriculo['arquivo']);
            }

            Flash::set('success', 'Currículo excluído.');
        }

        header('Location: ' . BASE_URL . '/curriculos');
        exit;
    }

    private function validar(array $dados): array
    {
        $erros = [];

        if (mb_strlen($dados['nome']) < 3 || mb_strlen($dados['nome']) > 120) {
            $erros[] = 'Informe o nome completo.';
        }

        $nascimento = DateTime::createFromFormat('!Y-m-d', $dados['nascimento']);
        if (!$nascimento || $nascimento->format('Y-m-d') !== $dados['nascimento']) {
            $erros[] = 'Informe uma data de nascimento válida.';
        } elseif ($nascimento > new DateTime('-14 years')) {
            $erros[] = 'É preciso ter pelo menos 14 anos.';
        } elseif ($nascimento < new DateTime('1900-01-01')) {
            $erros[] = 'Informe uma data de nascimento válida.';
        }

        if ($dados['endereco'] === '' || mb_strlen($dados['endereco']) > 200) {
            $erros[] = 'Informe o endereço.';
        }

        $digitosTelefone = strlen(preg_replace('/\D/', '', $dados['telefone']));
        if ($digitosTelefone < 10 || $digitosTelefone > 11 || mb_strlen($dados['telefone']) > 20) {
            $erros[] = 'Informe o telefone com DDD.';
        }

        if ($dados['documento'] === '' || mb_strlen($dados['documento']) > 30) {
            $erros[] = 'Informe o número do documento.';
        }

        if (!in_array($dados['escolaridade'], self::ESCOLARIDADES, true)) {
            $erros[] = 'Escolha a escolaridade.';
        }

        if (mb_strlen($dados['experiencia']) > 2000) {
            $erros[] = 'A experiência pode ter no máximo 2000 caracteres.';
        }

        return $erros;
    }
}
