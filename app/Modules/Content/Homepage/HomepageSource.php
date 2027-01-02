<?php

namespace App\Modules\Content\Homepage;

interface HomepageSource
{
    public function content(): HomepageContent;
}
