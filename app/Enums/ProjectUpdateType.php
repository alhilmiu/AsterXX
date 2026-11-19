<?php

namespace App\Enums;

enum ProjectUpdateType: string
{
    case Progress = 'progress';
    case Status = 'status';
    case Override = 'override';
    case System = 'system';

    public function label(): string
    {
        return match($this) {
            self::Progress => 'Update Progress',
            self::Status => 'Perubahan Status',
            self::Override => 'Override Manual',
            self::System => 'Sistem',
        };
    }
}
