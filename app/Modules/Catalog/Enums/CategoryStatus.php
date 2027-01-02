<?php

namespace App\Modules\Catalog\Enums;

enum CategoryStatus: string
{
    case Active = 'active';
    case Disabled = 'disabled';
    case Archived = 'archived';
}
