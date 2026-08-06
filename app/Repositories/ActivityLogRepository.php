<?php

declare(strict_types=1);

namespace App\Repositories;

class ActivityLogRepository extends BaseRepository
{
    protected string $path = 'activity_logs';

    /**
     * Log an activity.
     */
    public function log(string $userId, string $userName, string $action, string $detail): void
    {
        $id = $this->firebase->generateId();
        $this->firebase->insert($this->path, [
            'log_id' => $id,
            'user_id' => $userId,
            'user_name' => $userName,
            'action' => $action,
            'detail' => $detail,
            'timestamp' => now()->toIso8601String(),
        ], $id);
    }

    /**
     * Get recent logs.
     */
    public function getRecent(int $limit = 50): array
    {
        $data = $this->getAll();
        uasort($data, function ($a, $b) {
            return strcmp($b['timestamp'] ?? '', $a['timestamp'] ?? '');
        });
        return array_slice($data, 0, $limit, true);
    }

    /**
     * Clear all logs.
     */
    public function clearAll(): void
    {
        $this->firebase->getReference($this->path)->remove();
    }
}
