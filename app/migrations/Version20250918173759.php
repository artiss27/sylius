<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250918173759 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE sylius_taxon ADD visibleInMenu BOOLEAN DEFAULT true NOT NULL');
        $this->addSql('ALTER TABLE sylius_taxon ADD template VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE sylius_taxon ADD seoData JSON DEFAULT NULL');
        $this->addSql('ALTER TABLE sylius_taxon ADD seoTemplates JSON DEFAULT NULL');
        $this->addSql('ALTER TABLE sylius_taxon ADD merchandising JSON DEFAULT NULL');
        $this->addSql('ALTER TABLE sylius_taxon ADD media JSON DEFAULT NULL');
        $this->addSql('ALTER TABLE sylius_taxon ADD technical JSON DEFAULT NULL');
        $this->addSql('ALTER TABLE sylius_taxon_translation ADD h1 VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE sylius_taxon_translation ADD shortDescription TEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE sylius_taxon_translation ADD seoTextTop TEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE sylius_taxon_translation ADD seoTextBottom TEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE sylius_taxon_translation ADD metaTitle VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE sylius_taxon_translation ADD metaDescription TEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE sylius_taxon_translation ADD breadcrumbsTitle VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE sylius_taxon_translation ADD badge VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE sylius_taxon_translation ADD metaTitleTemplate VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE sylius_taxon_translation ADD metaDescriptionTemplate TEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE sylius_taxon_translation ADD ogTitleTemplate VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE sylius_taxon_translation ADD ogDescriptionTemplate TEXT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE sylius_taxon_translation DROP h1');
        $this->addSql('ALTER TABLE sylius_taxon_translation DROP shortDescription');
        $this->addSql('ALTER TABLE sylius_taxon_translation DROP seoTextTop');
        $this->addSql('ALTER TABLE sylius_taxon_translation DROP seoTextBottom');
        $this->addSql('ALTER TABLE sylius_taxon_translation DROP metaTitle');
        $this->addSql('ALTER TABLE sylius_taxon_translation DROP metaDescription');
        $this->addSql('ALTER TABLE sylius_taxon_translation DROP breadcrumbsTitle');
        $this->addSql('ALTER TABLE sylius_taxon_translation DROP badge');
        $this->addSql('ALTER TABLE sylius_taxon_translation DROP metaTitleTemplate');
        $this->addSql('ALTER TABLE sylius_taxon_translation DROP metaDescriptionTemplate');
        $this->addSql('ALTER TABLE sylius_taxon_translation DROP ogTitleTemplate');
        $this->addSql('ALTER TABLE sylius_taxon_translation DROP ogDescriptionTemplate');
        $this->addSql('ALTER TABLE sylius_taxon DROP visibleInMenu');
        $this->addSql('ALTER TABLE sylius_taxon DROP template');
        $this->addSql('ALTER TABLE sylius_taxon DROP seoData');
        $this->addSql('ALTER TABLE sylius_taxon DROP seoTemplates');
        $this->addSql('ALTER TABLE sylius_taxon DROP merchandising');
        $this->addSql('ALTER TABLE sylius_taxon DROP media');
        $this->addSql('ALTER TABLE sylius_taxon DROP technical');
    }
}
