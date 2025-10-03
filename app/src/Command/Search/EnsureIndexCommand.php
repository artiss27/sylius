<?php
namespace App\Command\Search;

use App\Search\ProductIndexer;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:search:ensure-index', description: 'Create Meili index and settings')]
final class EnsureIndexCommand extends Command
{
    public function __construct(private readonly ProductIndexer $idx) { parent::__construct(); }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->idx->ensureIndex();
        $output->writeln('<info>Index ready</info>');
        return Command::SUCCESS;
    }
}
