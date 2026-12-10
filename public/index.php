<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Core/helpers.php';
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/Core/Csrf.php';
require_once __DIR__ . '/../app/Models/Usuario.php';
require_once __DIR__ . '/../app/Controllers/UsuarioController.php';

try {
    $db = Database::connect();
    $model = new Usuario($db);
    $controller = new UsuarioController($model);
    $action = (string) ($_GET['action'] ?? 'dashboard');

    switch ($action) {
        case 'login': $controller->login(); break;
        case 'logout': $controller->logout(); break;
        case 'dashboard': $controller->dashboard(); break;
        case 'usuarios': $controller->index(); break;
        case 'usuario-novo': $controller->create(); break;
        case 'usuario-editar': $controller->edit(); break;
        case 'usuario-excluir': $controller->delete(); break;
        case 'usuario-status': $controller->toggleStatus(); break;
        default:
            http_response_code(404);
            echo 'Página não encontrada.';
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo 'Erro ao acessar o banco de dados. Confira config/database.php e importe database/schema.sql.';
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo 'Ocorreu um erro inesperado. Consulte o log de erros do PHP/Apache.';
}
