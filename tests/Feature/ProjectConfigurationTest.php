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

        $testing = (string) file_get_contents(base_path('.env.testing.example'));
        $this->assertMatchesRegularExpression('/^APP_KEY=$/m', $testing);
        $this->assertMatchesRegularExpression('/^DB_DATABASE=thulika_test$/m', $testing);
        $this->assertMatchesRegularExpression('/^DB_USERNAME=thulika_test$/m', $testing);
        $this->assertMatchesRegularExpression('/^DB_PASSWORD=$/m', $testing);
    }

    public function test_environment_file_is_ignored_by_git(): void
    {
        $ignored = file(base_path('.gitignore'), FILE_IGNORE_NEW_LINES) ?: [];

        $this->assertContains('.env', $ignored);
        $this->assertContains('.env.testing', $ignored);
        $this->assertContains('/deploy', $ignored);
        $this->assertContains('/vendor', $ignored);
        $this->assertContains('/node_modules', $ignored);
        $this->assertContains('*.sql', $ignored);
    }

    public function test_local_url_template_uses_the_apache_hostname(): void
    {
        $template = (string) file_get_contents(base_path('.env.example'));

        $this->assertMatchesRegularExpression('/^APP_URL=http:\/\/thulika\.localhost$/m', $template);
    }

    public function test_portable_setup_and_apache_templates_exist(): void
    {
        foreach ([
            'setup.sh',
            'setup.ps1',
            'setup.bat',
            '.env.testing.example',
            'scripts/export-static-demo.php',
            'scripts/scan-static-demo.php',
            'scripts/deploy-infinityfree.php',
            'scripts/deploy-infinityfree.sh',
            'scripts/deploy-infinityfree.ps1',
            'scripts/verify-infinityfree-demo.php',
            'scripts/apache/thulika.localhost.ubuntu.conf',
            'scripts/apache/thulika-deny-default.ubuntu.conf',
            'scripts/apache/thulika.localhost.xampp.conf',
            'scripts/apache/thulika.localhost.laragon.conf',
        ] as $file) {
            $this->assertFileExists(base_path($file), $file);
        }

        $ubuntu = (string) file_get_contents(base_path('scripts/apache/thulika.localhost.ubuntu.conf'));
        $this->assertStringContainsString('ServerName thulika.localhost', $ubuntu);
        $this->assertStringContainsString('PROJECT_ROOT/public', $ubuntu);
        $this->assertStringContainsString('Require local', $ubuntu);
        $this->assertStringContainsString('AllowOverride None', $ubuntu);
        $this->assertStringNotContainsString('AllowOverride All', $ubuntu);
        $this->assertStringNotContainsString('/var/www/html/thulika', $ubuntu);

        $deny = (string) file_get_contents(base_path('scripts/apache/thulika-deny-default.ubuntu.conf'));
        $this->assertStringContainsString('Require all denied', $deny);
        $this->assertStringContainsString('PROJECT_ROOT', $deny);
    }

    public function test_application_source_has_no_machine_paths(): void
    {
        $script = base_path('scripts/check-portability.php');
        $this->assertFileExists($script);

        $output = [];
        $status = 0;
        exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg($script), $output, $status);

        $this->assertSame(0, $status, implode("\n", $output));
    }
}
