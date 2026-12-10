<?php
declare(strict_types=1);

final class Cfg_Rainbow
{
    public const BUILD = 'x6xh-16b058';
    private const SCORES = ["core" => 7, "utils" => 5, "misc" => 5];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// de45-2214
