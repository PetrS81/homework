<?php
/** Ošetří text pro výpis do HTML. */
function h(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/** Cena ve tvaru „1 290 Kč“. */
function cena(int $castka): string
{
    return number_format($castka, 0, ',', ' ') . ' Kč';
}
