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

namespace WEM\CommandBundle\Controller;

use Contao\CoreBundle\Controller\AbstractBackendController;
use SensioLabs\AnsiConverter\AnsiToHtmlConverter;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;
use WEM\CommandBundle\Console\CommandInputFactory;
use WEM\CommandBundle\Console\CommandRunner;
use WEM\CommandBundle\Console\SensitiveCommandMatcher;

/**
 * Commands are picked with a GET request and run with a POST request, so the
 * Contao request token listener checks the CSRF token before anything runs.
 */
#[IsGranted('ROLE_ADMIN', message: 'Access restricted to administrators.')]
class BackendCommandController extends AbstractBackendController
{
    public function __construct(
        private readonly CommandRunner $runner,
        private readonly CommandInputFactory $inputFactory,
        private readonly SensitiveCommandMatcher $sensitiveMatcher,
        private readonly TranslatorInterface $translator
    ) {}

    #[Route('%contao.backend.route_prefix%/commands', name: self::class, defaults: ['_scope' => 'backend'])]
    public function __invoke(Request $request): Response
    {
        $source = $request->isMethod('POST') ? $request->request : $request->query;
        $name = (string) $source->get('command', '');

        $command = $name !== '' ? $this->runner->find($name) : null;

        $sensitive = $command && $this->sensitiveMatcher->isSensitive((string) $command->getName());

        $arguments = $request->request->all('arguments');
        $options = $request->request->all('options');

        $error = null;
        $result = null;

        if ($name !== '' && ! $command) {
            $error = $this->translator->trans('error.unknown-command', ['%command%' => $name], 'CommandBundle');
        } elseif ($command && $request->isMethod('POST')) {
            if ($sensitive && ! $request->request->getBoolean('confirm')) {
                $error = $this->translator->trans('error.confirm-required', [], 'CommandBundle');
            } else {
                $result = $this->runner->run($this->inputFactory->buildParameters($command, $arguments, $options));
                $result['output'] = (new AnsiToHtmlConverter())->convert($result['output']);
            }
        }

        return $this->render('@Contao/command_center/commands.html.twig', [
            'title' => $this->translator->trans('title.launch-command', [], 'CommandBundle'),
            'headline' => $this->translator->trans('title.headline-command', [], 'CommandBundle'),
            'groups' => $this->runner->getCommandsByNamespace(),
            'command' => $command,
            'fields' => $command ? $this->inputFactory->getFields($command) : [],
            'values' => [
                'arguments' => $arguments,
                'options' => $options,
            ],
            'sensitive' => $sensitive,
            'error' => $error,
            'result' => $result,
        ]);
    }
}
