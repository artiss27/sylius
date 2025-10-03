<?php
declare(strict_types=1);

namespace App\Entity\Taxonomy;

use Doctrine\ORM\Mapping as ORM;
use Sylius\Component\Taxonomy\Model\TaxonTranslation as BaseTaxonTranslation;

#[ORM\Entity]
#[ORM\Table(name: 'sylius_taxon_translation')]
class TaxonTranslation extends BaseTaxonTranslation
{
    // Контент/SEO локализуемые
    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $h1 = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $shortDescription = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $seoTextTop = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $seoTextBottom = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $metaTitle = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $metaDescription = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $breadcrumbsTitle = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $badge = null;

    // SEO-шаблоны локализуемые (если нужно дифференцировать по локали)
    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $metaTitleTemplate = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $metaDescriptionTemplate = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $ogTitleTemplate = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $ogDescriptionTemplate = null;

    public function getH1(): ?string { return $this->h1; }
    public function setH1(?string $h1): void { $this->h1 = $h1; }

    public function getShortDescription(): ?string { return $this->shortDescription; }
    public function setShortDescription(?string $d): void { $this->shortDescription = $d; }

    public function getSeoTextTop(): ?string { return $this->seoTextTop; }
    public function setSeoTextTop(?string $t): void { $this->seoTextTop = $t; }

    public function getSeoTextBottom(): ?string { return $this->seoTextBottom; }
    public function setSeoTextBottom(?string $t): void { $this->seoTextBottom = $t; }

    public function getMetaTitle(): ?string { return $this->metaTitle; }
    public function setMetaTitle(?string $t): void { $this->metaTitle = $t; }

    public function getMetaDescription(): ?string { return $this->metaDescription; }
    public function setMetaDescription(?string $d): void { $this->metaDescription = $d; }

    public function getBreadcrumbsTitle(): ?string { return $this->breadcrumbsTitle; }
    public function setBreadcrumbsTitle(?string $t): void { $this->breadcrumbsTitle = $t; }

    public function getBadge(): ?string { return $this->badge; }
    public function setBadge(?string $b): void { $this->badge = $b; }

    public function getMetaTitleTemplate(): ?string { return $this->metaTitleTemplate; }
    public function setMetaTitleTemplate(?string $t): void { $this->metaTitleTemplate = $t; }

    public function getMetaDescriptionTemplate(): ?string { return $this->metaDescriptionTemplate; }
    public function setMetaDescriptionTemplate(?string $t): void { $this->metaDescriptionTemplate = $t; }

    public function getOgTitleTemplate(): ?string { return $this->ogTitleTemplate; }
    public function setOgTitleTemplate(?string $t): void { $this->ogTitleTemplate = $t; }

    public function getOgDescriptionTemplate(): ?string { return $this->ogDescriptionTemplate; }
    public function setOgDescriptionTemplate(?string $t): void { $this->ogDescriptionTemplate = $t; }
}
