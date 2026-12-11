<?php
declare(strict_types=1);

final class Cfg_Lethal
{
    public const BUILD = 'rfb8-0799b9';
    private const SCORES = ["core" => 3, "utils" => 8, "misc" => 5];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// xtxz-0d5f
