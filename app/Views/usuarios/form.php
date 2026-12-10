<?php
$pageTitle = $titulo;
$active = 'usuarios';
require __DIR__ . '/../layout/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">GERENCIAMENTO</p><h1><?= e($titulo) ?></h1><p class="muted">Preencha os campos abaixo para <?= isset($usuario) ? 'atualizar' : 'cadastrar' ?> as informações.</p></div>
    <a class="btn secondary" href="index.php?action=usuarios">← Voltar</a>
</section>
<section class="panel form-panel">
    <?php if ($erros): ?><div class="alert error"><strong>Verifique os campos:</strong><ul><?php foreach ($erros as $erro): ?><li><?= e($erro) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post" class="stack-form">
        <input type="hidden" name="_csrf" value="<?= e(Csrf::token()) ?>">
        <label>Nome completo<input class="field" type="text" name="nome" maxlength="120" required value="<?= e($data['nome'] ?? '') ?>" placeholder="Digite o nome completo"></label>
        <label>E-mail<input class="field" type="email" name="email" maxlength="160" required value="<?= e($data['email'] ?? '') ?>" placeholder="nome@email.com"></label>
        <label>Senha <?= isset($usuario) ? '<span class="muted">(deixe em branco para manter a atual)</span>' : '' ?><input class="field" type="password" name="senha" <?= isset($usuario) ? '' : 'required' ?> minlength="8" autocomplete="new-password" placeholder="<?= isset($usuario) ? 'Nova senha (opcional)' : 'Mínimo de 8 caracteres' ?>"></label>
        <label>Perfil<select class="field" name="perfil"><option value="usuario" <?= ($data['perfil'] ?? 'usuario') === 'usuario' ? 'selected' : '' ?>>Usuário</option><option value="admin" <?= ($data['perfil'] ?? '') === 'admin' ? 'selected' : '' ?>>Administrador</option></select></label>
        <label>Status<select class="field" name="status"><option value="ativo" <?= ($data['status'] ?? 'ativo') === 'ativo' ? 'selected' : '' ?>>Ativo</option><option value="inativo" <?= ($data['status'] ?? '') === 'inativo' ? 'selected' : '' ?>>Inativo</option></select></label>
        <div class="form-actions"><a class="btn secondary" href="index.php?action=usuarios">Cancelar</a><button class="btn primary" type="submit">Salvar usuário</button></div>
    </form>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
