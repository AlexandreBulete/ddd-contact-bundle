<?php

declare(strict_types=1);

namespace AlexandreBulete\DddContactBundle\Application\Command\PurgeContactMessages;

use AlexandreBulete\DddFoundation\Application\Command\CommandInterface;

/**
 * Removes the messages kept longer than the settings allow. Nothing goes
 * while the settings keep them all.
 *
 * @implements CommandInterface<int>
 */
final readonly class PurgeContactMessagesCommand implements CommandInterface
{
}
