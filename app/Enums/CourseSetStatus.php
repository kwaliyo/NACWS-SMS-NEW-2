<?php

namespace App\Enums;

enum CourseSetStatus: string
{
    case Planned = 'planned';
    case Active = 'active';
    case Completed = 'completed';
    case Archived = 'archived';
}
