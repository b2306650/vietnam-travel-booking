<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/ScheduleCancellationService.php';

try {
    $db = Database::getInstance()->getConnection();
    $cancelledSchedules = ScheduleCancellationService::cancelUnderfilledDueSchedules($db);

    if ($cancelledSchedules) {
        echo 'Cancelled schedules: ' . implode(', ', $cancelledSchedules) . PHP_EOL;
    } else {
        echo 'No underfilled schedules due for cancellation.' . PHP_EOL;
    }
} catch (Throwable $e) {
    fwrite(STDERR, 'Automatic schedule cancellation failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
