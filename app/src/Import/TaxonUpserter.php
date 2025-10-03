<?php
declare(strict_types=1);

namespace App\Import;

use App\Import\Dto\TaxonRow;
use Doctrine\Persistence\ObjectManager;
use Sylius\Component\Taxonomy\Model\TaxonInterface;
use Symfony\Component\String\Slugger\SluggerInterface;

final class TaxonUpserter
{
    public function __construct(
        private readonly ObjectManager $taxonManager,            // sylius.manager.taxon
        private readonly object $taxonRepository,                 // sylius.repository.taxon
        private readonly object $taxonFactory,                    // sylius.factory.taxon
        private readonly SluggerInterface $slugger,
    ) {}

    public function upsert(TaxonRow $row): TaxonInterface
    {
        /** @var TaxonInterface|null $taxon */
        $taxon = $this->taxonRepository->findOneBy(['code' => $row->code]);
        if ($taxon === null) {
            /** @var TaxonInterface $taxon */
            $taxon = $this->taxonFactory->createNew();
            $taxon->setCode($row->code);
        }

        // parent
        if ($row->parentCode !== null) {
            $parent = $this->taxonRepository->findOneBy(['code' => $row->parentCode]);
            if ($parent === null) {
                throw new \RuntimeException("Parent taxon '{$row->parentCode}' not found for '{$row->code}'");
            }
            $taxon->setParent($parent);
        } else {
            $taxon->setParent(null);
        }

        $taxon->setPosition($row->position);

        // локали
        foreach ($row->names as $locale => $name) {
            $taxon->setCurrentLocale($locale);
            $taxon->setFallbackLocale($locale);
            $taxon->setName($name);
            // slug на всякий случай задаём явно — слушатели Sylius и так сгенерят, но пусть стабильно
            $slug = mb_strtolower((string)$this->slugger->slug($name, locale: $locale));
            $taxon->setSlug($slug);
        }

        $this->taxonManager->persist($taxon);
        return $taxon;
    }

    public function flush(): void
    {
        $this->taxonManager->flush();
    }
}
