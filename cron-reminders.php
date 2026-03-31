<?php
/**
 * Cron script - run daily via Task Scheduler or cron
 * Sends 10d, 14d reminders (per-order) and weekly new products (if 7+ days)
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/reminders.php';

$db = getDB();
function cronShouldRun($db, $type, $days) {
    try {
        $stmt = $db->prepare('SELECT last_run_at FROM email_schedule WHERE schedule_type = ?');
        $stmt->execute([$type]);
        $row = $stmt->fetch();
        if (!$row || empty($row['last_run_at'])) return true;
        return (time() - strtotime($row['last_run_at'])) >= ($days * 86400);
    } catch (Exception $e) { return true; }
}

// 10-day: sends to orders that need it (checks per-order last_reminder_10d_at)
runReminder10Days(false);

// 14-day: same
runReminder14Days(false);

// Weekly: only if 7+ days since last batch
if (cronShouldRun($db, 'weekly_new_products', 7)) {
    runWeeklyNewProducts(false);
}
