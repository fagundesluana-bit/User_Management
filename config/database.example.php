
<?php
declare(strict_types=1);

final class Database
{
    public static function connect(): PDO
    {
        $host = '127.0.0.1';
        $dbname = 'nome_do_seu_banco';
        $user = 'seu_usuario';
        $password = 'sua_senha';

        $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";

        return new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
