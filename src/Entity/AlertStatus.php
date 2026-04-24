<?php

declare(strict_types=1);

namespace App\Entity;

enum AlertStatus: string
{
    case Pending = 'pending';
    case Assigned = 'assigned';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';
    case Rejected = 'rejected';
    case Escalated = 'escalated';

    public function label(): string
    {
        return match($this) {
            self::Pending => 'En attente',
            self::Assigned => 'Assignée',
            self::InProgress => 'En cours',
            self::Resolved => 'Résolue',
            self::Rejected => 'Rejetée',
            self::Escalated => 'Escaladée',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Pending => '#F59E0B',
            self::Assigned => '#3B82F6',
            self::InProgress => '#8B5CF6',
            self::Resolved => '#10B981',
            self::Rejected => '#EF4444',
            self::Escalated => '#DC2626',
        };
    }
}
