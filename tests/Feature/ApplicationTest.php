<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApplicationTest extends TestCase
{
    public function test_home_page_shows_the_brand(): void
    {
        $this->withoutVite();
        config(['app.name' => 'Thulika Hampers']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Thulika Hampers')
            ->assertSee('Thoughtfully Curated. Beautifully Gifted.');
    }

    public function test_health_check_responds(): void
    {
        $this->get('/up')->assertOk();
    }

    public function test_unknown_page_returns_not_found(): void
    {
        $this->get('/no-such-page')->assertNotFound();
    }

    public function test_tests_use_the_separate_test_database(): void
    {
        $this->assertSame('mysql', config('database.default'));
        $this->assertSame('thulika_test', config('database.connections.mysql.database'));
    }
}
