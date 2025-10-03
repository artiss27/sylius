<?php
declare(strict_types=1);

namespace App\Import\Dto;

final class TaxonRow
{
    public string $code;
    public ?string $parentCode;
    public int $position;
    /** @var array<string,string> locale => name */
    public array $names;

    public static function fromCsv(array $row): self
    {
        $dto = new self();
        $dto->code = trim((string)$row['code']);
        if ($dto->code === '') {
            throw new \InvalidArgumentException('Taxon code is required');
        }
        $dto->parentCode = isset($row['parent_code']) && $row['parent_code'] !== '' ? trim((string)$row['parent_code']) : null;
        $dto->position = isset($row['position']) && $row['position'] !== '' ? (int)$row['position'] : 0;

        $names = [];
        foreach ($row as $k => $v) {
            if (preg_match('/^name\[(?P<loc>[a-z]{2}_[A-Z]{2})\]$/', (string)$k, $m) && $v !== null && $v !== '') {
                $names[$m['loc']] = (string)$v;
            }
        }
        if ($names === []) {
            throw new \InvalidArgumentException('At least one localized name is required');
        }
        $dto->names = $names;

        return $dto;
    }
}
