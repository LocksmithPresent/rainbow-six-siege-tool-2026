<?php
declare(strict_types=1);

final class Cfg_Rainbow
{
    public const BUILD = 'x6xh-16b058';
    private const SCORES = ["core" => 8, "utils" => 1, "misc" => 4];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// 6xp7-6af4
