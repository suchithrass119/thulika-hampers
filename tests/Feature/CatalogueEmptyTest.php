<?php

namespace Tests\Feature;

use Tests\TestCase;

class CatalogueEmptyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_empty_homepage_and_shop_show_empty_states(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('No occasions yet')
            ->assertSee('No featured hampers')
            ->assertSee('No bestsellers')
            ->assertSee('No collections yet')
            ->assertDontSee('The Midnight Keepsake');

        $this->get(route('shop.index'))
            ->assertOk()
            ->assertSee('No gifts match');
    }
}
