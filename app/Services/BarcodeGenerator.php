<?php

namespace App\Services;

class BarcodeGenerator
{
    private const CODE39_MAP = [
        '0' => 'nnnwwnwnn', '1' => 'wnnwnnnnw', '2' => 'nnwwnnnnw', '3' => 'wnwwnnnnn',
        '4' => 'nnnwwnnnw', '5' => 'wnnwwnnnn', '6' => 'nnwwwnnnn', '7' => 'nnnwnnwnw',
        '8' => 'wnnwnnwnn', '9' => 'nnwwnnwnn', 'A' => 'wnnnnwnnw', 'B' => 'nnwnnwnnw',
        'C' => 'wnwnnwnnn', 'D' => 'nnnnwwnnw', 'E' => 'wnnnwwnnn', 'F' => 'nnwnwwnnn',
        'G' => 'nnnnnwwnw', 'H' => 'wnnnnwwnn', 'I' => 'nnwnnwwnn', 'J' => 'nnnnwwwnn',
        'K' => 'wnnnnnnww', 'L' => 'nnwnnnnww', 'M' => 'wnwnnnnwn', 'N' => 'nnnnwnnww',
        'O' => 'wnnnwnnwn', 'P' => 'nnwnwnnwn', 'Q' => 'nnnnnnwww', 'R' => 'wnnnnnwwn',
        'S' => 'nnwnnnwwn', 'T' => 'nnnnwnwwn', 'U' => 'wwnnnnnnw', 'V' => 'nwwnnnnnw',
        'W' => 'wwwnnnnnn', 'X' => 'nwnnwnnnw', 'Y' => 'wwnnwnnnn', 'Z' => 'nwwnwnnnn',
        '-' => 'nwnnnnwnw', '.' => 'wwnnnnwnn', ' ' => 'nwwnnnwnn', '*' => 'nwnnwnwnn',
    ];

    public static function svg(string $code, int $height = 64): string
    {
        $clean = '*' . strtoupper(preg_replace('/[^A-Z0-9\-\. ]/i', '-', $code)) . '*';
        $narrow = 2;
        $wide = 5;
        $gap = 2;
        $x = 10;
        $bars = '';

        $chars = str_split($clean);
        foreach ($chars as $char) {
            $pattern = self::CODE39_MAP[$char] ?? self::CODE39_MAP['-'];
            for ($i = 0; $i < 9; $i++) {
                $w = $pattern[$i] === 'w' ? $wide : $narrow;
                if ($i % 2 === 0) {
                    $bars .= '<rect x="' . $x . '" y="6" width="' . $w . '" height="' . $height . '" fill="#0F172A"/>';
                }
                $x += $w;
            }
            $x += $gap;
        }

        $totalWidth = $x + 8;
        $svgHeight = $height + 26;
        $escaped = htmlspecialchars($code, ENT_QUOTES, 'UTF-8');

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $totalWidth . ' ' . $svgHeight . '" width="100%" style="max-width:' . $totalWidth . 'px; height:auto; background:#ffffff; border-radius:6px; display:block;">'
            . '<rect width="' . $totalWidth . '" height="' . $svgHeight . '" fill="#ffffff"/>'
            . $bars
            . '<text x="' . ($totalWidth / 2) . '" y="' . ($height + 21) . '" text-anchor="middle" font-family="monospace" font-size="12" font-weight="700" fill="#0F172A">' . $escaped . '</text>'
            . '</svg>';
    }
}
