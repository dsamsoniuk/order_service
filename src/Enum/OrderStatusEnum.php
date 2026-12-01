<?php

namespace App\Enum;

enum OrderStatusEnum : string {
    case InProcessing = 'In progress';
    case Delivering = 'Delivering';
    case Done = 'Done';
}