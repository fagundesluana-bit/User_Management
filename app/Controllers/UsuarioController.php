<?php
declare(strict_types=1);

final class UsuarioController
{
    public function __construct(private Usuario $model) {}

    public function login(): void
    {
        if (Auth::check()) redirect();
        $erro = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::validate();
            $email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
            $senha = (string) ($_POST['senha'] ?? '');
            $admin = $email ? $this->model->authenticate($email) : null;

            if ($admin && $admin['perfil'] === 'admin' && $admin['status'] === 'ativo' && password_verify($senha, $admin['senha'])) {
                Auth::login($admin);
                $this->model->log((int) $admin['id'], 'login', 'Acesso ao painel administrativo');
                redirect();
            }
            $erro = 'E-mail ou senha inválidos.';
        }
        require __DIR__ . '/../Views/login.php';
    }

    public function dashboard(): void
    {
        Auth::requireLogin();
        $stats = $this->model->dashboardStats();
        $logs = $this->model->recentLogs();
        require __DIR__ . '/../Views/dashboard.php';
    }

    public function index(): void
    {
        Auth::requireLogin();
        $term = trim((string) ($_GET['q'] ?? ''));
        $status = (string) ($_GET['status'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 8;
        $total = $this->model->countAll($term, $status);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        $usuarios = $this->model->paginate($term, $status, $perPage, ($page - 1) * $perPage);
        require __DIR__ . '/../Views/usuarios/index.php';
    }

    public function create(): void
    {
        Auth::requireLogin();
        $erros = [];
        $data = ['nome' => '', 'email' => '', 'perfil' => 'usuario', 'status' => 'ativo'];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::validate();
            $data = $this->readData();
            $senha = (string) ($_POST['senha'] ?? '');
            if ($data['nome'] === '' || mb_strlen($data['nome']) < 2) $erros[] = 'Informe um nome com pelo menos 2 caracteres.';
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $erros[] = 'Informe um e-mail válido.';
            if ($this->model->emailExists($data['email'])) $erros[] = 'Este e-mail já está cadastrado.';
            if (strlen($senha) < 8) $erros[] = 'A senha deve ter pelo menos 8 caracteres.';
            if (!$erros) {
                $id = $this->model->create($data + ['senha' => $senha]);
                $this->model->log(Auth::id(), 'cadastro', "Usuário #{$id} ({$data['nome']}) cadastrado");
                flash('success', 'Usuário cadastrado com sucesso.');
                redirect('index.php?action=usuarios');
            }
        }
        $titulo = 'Novo usuário';
        require __DIR__ . '/../Views/usuarios/form.php';
    }

    public function edit(): void
    {
        Auth::requireLogin();
        $id = (int) ($_GET['id'] ?? 0);
        $usuario = $this->model->find($id);
        if (!$usuario) {
            flash('error', 'Usuário não encontrado.');
            redirect('index.php?action=usuarios');
        }
        $erros = [];
        $data = $usuario;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::validate();
            $data = $this->readData();
            $senha = (string) ($_POST['senha'] ?? '');
            if ($data['nome'] === '' || mb_strlen($data['nome']) < 2) $erros[] = 'Informe um nome com pelo menos 2 caracteres.';
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $erros[] = 'Informe um e-mail válido.';
            if ($this->model->emailExists($data['email'], $id)) $erros[] = 'Este e-mail já está cadastrado por outro usuário.';
            if ($senha !== '' && strlen($senha) < 8) $erros[] = 'A nova senha deve ter pelo menos 8 caracteres.';
            if (!$erros) {
                $this->model->update($id, $data + ['senha' => $senha]);
                $this->model->log(Auth::id(), 'edicao', "Dados do usuário #{$id} ({$data['nome']}) atualizados");
                flash('success', 'Usuário atualizado com sucesso.');
                redirect('index.php?action=usuarios');
            }
        }
        $titulo = 'Editar usuário';
        require __DIR__ . '/../Views/usuarios/form.php';
    }

    public function delete(): void
    {
        Auth::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php?action=usuarios');
        Csrf::validate();
        $id = (int) ($_POST['id'] ?? 0);
        $usuario = $this->model->find($id);
        if ($usuario) {
            $this->model->delete($id);
            $this->model->log(Auth::id(), 'exclusao', "Usuário #{$id} ({$usuario['nome']}) excluído");
            flash('success', 'Usuário excluído com sucesso.');
        }
        redirect('index.php?action=usuarios');
    }

    public function toggleStatus(): void
    {
        Auth::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php?action=usuarios');
        Csrf::validate();
        $id = (int) ($_POST['id'] ?? 0);
        $usuario = $this->model->find($id);
        if ($usuario) {
            $novoStatus = $usuario['status'] === 'ativo' ? 'inativo' : 'ativo';
            $this->model->update($id, [
                'nome' => $usuario['nome'],
                'email' => $usuario['email'],
                'status' => $novoStatus,
                'senha' => '',
            ]);
            $this->model->log(Auth::id(), 'status', "Status do usuário #{$id} alterado para {$novoStatus}");
            flash('success', 'Status atualizado.');
        }
        redirect('index.php?action=usuarios');
    }

    public function logout(): void
    {
        Auth::requireLogin();
        $this->model->log(Auth::id(), 'logout', 'Saída do painel administrativo');
        Auth::logout();
        redirect('index.php?action=login');
    }

    private function readData(): array
    {
        return [
            'nome' => trim((string) ($_POST['nome'] ?? '')),
            'email' => strtolower(trim((string) ($_POST['email'] ?? ''))),
            'status' => in_array($_POST['status'] ?? '', ['ativo', 'inativo'], true) ? (string) $_POST['status'] : 'ativo',
            'perfil' => in_array($_POST['perfil'] ?? '', ['admin', 'usuario'], true) ? (string) $_POST['perfil'] : 'usuario',
        ];
    }
}
