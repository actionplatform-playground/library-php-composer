<?php

declare(strict_types=1);

namespace LibraryPhpComposer\Tests;

use PHPUnit\Framework\TestCase;
use LibraryPhpComposer\Version;

final class VersionTest extends TestCase
{
    public function testVersionMatchesLastVersion(): void
    {
        $expected = trim((string) file_get_contents(__DIR__ . '/../LAST_VERSION'));
        $this->assertSame($expected, Version::VERSION);
    }
}
