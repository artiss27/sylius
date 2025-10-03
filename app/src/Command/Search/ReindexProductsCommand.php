<?php
namespace App\Command\Search;

use App\Search\ProductIndexer;
use Sylius\Component\Core\Repository\ProductRepositoryInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:search:reindex', description: 'Reindex all products into Meili')]
final class ReindexProductsCommand extends Command
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
        private readonly ProductIndexer $idx
    ) { parent::__construct(); }

    protected function configure(): void
    {
        $this->addArgument('channel', InputArgument::REQUIRED, 'Channel code, e.g. default');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $channel = (string)$input->getArgument('channel');
        $this->idx->ensureIndex();

        foreach ($this->products->findAll() as $p) {
            $this->idx->indexProduct($p, $channel);
        }
        $output->writeln('<info>Reindex done</info>');
        return Command::SUCCESS;
    }
}
