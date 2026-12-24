<?php

declare(strict_types=1);

namespace GrommasDietz\KirbyLocale\Tests\Integration;

use PHPUnit\Framework\TestCase;

final class AutoloadTest extends TestCase
{
    /** A release has no vendor folder and no autoloader of Composer. */
    public function testBootsFromTheFilesOfARelease(): void
    {
        $root = dirname(__DIR__, 2);
        if (!is_file($root . '/playground/vendor/autoload.php')) {
            self::markTestSkipped('The playground dependencies are not installed.');
        }

        $process = proc_open([PHP_BINARY, dirname(__DIR__) . '/Fixtures/release-probe.php'], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
        self::assertIsResource($process);
        $output = (string) stream_get_contents($pipes[1]) . (string) stream_get_contents($pipes[2]);
        proc_close($process);

        self::assertSame('183 options', trim($output));
    }
}
