<?php
$pageTitle = 'Visão geral';
$active = 'dashboard';
require __DIR__ . '/layout/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">PORTFÓLIO BACK-END · PHP + MYSQL</p><h1>Visão geral</h1><p class="muted">Acompanhe os indicadores e as atividades do sistema.</p></div>
    <a class="btn primary" href="index.php?action=usuario-novo">＋ Novo usuário</a>
</section>
<section class="stats-grid">
    <article class="stat-card"><span>Total de usuários</span><strong><?= $stats['total'] ?></strong><small>Registros no sistema</small><i>♙</i></article>
    <article class="stat-card"><span>Usuários ativos</span><strong><?= $stats['ativos'] ?></strong><small>Com acesso habilitado</small><i>✓</i></article>
    <article class="stat-card"><span>Usuários inativos</span><strong><?= $stats['inativos'] ?></strong><small>Com acesso desabilitado</small><i>◷</i></article>
    <article class="stat-card"><span>Novos cadastros</span><strong><?= $stats['recentes'] ?></strong><small>Últimos 30 dias</small><i>↗</i></article>
</section>
<section class="panel">
    <div class="panel-heading"><div><h2>Atividades recentes</h2><p class="muted small">Histórico das ações realizadas no painel.</p></div><a class="text-link" href="index.php?action=usuarios">Gerenciar usuários →</a></div>
    <?php if (!$logs): ?>
        <div class="empty-state">Ainda não há atividades registradas.</div>
    <?php else: ?>
        <div class="activity-list">
        <?php foreach ($logs as $log): ?>
            <div class="activity-row"><span class="activity-dot"></span><div><strong><?= e($log['descricao']) ?></strong><small><?= e($log['admin_nome'] ?? 'Administrador removido') ?> · <?= e(date('d/m/Y H:i', strtotime($log['criado_em']))) ?></small></div><span class="tag"><?= e(ucfirst($log['acao'])) ?></span></div>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/layout/footer.php'; ?>
