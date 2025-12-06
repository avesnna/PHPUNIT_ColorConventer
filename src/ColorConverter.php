<?php

namespace App;

class ColorConverter
{
    /**
     * Convert HEX string (#RRGGBB or RRGGBB) to RGB array.
     * @param string $hex
     * @return array{r:int, g:int, b:int}
     * @throws \InvalidArgumentException
     */

    public function hexToRgb(string $hex): array
    {
        
        $hex = ltrim($hex, '#');


        if (strlen($hex) !== 6) {
            throw new \InvalidArgumentException("HEX code must contain exactly 6 characters");
        }


        if (!ctype_xdigit($hex)) {
            throw new \InvalidArgumentException("HEX code contains invalid characters");
        }

        return [
            'r' => hexdec(substr($hex, 0, 2)),
            'g' => hexdec(substr($hex, 2, 2)),
            'b' => hexdec(substr($hex, 4, 2)),
        ];
    }

    /**
     * Convert RGB components to HEX string.
     *
     * @param int $r
     * @param int $g
     * @param int $b
     * @return string
     * @throws \InvalidArgumentException
     */
    
    public function rgbToHex(int $r, int $g, int $b): string
    {
        foreach (['r' => $r, 'g' => $g, 'b' => $b] as $key => $value) {
            if ($value < 0 || $value > 255) {
                throw new \InvalidArgumentException("RGB value '$key' out of range 0–255");
            }
        }

        return sprintf("#%02X%02X%02X", $r, $g, $b);
    }
}
