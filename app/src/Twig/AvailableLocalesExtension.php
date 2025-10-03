<?php

declare(strict_types=1);

namespace App\Twig;

use Doctrine\Persistence\ObjectRepository;
use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;

final class AvailableLocalesExtension extends AbstractExtension implements GlobalsInterface
{
    private ObjectRepository $localeRepository;

    public function __construct(ObjectRepository $localeRepository)
    {
        $this->localeRepository = $localeRepository;
    }

    /**
     * Expose available_locales as a global variable in Twig templates.
     * Returns array of locale codes (strings), e.g. ["en_US", "ru_RU", "uk_UA"].
     *
     * @return array<string, mixed>
     */
    public function getGlobals(): array
    {
        $locales = $this->localeRepository->findAll();

        $codes = [];
        foreach ($locales as $locale) {
            if (is_object($locale) && method_exists($locale, 'getCode')) {
                $codes[] = $locale->getCode();
            }
        }

        return [
            'available_locales' => $codes,
        ];
    }
}

