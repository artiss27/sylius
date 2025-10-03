<?php

declare(strict_types=1);

namespace App\Entity\Taxonomy;

use Doctrine\ORM\Mapping as ORM;
use Sylius\Component\Core\Model\Taxon as BaseTaxon;
use Sylius\Component\Taxonomy\Model\TaxonTranslationInterface;

#[ORM\Entity]
#[ORM\Table(name: 'sylius_taxon')]
class Taxon extends BaseTaxon
{
    #[ORM\Column(type: 'boolean', options: ['default' => true])]
    private bool $visibleInMenu = true;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $template = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $seoData = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $seoTemplates = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $merchandising = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $media = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $technical = null;

    public function isVisibleInMenu(): bool
    {
        return $this->visibleInMenu;
    }

    public function setVisibleInMenu(bool $visibleInMenu): void
    {
        $this->visibleInMenu = $visibleInMenu;
    }

    public function getTemplate(): ?string
    {
        return $this->template;
    }

    public function setTemplate(?string $template): void
    {
        $this->template = $template;
    }

    public function getSeoData(): array
    {
        return $this->seoData ?? [];
    }

    public function setSeoData(?array $data): void
    {
        $this->seoData = $data;
    }

    public function getSeoTemplates(): array
    {
        return $this->seoTemplates ?? [];
    }

    public function setSeoTemplates(?array $data): void
    {
        $this->seoTemplates = $data;
    }

    public function getMerchandising(): array
    {
        return $this->merchandising ?? [];
    }

    public function setMerchandising(?array $data): void
    {
        $this->merchandising = $data;
    }

    public function getMedia(): array
    {
        return $this->media ?? [];
    }

    public function setMedia(?array $data): void
    {
        $this->media = $data;
    }

    public function getTechnical(): array
    {
        return $this->technical ?? [];
    }

    public function setTechnical(?array $data): void
    {
        $this->technical = $data;
    }

    protected function createTranslation(): TaxonTranslationInterface
    {
        return new TaxonTranslation();
    }
}
