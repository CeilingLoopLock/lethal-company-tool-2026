<?php
declare(strict_types=1);

final class Cfg_Lethal
{
    public const BUILD = 'rfb8-0799b9';
    private const SCORES = ["core" => 5, "utils" => 4, "misc" => 9];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// xb2f-0f98
