// assets/js/orcamento_script.js - Scripts do Sistema de Orçamentos

document.addEventListener('DOMContentLoaded', function() {
    
    // Exibir mensagens de sucesso/erro via URL
    const urlParams = new URLSearchParams(window.location.search);
    const msg = urlParams.get('msg');
    const erro = urlParams.get('erro');
    
    if (msg) {
        showNotification(getMessageText(msg), 'success');
    }
    
    if (erro) {
        showNotification(getErrorText(erro), 'error');
    }
    
    // Auto-hide de notificações
    setTimeout(function() {
        const notifications = document.querySelectorAll('.notification');
        notifications.forEach(notif => {
            notif.style.opacity = '0';
            setTimeout(() => notif.remove(), 300);
        });
    }, 5000);
    
});

// Função para exibir notificações
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <span>${message}</span>
        <button onclick="this.parentElement.remove()" style="background: none; border: none; color: white; font-size: 20px; cursor: pointer; padding: 0 10px;">&times;</button>
    `;
    
    // Estilos inline para a notificação
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 4px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        z-index: 9999;
        min-width: 300px;
        animation: slideIn 0.3s ease;
    `;
    
    if (type === 'success') {
        notification.style.background = '#28a745';
        notification.style.color = 'white';
    } else if (type === 'error') {
        notification.style.background = '#dc3545';
        notification.style.color = 'white';
    }
    
    document.body.appendChild(notification);
}

// Mensagens de sucesso
function getMessageText(msg) {
    const messages = {
        'criado': '✓ Orçamento criado com sucesso!',
        'atualizado': '✓ Orçamento atualizado com sucesso!',
        'deletado': '✓ Orçamento excluído com sucesso!'
    };
    return messages[msg] || 'Operação realizada com sucesso!';
}

// Mensagens de erro
function getErrorText(erro) {
    const errors = {
        'nao_encontrado': '✗ Orçamento não encontrado!',
        'delete_falhou': '✗ Erro ao excluir orçamento!',
        'sem_permissao': '✗ Você não tem permissão para esta ação!'
    };
    return errors[erro] || 'Ocorreu um erro na operação!';
}

// Formatar moeda em tempo real
function formatCurrency(input) {
    let value = input.value.replace(/\D/g, '');
    if (value === '') {
        input.value = '';
        return;
    }
    value = (value / 100).toFixed(2);
    value = value.replace('.', ',');
    value = value.replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');
    input.value = value;
}
