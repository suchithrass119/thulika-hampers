<?php

namespace App\Modules\Catalog\Enums;

enum CollectionType: string
{
    case Curated = 'curated';
    case Seasonal = 'seasonal';
    case Editorial = 'editorial';
}
