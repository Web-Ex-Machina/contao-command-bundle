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

/**
 * Tells which commands must be confirmed before they run (restore, migrate,
 * password, destructive database operations...).
 */
final readonly class SensitiveCommandMatcher
{
    private const WORDS = [
        'restore',
        'migrate',
        'migrations',
        'password',
        'drop',
        'delete',
        'remove',
        'purge',
        'run-sql',
        'query',
    ];

    private const COMMANDS = [
        'contao:user:create',
        'doctrine:schema:update',
    ];

    public function isSensitive(string $commandName): bool
    {
        if (\in_array($commandName, self::COMMANDS, true)) {
            return true;
        }

        foreach (explode(':', $commandName) as $segment) {
            if (\in_array($segment, self::WORDS, true)) {
                return true;
            }
        }

        return false;
    }
}
