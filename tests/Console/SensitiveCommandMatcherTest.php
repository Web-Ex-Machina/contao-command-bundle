<?php

declare(strict_types=1);

/*
 * Command Bundle for Contao 5 Open Source CMS
 * Copyright (c) 2025-2026 Web ex Machina
 *
 * @category ContaoBundle
 * @package  Web-Ex-Machina/contao-command-bundle
 * @author   Web ex Machina <contact@webexmachina.fr>
 * @link     https://github.com/Web-Ex-Machina/contao-command-bundle/
 */

namespace WEM\CommandBundle\Tests\Console;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use WEM\CommandBundle\Console\SensitiveCommandMatcher;

class SensitiveCommandMatcherTest extends TestCase
{
    #[DataProvider('commandProvider')]
    public function testIsSensitive(string $name, bool $expected): void
    {
        $this->assertSame($expected, (new SensitiveCommandMatcher())->isSensitive($name));
    }

    /**
     * @return iterable<array{string, bool}>
     */
    public static function commandProvider(): iterable
    {
        yield ['contao:backup:restore', true];
        yield ['contao:migrate', true];
        yield ['contao:user:password', true];
        yield ['contao:user:create', true];
        yield ['doctrine:database:drop', true];
        yield ['doctrine:schema:update', true];
        yield ['dbal:run-sql', true];
        yield ['messenger:failed:remove', true];
        yield ['about', false];
        yield ['cache:clear', false];
        yield ['contao:symlinks', false];
        yield ['contao:user:list', false];
        yield ['debug:router', false];
    }
}
