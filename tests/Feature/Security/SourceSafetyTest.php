<?php

namespace Tests\Feature\Security;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;
use Tests\TestCase;

/**
 * A tripwire for risky constructs in our own code. It does not replace review.
 * Any future exception must be reviewed and recorded in docs/SECURITY-FINDINGS.md.
 */
class SourceSafetyTest extends TestCase
{
    #[DataProvider('patterns')]
    public function test_risky_construct_is_absent(string $pattern): void
    {
        $files = Finder::create()->files()
            ->in([base_path('app'), base_path('config'), base_path('database'), base_path('resources')])
            ->name(['*.php', '*.js'])
            ->contains($pattern);

        $found = array_map(
            fn (SplFileInfo $file): string => $file->getPathname(),
            iterator_to_array($files, false),
        );

        $this->assertSame([], $found);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function patterns(): array
    {
        return [
            'unescaped Blade output' => ['/\{!!/'],
            'raw SQL' => ['/DB::(raw|statement|unprepared|select|insert|update|delete)\(|->(where|orWhere|select|orderBy|groupBy|having|from)Raw\(/'],
            'unguarded models' => ['/\$guarded\s*=\s*\[\s*\]|::unguard\(|forceFill\(|forceCreate\(/'],
            'all request input passed on' => ['/(create|update|fill|insert)\(\s*(\$request->all\(\)|request\(\)->all\(\))/'],
            'command or code execution' => ['/\b(eval|shell_exec|passthru|system|proc_open|popen)\s*\(|(?<![>:\w])exec\s*\(/'],
            'PHP object deserialization' => ['/\bunserialize\s*\(/'],
            'unsafe DOM writes' => ['/\.(innerHTML|outerHTML)\s*=|insertAdjacentHTML|document\.write|new Function\(|x-html/'],
            'TLS verification disabled' => ['/withoutVerifying\(|CURLOPT_SSL_VERIFYPEER\s*=>\s*(false|0)/'],
            'world-writable permissions' => ['/\b0?777\b/'],
        ];
    }
}
