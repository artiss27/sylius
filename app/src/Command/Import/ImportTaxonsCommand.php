<?php
declare(strict_types=1);

namespace App\Command\Import;

use App\Import\CsvReader;
use App\Import\Dto\TaxonRow;
use App\Import\TaxonUpserter;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:import:taxons', description: 'Import taxons from CSV')]
final class ImportTaxonsCommand extends Command
{
    public function __construct(
        private readonly CsvReader $csv,
        private readonly TaxonUpserter $upserter,
    ) { parent::__construct(); }

    protected function configure(): void
    {
        $this
            ->addArgument('file', InputArgument::REQUIRED, 'Path to taxons.csv')
            ->addOption('batch', null, InputOption::VALUE_REQUIRED, 'Flush batch size', '200')
            ->addOption('dry-run', null, InputOption::VALUE_NONE, 'Validate only, do not write');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $path  = (string)$input->getArgument('file');
        $batch = max(1, (int)$input->getOption('batch'));
        $dry   = (bool)$input->getOption('dry-run');

        $count = 0;
        foreach ($this->csv->iterate($path) as $row) {
            $dto = TaxonRow::fromCsv($row);
            if (!$dry) {
                $this->upserter->upsert($dto);
                if ((++$count % $batch) === 0) {
                    $this->upserter->flush();
                }
            } else {
                ++$count;
            }
        }
        if (!$dry) {
            $this->upserter->flush();
        }

        $output->writeln(sprintf('<info>Taxons processed: %d</info>%s', $count, $dry ? ' (dry-run)' : ''));
        return Command::SUCCESS;
    }
}
