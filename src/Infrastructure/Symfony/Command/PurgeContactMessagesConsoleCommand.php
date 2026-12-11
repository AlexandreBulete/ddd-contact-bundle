<?php

declare(strict_types=1);

namespace AlexandreBulete\DddContactBundle\Infrastructure\Symfony\Command;

use AlexandreBulete\DddContactBundle\Application\Command\PurgeContactMessages\PurgeContactMessagesCommand;
use AlexandreBulete\DddFoundation\Application\Command\CommandBusInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'contact:purge',
    description: 'Remove the contact messages kept longer than the retention set in the back office.',
)]
final class PurgeContactMessagesConsoleCommand extends Command
{
    public function __construct(
        private readonly CommandBusInterface $commandBus,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        /** @var int $removed */
        $removed = $this->commandBus->dispatch(new PurgeContactMessagesCommand());

        (new SymfonyStyle($input, $output))->success(sprintf('%d message%s removed.', $removed, $removed === 1 ? '' : 's'));

        return Command::SUCCESS;
    }
}
