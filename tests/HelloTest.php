<?php

declare(strict_types=1);

namespace LibraryPhpComposer\Tests;

use PHPUnit\Framework\TestCase;
use LibraryPhpComposer\Hello;

final class HelloTest extends TestCase
{
    public function testDefault(): void
    {
        $this->assertSame('hello, world', Hello::greet());
    }

    public function testName(): void
    {
        $this->assertSame('hello, ana', Hello::greet('ana'));
    }
}
