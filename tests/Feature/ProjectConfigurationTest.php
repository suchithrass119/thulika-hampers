<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProjectConfigurationTest extends TestCase
{
    public function test_composer_resolves_for_the_agreed_php_version(): void
    {
        foreach (['composer.json' => 'config.platform.php', 'composer.lock' => 'platform-overrides.php'] as $file => $key) {
            $json = json_decode((string) file_get_contents(base_path($file)), true, flags: JSON_THROW_ON_ERROR);

            $this->assertSame('8.2.37', data_get($json, $key), $file);
        }
    }

    public function test_environment_template_contains_no_secrets(): void
    {
        $template = (string) file_get_contents(base_path('.env.example'));

        $this->assertMatchesRegularExpression('/^APP_KEY=$/m', $template);
        $this->assertMatchesRegularExpression('/^DB_PASSWORD=$/m', $template);
        $this->assertMatchesRegularExpression('/^MAIL_PASSWORD=null$/m', $template);
    }

    public function test_environment_file_is_ignored_by_git(): void
    {
        $ignored = file(base_path('.gitignore'), FILE_IGNORE_NEW_LINES) ?: [];

        $this->assertContains('.env', $ignored);
        $this->assertContains('/vendor', $ignored);
        $this->assertContains('/node_modules', $ignored);
    }
}
