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

use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;
use WEM\CommandBundle\Console\CommandInputFactory;

class CommandInputFactoryTest extends TestCase
{
    public function testGetFields(): void
    {
        $fields = (new CommandInputFactory())->getFields($this->createCommand());

        $this->assertSame(['path', 'tags', 'method', 'host', 'force'], array_column($fields, 'name'));
        $this->assertTrue($fields[0]['required']);
        $this->assertTrue($fields[1]['multiple']);
        $this->assertSame('GET', $fields[2]['default']);
        $this->assertFalse($fields[2]['flag']);
        $this->assertTrue($fields[4]['flag']);
    }

    public function testBuildParameters(): void
    {
        $parameters = (new CommandInputFactory())->buildParameters(
            $this->createCommand(),
            ['path' => ' /contao ', 'tags' => 'a  b c', 'unknown' => 'x'],
            ['method' => 'POST', 'host' => '', 'force' => '1'],
        );

        $this->assertSame(
            [
                'command' => 'router:match',
                'path' => '/contao',
                'tags' => ['a', 'b', 'c'],
                '--method' => 'POST',
                '--force' => true,
            ],
            $parameters,
        );
    }

    public function testBuildParametersSkipsEmptyValues(): void
    {
        $parameters = (new CommandInputFactory())->buildParameters($this->createCommand(), [], ['force' => '']);

        $this->assertSame(['command' => 'router:match'], $parameters);
    }

    private function createCommand(): Command
    {
        return (new Command('router:match'))
            ->addArgument('path', InputArgument::REQUIRED, 'Path')
            ->addArgument('tags', InputArgument::IS_ARRAY | InputArgument::OPTIONAL, 'Tags')
            ->addOption('method', null, InputOption::VALUE_REQUIRED, 'Method', 'GET')
            ->addOption('host', null, InputOption::VALUE_REQUIRED, 'Host')
            ->addOption('force', null, InputOption::VALUE_NONE, 'Force')
        ;
    }
}
