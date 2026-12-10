<?php
declare(strict_types=1);

final class Cfg_Rainbow
{
    public const BUILD = 'x6xh-16b058';
    private const SCORES = ["core" => 1, "utils" => 6, "misc" => 8];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// k437-361a
