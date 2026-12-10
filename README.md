# User Management System — PHP + MySQL

Sistema administrativo de gerenciamento de usuários desenvolvido com PHP 8+, MySQL, PDO, arquitetura MVC e interface responsiva.

## Funcionalidades

- Login administrativo com sessão e `password_hash` / `password_verify`.
- Dashboard com indicadores: total de usuários, ativos, inativos e novos cadastros.
- CRUD completo: cadastrar, listar, visualizar, editar e excluir usuários.
- Pesquisa por nome e e-mail.
- Filtro por status.
- Paginação.
- Validação de campos no servidor.
- Prevenção de e-mail duplicado.
- Proteção CSRF nos formulários.
- Controle de acesso por perfil (administrador/usuário); somente contas ativas com perfil administrador podem entrar no painel.
- Histórico de ações administrativas (cadastro, edição, alteração de status e exclusão).
- Consultas preparadas com PDO e escape de saída HTML.
- Layout responsivo.

## Requisitos

- XAMPP com Apache e MySQL.
- PHP 8.0 ou superior.
- MySQL/MariaDB.
- Extensão PDO MySQL habilitada.

## Instalação no XAMPP

1. Extraia a pasta `01-user-management` para `C:\xampp\htdocs`.
2. Inicie Apache e MySQL no painel do XAMPP.
3. Acesse `http://localhost/phpmyadmin`.
4. Importe `database/schema.sql`. O projeto usa um banco novo chamado `user_management_completo`, preservando o banco antigo `user_management`.
5. Confira as credenciais em `config/database.php` (padrão XAMPP: usuário `root`, senha vazia).
6. Acesse `http://localhost/01-user-management/public/setup.php`.
7. Crie o primeiro administrador. O instalador só permite criar essa conta quando ainda não existe administrador cadastrado.
8. Depois de criar a conta, o instalador se bloqueia automaticamente.
9. Acesse `http://localhost/01-user-management/public/` e entre com o e-mail e senha cadastrados.

## Segurança

- Não existe senha administrativa padrão no banco.
- O primeiro administrador é criado pelo instalador usando `password_hash`.
- Após criar o administrador, `setup.php` deixa de permitir novos cadastros administrativos.
- Para um projeto publicado na internet, configure HTTPS, credenciais fora do diretório público, backups e proteção adicional contra tentativas de login.


