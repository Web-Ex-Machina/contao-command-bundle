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

use Symfony\Component\Console\Command\Command;

/**
 * Builds the form fields of a command from its definition, and the console input
 * parameters from the submitted values.
 */
final readonly class CommandInputFactory
{
    /**
     * @return list<array{type: 'argument'|'option', name: string, description: string, required: bool, flag: bool, multiple: bool, default: string}>
     */
    public function getFields(Command $command): array
    {
        $definition = $command->getNativeDefinition();
        $fields = [];

        foreach ($definition->getArguments() as $argument) {
            $fields[] = [
                'type' => 'argument',
                'name' => $argument->getName(),
                'description' => $argument->getDescription(),
                'required' => $argument->isRequired(),
                'flag' => false,
                'multiple' => $argument->isArray(),
                'default' => $this->stringify($argument->getDefault()),
            ];
        }

        foreach ($definition->getOptions() as $option) {
            $fields[] = [
                'type' => 'option',
                'name' => $option->getName(),
                'description' => $option->getDescription(),
                'required' => false,
                'flag' => ! $option->acceptValue(),
                'multiple' => $option->isArray(),
                'default' => $option->acceptValue() ? $this->stringify($option->getDefault()) : '',
            ];
        }

        return $fields;
    }

    /**
     * @param array<mixed> $arguments Submitted argument values, by name
     * @param array<mixed> $options   Submitted option values, by name
     *
     * @return array<string, mixed> Parameters for an ArrayInput
     */
    public function buildParameters(Command $command, array $arguments, array $options): array
    {
        $definition = $command->getNativeDefinition();
        $parameters = ['command' => $command->getName()];

        foreach ($definition->getArguments() as $argument) {
            $value = trim($this->stringify($arguments[$argument->getName()] ?? ''));

            if ($value === '') {
                continue;
            }

            $parameters[$argument->getName()] = $argument->isArray() ? $this->split($value) : $value;
        }

        foreach ($definition->getOptions() as $option) {
            $raw = $options[$option->getName()] ?? null;

            if (! $option->acceptValue()) {
                if ($raw) {
                    $parameters['--' . $option->getName()] = true;
                }

                continue;
            }

            $value = trim($this->stringify($raw));

            if ($value === '') {
                continue;
            }

            $parameters['--' . $option->getName()] = $option->isArray() ? $this->split($value) : $value;
        }

        return $parameters;
    }

    /**
     * @return list<string>
     */
    private function split(string $value): array
    {
        return preg_split('/\s+/', $value, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    }

    private function stringify(mixed $default): string
    {
        if (\is_array($default)) {
            return implode(' ', array_map($this->stringify(...), $default));
        }

        if (\is_scalar($default) && ! \is_bool($default)) {
            return (string) $default;
        }

        return '';
    }
}
