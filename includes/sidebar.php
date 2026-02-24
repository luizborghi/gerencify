<?php
$pathPrefix = isset($pathPrefix) ? $pathPrefix : '';
require_once __DIR__ . '/../controllers/AuthController.php';

$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
function isActivePage(string $page, string $currentPage): string {
    return $page === $currentPage ? 'active' : '';
}

// Definição de permissões para o menu
$isAdmin = AuthController::hasRole('admin');
$isGerente = AuthController::hasRole(['admin', 'gerente']);
$isEngenheiro = AuthController::hasRole(['admin', 'gerente', 'engenheiro']);
$isFiscal = AuthController::hasRole(['admin', 'gerente', 'engenheiro', 'fiscal']);
?>
<aside class="sidebar">
    <div class="logo-container">
        <div class="logo-symbol">G</div>
        <div class="logo-text">GERENCIFY</div>
    </div>

    <nav class="menu">
        <a href="<?php echo $pathPrefix; ?>dashboard.php" class="menu-item <?php echo isActivePage('dashboard.php', $currentPage); ?>">
            <span class="menu-icon">📊</span>
            Dashboard
        </a>
        
        <?php if ($isGerente): ?>
        <a href="<?php echo $pathPrefix; ?>financas.php" class="menu-item <?php echo isActivePage('financas.php', $currentPage); ?>">
            <span class="menu-icon">💰</span>
            Finanças
        </a>
        <?php endif; ?>

        <?php if ($isGerente): ?>
        <a href="<?php echo $pathPrefix; ?>clientes.php" class="menu-item <?php echo isActivePage('clientes.php', $currentPage); ?>">
            <span class="menu-icon">🏢</span>
            Clientes
        </a>
        <?php endif; ?>

        <a href="<?php echo $pathPrefix; ?>rdo_hub.php" class="menu-item <?php echo isActivePage('rdo_hub.php', $currentPage); ?>">
            <span class="menu-icon">📄</span>
            RDO
        </a>

        <a href="<?php echo $pathPrefix; ?>projetos.php" class="menu-item <?php echo isActivePage('projetos.php', $currentPage); ?>">
            <span class="menu-icon">📁</span>
            Obras
        </a>

        <?php if ($isAdmin): ?>
        <a href="<?php echo $pathPrefix; ?>usuarios.php" class="menu-item <?php echo isActivePage('usuarios.php', $currentPage); ?>">
            <span class="menu-icon">👥</span>
            Usuários
        </a>
        <?php endif; ?>

        <?php if ($isGerente): ?>
        <a href="<?php echo $pathPrefix; ?>relatorios.php" class="menu-item <?php echo isActivePage('relatorios.php', $currentPage); ?>">
            <span class="menu-icon">📈</span>
            Relatórios
        </a>
        <?php endif; ?>

        <div class="menu-section">Gestão</div>

        <?php if ($isGerente): ?>
        <a href="<?php echo $pathPrefix; ?>orcamentos.php" class="menu-item <?php echo isActivePage('orcamentos.php', $currentPage); ?>">
            <span class="menu-icon">📝</span>
            Orçamentos
        </a>
        <?php endif; ?>

        <a href="<?php echo $pathPrefix; ?>tarefas.php" class="menu-item <?php echo isActivePage('tarefas.php', $currentPage); ?>">
            <span class="menu-icon">📋</span>
            Tarefas
        </a>
        <a href="<?php echo $pathPrefix; ?>calendario.php" class="menu-item <?php echo isActivePage('calendario.php', $currentPage); ?>">
            <span class="menu-icon">📅</span>
            Calendário
        </a>
        <a href="<?php echo $pathPrefix; ?>documentos.php" class="menu-item <?php echo isActivePage('documentos.php', $currentPage); ?>">
            <span class="menu-icon">📄</span>
            Documentos
        </a>
        <a href="<?php echo $pathPrefix; ?>notificacoes.php" class="menu-item <?php echo isActivePage('notificacoes.php', $currentPage); ?>">
            <span class="menu-icon">🔔</span>
            Notificações
        </a>

        <?php if ($isAdmin): ?>
        <div class="menu-section">Configurações</div>

        <a href="<?php echo $pathPrefix; ?>integracoes.php" class="menu-item <?php echo isActivePage('integracoes.php', $currentPage); ?>">
            <span class="menu-icon">🔧</span>
            Integrações
        </a>
        <a href="<?php echo $pathPrefix; ?>configuracoes.php" class="menu-item <?php echo isActivePage('configuracoes.php', $currentPage); ?>">
            <span class="menu-icon">⚙️</span>
            Configurações
        </a>
        <?php endif; ?>

        <a href="../controllers/logout.php" class="menu-item">
            <span class="menu-icon">🚪</span>
            Sair
        </a>
    </nav>
</aside>
