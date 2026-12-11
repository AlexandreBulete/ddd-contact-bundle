<?php

declare(strict_types=1);

namespace AlexandreBulete\DddContactBundle\Application\Command\PurgeContactMessages;

use AlexandreBulete\DddContactBundle\Domain\Repository\ContactMessageRepositoryInterface;
use AlexandreBulete\DddContactBundle\Domain\Repository\ContactSettingsRepositoryInterface;
use AlexandreBulete\DddFoundation\Application\Command\AsCommandHandler;
use Psr\Clock\ClockInterface;

#[AsCommandHandler]
final readonly class PurgeContactMessagesHandler
{
    public function __construct(
        private ContactMessageRepositoryInterface $messages,
        private ContactSettingsRepositoryInterface $settings,
        private ClockInterface $clock,
    ) {}

    /**
     * @return int how many messages were removed
     */
    public function __invoke(PurgeContactMessagesCommand $command): int
    {
        $since = $this->settings->get()->retainedSince($this->clock->now());

        return $since === null ? 0 : $this->messages->removeReceivedBefore($since);
    }
}
