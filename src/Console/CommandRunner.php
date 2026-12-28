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

namespace WEM\CommandBundle\Console;

use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Application as ConsoleApplication;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\HttpKernel\KernelInterface;

/**
 * Lists the console commands of the installation and runs them.
 */
class CommandRunner
{
    private ?ConsoleApplication $application = null;

    public function __construct(private readonly KernelInterface $kernel) {}

    /**
     * Visible commands grouped by namespace ('' for commands without one), sorted by name.
     *
     * @return array<array-key, array<string, Command>>
     */
    public function getCommandsByNamespace(): array
    {
        $groups = [];

        foreach ($this->getApplication()->all() as $name => $command) {
            if ($command->isHidden() || $name !== $command->getName()) {
                continue;
            }

            $namespace = str_contains($name, ':') ? strstr($name, ':', true) : '';
            $groups[$namespace][$name] = $command;
        }

        ksort($groups);

        foreach ($groups as &$commands) {
            ksort($commands);
        }

        return $groups;
    }

    public function find(string $name): ?Command
    {
        $application = $this->getApplication();

        if (! $application->has($name)) {
            return null;
        }

        $command = $application->get($name);

        return $command->isHidden() ? null : $command;
    }

    /**
     * @param array<string, mixed> $parameters
     *
     * @return array{exitCode: int, output: string}
     */
    public function run(array $parameters): array
    {
        $input = new ArrayInput($parameters);
        $input->setInteractive(false);

        $output = new BufferedOutput(OutputInterface::VERBOSITY_NORMAL, true);

        set_time_limit(300);

        $exitCode = $this->getApplication()->run($input, $output);

        return [
            'exitCode' => $exitCode,
            'output' => $output->fetch(),
        ];
    }

    protected function createApplication(): ConsoleApplication
    {
        return new Application($this->kernel);
    }

    private function getApplication(): ConsoleApplication
    {
        if (! $this->application instanceof ConsoleApplication) {
            $this->application = $this->createApplication();
            $this->application->setAutoExit(false);
            $this->application->setCatchExceptions(true);
        }

        return $this->application;
    }
}
