<?php
declare(strict_types=1);

namespace App\Import;

final class CsvReader
{
    /**
     * @return \Generator<array<string,string|null>>
     */
    public function iterate(string $path): \Generator
    {
        if (!is_file($path)) {
            throw new \RuntimeException("CSV not found: $path");
        }
        $h = fopen($path, 'r');
        if ($h === false) {
            throw new \RuntimeException("Cannot open $path");
        }
        $header = fgetcsv($h);
        if ($header === false) {
            fclose($h);
            throw new \RuntimeException("Empty CSV: $path");
        }
        $header = array_map(static fn($s) => is_string($s) ? trim($s) : $s, $header);
        while (($row = fgetcsv($h)) !== false) {
            $assoc = [];
            foreach ($header as $i => $col) {
                $assoc[$col] = $row[$i] ?? null;
            }
            yield $assoc;
        }
        fclose($h);
    }
}
