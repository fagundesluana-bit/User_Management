<?php
$pageTitle = 'Usuários';
$active = 'usuarios';
require __DIR__ . '/../layout/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">GERENCIAMENTO</p><h1>Usuários cadastrados</h1><p class="muted">Cadastre, consulte, edite e gerencie os usuários do sistema.</p></div>
    <a class="btn primary" href="index.php?action=usuario-novo">＋ Novo usuário</a>
</section>
<section class="panel">
    <form class="filters" method="get">
        <input type="hidden" name="action" value="usuarios">
        <input class="field search-field" type="search" name="q" value="<?= e($term) ?>" placeholder="Buscar por nome ou e-mail...">
        <select class="field select-field" name="status">
            <option value="">Todos os status</option>
            <option value="ativo" <?= $status === 'ativo' ? 'selected' : '' ?>>Ativos</option>
            <option value="inativo" <?= $status === 'inativo' ? 'selected' : '' ?>>Inativos</option>
        </select>
        <button class="btn secondary" type="submit">Pesquisar</button>
        <a class="btn ghost" href="index.php?action=usuarios">Limpar</a>
    </form>
    <div class="table-meta"><strong><?= $total ?></strong> registro(s) encontrado(s)</div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>USUÁRIO</th><th>PERFIL</th><th>STATUS</th><th>DATA DE CADASTRO</th><th>AÇÕES</th></tr></thead>
            <tbody>
            <?php if (!$usuarios): ?>
                <tr><td colspan="6" class="empty-state">Nenhum usuário encontrado.</td></tr>
            <?php else: foreach ($usuarios as $usuario): ?>
                <tr>
                    <td class="muted">#<?= (int) $usuario['id'] ?></td>
                    <td><div class="user-cell"><span class="user-avatar"><?= e(mb_strtoupper(mb_substr($usuario['nome'], 0, 1))) ?></span><span><strong><?= e($usuario['nome']) ?></strong><small><?= e($usuario['email']) ?></small></span></div></td>
                    <td><span class="tag"><?= $usuario['perfil'] === 'admin' ? 'Administrador' : 'Usuário' ?></span></td>
                    <td><span class="status <?= e($usuario['status']) ?>"><?= e(ucfirst($usuario['status'])) ?></span></td>
                    <td><?= e(date('d/m/Y', strtotime($usuario['criado_em']))) ?></td>
                    <td><div class="row-actions">
                        <a class="btn tiny secondary" href="index.php?action=usuario-editar&id=<?= (int) $usuario['id'] ?>">Editar</a>
                        <form method="post" action="index.php?action=usuario-status" class="inline-form">
                            <input type="hidden" name="_csrf" value="<?= e(Csrf::token()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $usuario['id'] ?>">
                            <button class="btn tiny ghost" type="submit"><?= $usuario['status'] === 'ativo' ? 'Desativar' : 'Ativar' ?></button>
                        </form>
                        <form method="post" action="index.php?action=usuario-excluir" class="inline-form" onsubmit="return confirm('Tem certeza de que deseja excluir este usuário?')">
                            <input type="hidden" name="_csrf" value="<?= e(Csrf::token()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $usuario['id'] ?>">
                            <button class="btn tiny danger" type="submit">Excluir</button>
                        </form>
                    </div></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($pages > 1): ?>
        <nav class="pagination" aria-label="Paginação">
            <?php for ($p = 1; $p <= $pages; $p++): ?>
                <a class="<?= $p === $page ? 'current' : '' ?>" href="?action=usuarios&amp;q=<?= urlencode($term) ?>&amp;status=<?= urlencode($status) ?>&amp;page=<?= $p ?>"><?= $p ?></a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
