<?php
// Helper para criar notificações automaticamente
class NotificationHelper {
    private static $db = null;

    public static function init($database) {
        self::$db = $database;
    }

    public static function create($type, $title, $message, $userId = null) {
        if (!self::$db) {
            return false;
        }

        require_once __DIR__ . '/../models/Notification.php';
        $notificationModel = new Notification(self::$db);
        
        return $notificationModel->create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message
        ]);
    }

    // Notificações automáticas para eventos do sistema
    public static function projectCreated($projectName, $userId = null) {
        return self::create('info', 'Novo projeto criado', "O projeto \"{$projectName}\" foi adicionado.", $userId);
    }

    public static function projectDeadlineApproaching($projectName, $daysLeft, $userId = null) {
        return self::create('warning', 'Prazo se aproximando', "O projeto \"{$projectName}\" vence em {$daysLeft} dias.", $userId);
    }

    public static function projectCompleted($projectName, $userId = null) {
        return self::create('success', 'Projeto concluído', "O projeto \"{$projectName}\" foi marcado como concluído.", $userId);
    }

    public static function taskAssigned($taskTitle, $userId) {
        return self::create('info', 'Nova tarefa atribuída', "Uma nova tarefa \"{$taskTitle}\" foi atribuída a você.", $userId);
    }

    public static function financeRecordCreated($amount, $type, $userId = null) {
        $tipoLabel = $type === 'receita' ? 'Receita' : 'Despesa';
        return self::create('info', "{$tipoLabel} registrada", "Uma {$tipoLabel} de R$ " . number_format($amount, 2, ',', '.') . " foi registrada.", $userId);
    }
}
?>
