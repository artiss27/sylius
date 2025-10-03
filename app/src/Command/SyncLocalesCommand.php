<?php

declare(strict_types=1);

namespace App\Command;

use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Locale\Locale;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:locales:sync', description: 'Sync database locales to the provided list (e.g. en_US ru_RU uk_UA)')]
final class SyncLocalesCommand extends Command
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        parent::__construct();

        $this->em = $em;
    }

    protected function configure(): void
    {
        $this
            ->addArgument('locales', InputArgument::IS_ARRAY | InputArgument::OPTIONAL, 'Locale codes to keep (space separated). Example: en_US ru_RU uk_UA', ['en_US', 'ru_RU', 'uk_UA'])
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $desired = $input->getArgument('locales');
        if (!is_array($desired) || count($desired) === 0) {
            $desired = ['en_US', 'ru_RU', 'uk_UA'];
        }

        $repo = $this->em->getRepository(Locale::class);
        $existing = $repo->findAll();

        $existingCodes = [];
        foreach ($existing as $locale) {
            $existingCodes[] = $locale->getCode();
        }

        $output->writeln('<info>Desired locales:</info> ' . implode(', ', $desired));
        $output->writeln('<info>Existing locales in DB:</info> ' . implode(', ', $existingCodes));

        // Add missing locales
        foreach ($desired as $code) {
            if (!in_array($code, $existingCodes, true)) {
                $loc = new Locale();
                $loc->setCode($code);
                $this->em->persist($loc);
                $output->writeln("<comment>Adding locale:</comment> $code");
            }
        }

        // Remove locales not in desired
        foreach ($existing as $locale) {
            $code = $locale->getCode();
            if (!in_array($code, $desired, true)) {
                $this->em->remove($locale);
                $output->writeln("<comment>Removing locale:</comment> $code");
            }
        }

        $this->em->flush();

        $repo = $this->em->getRepository(Locale::class);
        $post = array_map(fn($l) => $l->getCode(), $repo->findAll());

        $output->writeln('<info>Locales after sync:</info> ' . implode(', ', $post));

        $output->writeln('<info>Done.</info>');

        return Command::SUCCESS;
    }
}

