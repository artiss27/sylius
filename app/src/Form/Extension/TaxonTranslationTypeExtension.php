<?php

declare(strict_types=1);

namespace App\Form\Extension;

use Sylius\Bundle\TaxonomyBundle\Form\Type\TaxonTranslationType;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;

final class TaxonTranslationTypeExtension extends AbstractTypeExtension
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $td = 'admin.taxon';

        $builder
            ->add('h1', TextType::class, [
                'required' => false,
                'label' => 'h1',
                'translation_domain' => $td,
            ])
            ->add('shortDescription', TextareaType::class, [
                'required' => false,
                'label' => 'short_description',
                'translation_domain' => $td,
            ])
            ->add('seoTextTop', TextareaType::class, [
                'required' => false,
                'label' => 'seo_text_top',
                'translation_domain' => $td,
            ])
            ->add('seoTextBottom', TextareaType::class, [
                'required' => false,
                'label' => 'seo_text_bottom',
                'translation_domain' => $td,
            ])
            ->add('metaTitle', TextType::class, [
                'required' => false,
                'label' => 'meta_title',
                'translation_domain' => $td,
            ])
            ->add('metaDescription', TextareaType::class, [
                'required' => false,
                'label' => 'meta_description',
                'translation_domain' => $td,
            ])
            ->add('breadcrumbsTitle', TextType::class, [
                'required' => false,
                'label' => 'breadcrumbs_title',
                'translation_domain' => $td,
            ])
            ->add('badge', TextType::class, [
                'required' => false,
                'label' => 'badge',
                'translation_domain' => $td,
            ])
            ->add('metaTitleTemplate', TextType::class, [
                'required' => false,
                'label' => 'meta_title_template',
                'translation_domain' => $td,
            ])
            ->add('metaDescriptionTemplate', TextareaType::class, [
                'required' => false,
                'label' => 'meta_description_template',
                'translation_domain' => $td,
            ])
            ->add('ogTitleTemplate', TextType::class, [
                'required' => false,
                'label' => 'og_title_template',
                'translation_domain' => $td,
            ])
            ->add('ogDescriptionTemplate', TextareaType::class, [
                'required' => false,
                'label' => 'og_description_template',
                'translation_domain' => $td,
            ])
        ;
    }

    public static function getExtendedTypes(): iterable
    {
        return [TaxonTranslationType::class];
    }
}
