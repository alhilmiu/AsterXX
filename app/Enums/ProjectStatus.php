<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case Pending = 'pending';
    case Planning = 'planning';
    case Design = 'design';
    case Development = 'development';
    case Revision = 'revision';
    case TestingQa = 'testing_qa';
    case Active = 'active';
    case OnHold = 'on_hold';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::Pending => 'Pending',
            self::Planning => 'Planning',
            self::Design => 'Design',
            self::Development => 'Development',
            self::Revision => 'Revision',
            self::TestingQa => 'Testing & QA',
            self::Active => 'Aktif Dikerjakan',
            self::OnHold => 'On Hold',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Pending => 'yellow',
            self::Planning, self::Design => 'blue',
            self::Development, self::Active => 'green',
            self::Revision, self::TestingQa => 'purple',
            self::OnHold => 'orange',
            self::Completed => 'emerald',
            self::Cancelled => 'red',
        };
    }
}
