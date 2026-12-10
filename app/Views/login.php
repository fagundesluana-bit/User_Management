<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acesso administrativo | User Management</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth-page">
    <section class="auth-card">
        <div class="brand auth-brand"><span class="brand-mark">U</span><span><strong>USER SYSTEM</strong><small>PAINEL ADMINISTRATIVO</small></span></div>
        <p class="eyebrow">ÁREA RESTRITA</p>
        <h1>Bem-vinda de volta</h1>
        <p class="muted">Entre com suas credenciais para acessar o painel.</p>
        <?php if (!empty($erro)): ?><div class="alert error"><?= e($erro) ?></div><?php endif; ?>
        <form method="post" class="stack-form">
            <input type="hidden" name="_csrf" value="<?= e(Csrf::token()) ?>">
            <label>E-mail<input type="email" name="email" class="field" required autocomplete="username" placeholder="admin@email.com"></label>
            <label>Senha<input type="password" name="senha" class="field" required autocomplete="current-password" placeholder="Sua senha"></label>
            <button class="btn primary full" type="submit">Entrar no sistema</button>
        </form>
        <p class="auth-foot">Primeiro acesso? <a href="setup.php">Configurar administrador</a></p>
    </section>
</body>
</html>
