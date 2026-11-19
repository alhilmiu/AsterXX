<?php

namespace App\Enums;

enum TaskStatus: string
{
    case Todo = 'todo';
    case InProgress = 'in_progress';
    case Review = 'review';
    case Done = 'done';

    public function label(): string
    {
        return match($this) {
            self::Todo => 'Belum Dikerjakan',
            self::InProgress => 'Sedang Dikerjakan',
            self::Review => 'Sedang Review',
            self::Done => 'Selesai',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Todo => 'gray',
            self::InProgress => 'blue',
            self::Review => 'yellow',
            self::Done => 'green',
        };
    }
}
