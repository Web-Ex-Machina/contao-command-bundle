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

namespace WEM\CommandBundle\EventListener;

use Contao\CoreBundle\Event\ContaoCoreEvents;
use Contao\CoreBundle\Event\MenuEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Contracts\Translation\TranslatorInterface;
use WEM\CommandBundle\Controller\BackendCommandController;

#[AsEventListener(ContaoCoreEvents::BACKEND_MENU_BUILD, priority: -255)]
final readonly class CommandMenuListener
{
    public function __construct(
        private RequestStack $requestStack,
        private TranslatorInterface $translator
    ) {}

    public function __invoke(MenuEvent $event): void
    {
        $factory = $event->getFactory();
        $tree = $event->getTree();

        if ($tree->getName() !== 'mainMenu') {
            return;
        }

        $node = $factory
            ->createItem('wem-commands', ['route' => BackendCommandController::class])
            ->setLabel($this->translator->trans('menu.label', [], 'CommandBundle'))
            ->setLinkAttribute('title', $this->translator->trans('menu.title', [], 'CommandBundle'))
            ->setLinkAttribute('class', 'wem-commands')
            ->setCurrent(
                $this->requestStack->getCurrentRequest()?->get('_controller') === BackendCommandController::class
            )
        ;

        $tree->getChild('content')?->addChild($node);
    }
}
