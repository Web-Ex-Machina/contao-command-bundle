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
use Symfony\Component\Console\Application;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\HttpKernel\KernelInterface;
use WEM\CommandBundle\Console\CommandRunner;

class CommandRunnerTest extends TestCase
{
    public function testGetCommandsByNamespace(): void
    {
        $groups = $this->createRunner()->getCommandsByNamespace();

        $this->assertSame(['', 'contao', 'debug'], array_keys($groups));
        $this->assertSame(['contao:migrate', 'contao:symlinks'], array_keys($groups['contao']));
        $this->assertArrayNotHasKey('_complete', $groups['']);
        $this->assertArrayNotHasKey('contao:secret', $groups['contao']);
    }

    public function testFind(): void
    {
        $runner = $this->createRunner();

        $this->assertInstanceOf(Command::class, $runner->find('debug:router'));
        $this->assertNull($runner->find('debug:rou'));
        $this->assertNull($runner->find('contao:secret'));
        $this->assertNull($runner->find('nope'));
    }

    public function testRun(): void
    {
        $result = $this->createRunner()->run(['command' => 'debug:router', 'name' => 'home']);

        $this->assertSame(0, $result['exitCode']);
        $this->assertStringContainsString('route home', $result['output']);
    }

    public function testRunReportsErrors(): void
    {
        $result = $this->createRunner()->run(['command' => 'debug:router', '--unknown' => true]);

        $this->assertNotSame(0, $result['exitCode']);
        $this->assertStringContainsString('--unknown', $result['output']);
    }

    private function createRunner(): CommandRunner
    {
        $application = new Application();
        $application->addCommands([
            new Command('contao:symlinks'),
            new Command('contao:migrate'),
            (new Command('contao:secret'))->setHidden(),
            new class('debug:router') extends Command {
                protected function configure(): void
                {
                    $this->addArgument('name', InputArgument::OPTIONAL);
                }

                protected function execute(InputInterface $input, OutputInterface $output): int
                {
                    $output->writeln('route ' . (\is_string($name = $input->getArgument('name')) ? $name : ''));

                    return self::SUCCESS;
                }
            },
        ]);

        return new class($this->createMock(KernelInterface::class), $application) extends CommandRunner {
            public function __construct(KernelInterface $kernel, private readonly Application $testApplication)
            {
                parent::__construct($kernel);
            }

            protected function createApplication(): Application
            {
                return $this->testApplication;
            }
        };
    }
}
