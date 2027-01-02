<?php

namespace App\Modules\Content\Homepage;

use App\Modules\Catalog\ViewModels\OccasionCard;
use App\Modules\Catalog\ViewModels\ProductCard;

/**
 * Read-only homepage data. Views never receive raw product arrays or models.
 */
final readonly class HomepageContent
{
    /**
     * @param  list<OccasionCard>  $occasions
     * @param  list<ProductCard>  $featured
     * @param  list<ProductCard>  $bestsellers
     * @param  list<OccasionCard>  $collections
     * @param  list<array{title: string, text: string}>  $reasons
     * @param  list<array{name: string, note: string}>  $hamperSteps
     * @param  list<array{image: string, alt: string}>  $gallery
     */
    public function __construct(
        public string $announcement,
        public string $title,
        public string $description,
        public array $occasions,
        public array $featured,
        public array $bestsellers,
        public array $collections,
        public array $reasons,
        public array $hamperSteps,
        public array $gallery,
        public bool $sampleData,
    ) {}
}
