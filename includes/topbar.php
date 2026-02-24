<div class="topbar">
    <div class="breadcrumb">
        <?php if (isset($breadcrumbs)): ?>
            <?php foreach ($breadcrumbs as $index => $crumb): ?>
                <?php if ($index > 0): ?>
                    <span>›</span>
                <?php endif; ?>
                <?php if (isset($crumb['url'])): ?>
                    <a href="<?= $crumb['url'] ?>"><?= $crumb['label'] ?></a>
                <?php else: ?>
                    <span class="<?= $index === count($breadcrumbs) - 1 ? 'breadcrumb-current' : '' ?>"><?= $crumb['label'] ?></span>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php else: ?>
            <span>Início</span>
        <?php endif; ?>
    </div>

    <div class="topbar-actions">
        <div class="search-box">
            <form action="<?= $pathPrefix ?? '' ?>busca.php" method="GET">
                <span class="search-icon">🔍</span>
                <input type="text" name="q" placeholder="Buscar projetos, clientes, tarefas..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
            </form>
        </div>
        
        <?php if (!isset($_SESSION['notifications_enabled']) || $_SESSION['notifications_enabled']): ?>
            <div class="dropdown">
                <button class="icon-btn dropdown-toggle" title="Notificações">
                    🔔
                    <span class="notification-badge">3</span>
                </button>
                <div class="dropdown-menu notification-menu">
                    <div class="dropdown-header">Notificações</div>
                    <div class="dropdown-item unread">
                        <div class="item-icon">🏗️</div>
                        <div class="item-content">
                            <p>Nova obra "Residencial Bela Vista" criada.</p>
                            <span>Há 5 min</span>
                        </div>
                    </div>
                    <div class="dropdown-item unread">
                        <div class="item-icon">💰</div>
                        <div class="item-content">
                            <p>Pagamento da Obra R2501 recebido.</p>
                            <span>Há 2 horas</span>
                        </div>
                    </div>
                    <div class="dropdown-item">
                        <div class="item-icon">📄</div>
                        <div class="item-content">
                            <p>RDO de ontem foi aprovado.</p>
                            <span>Ontem</span>
                        </div>
                    </div>
                    <div class="dropdown-footer">
                        <a href="#">Ver todas as notificações</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <button class="icon-btn" title="Ajuda" onclick="window.open('https://ajuda.gerencify.com', '_blank')">❓</button>
        
        <div class="dropdown">
            <div class="user-avatar dropdown-toggle" title="Perfil">
                <?php echo $_SESSION['user_avatar']; ?>
            </div>
            <div class="dropdown-menu user-menu">
                <div class="user-menu-header">
                    <div class="user-menu-avatar"><?php echo $_SESSION['user_avatar']; ?></div>
                    <div class="user-menu-info">
                        <strong><?php echo $_SESSION['user_name']; ?></strong>
                        <span><?php echo ucfirst($_SESSION['user_role'] ?? 'Colaborador'); ?></span>
                    </div>
                </div>
                <div class="dropdown-divider"></div>
                <a href="<?= $pathPrefix ?? '' ?>perfil.php" class="dropdown-item">
                    <span class="item-icon">👤</span> Meu Perfil
                </a>
                <a href="<?= $pathPrefix ?? '' ?>configuracoes.php" class="dropdown-item">
                    <span class="item-icon">⚙️</span> Configurações
                </a>
                <div class="dropdown-divider"></div>
                <a href="<?= $pathPrefix ?? '' ?>logout.php" class="dropdown-item logout">
                    <span class="item-icon">🚪</span> Sair
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Lógica para abrir/fechar dropdowns
    const toggles = document.querySelectorAll('.dropdown-toggle');
    
    toggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.stopPropagation();
            const parent = this.closest('.dropdown');
            const menu = parent.querySelector('.dropdown-menu');
            
            // Fecha outros dropdowns abertos
            document.querySelectorAll('.dropdown-menu.show').forEach(openMenu => {
                if (openMenu !== menu) openMenu.classList.remove('show');
            });
            
            menu.classList.toggle('show');
        });
    });

    // Fecha dropdown ao clicar fora
    document.addEventListener('click', function() {
        document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
            menu.classList.remove('show');
        });
    });
});
</script>
