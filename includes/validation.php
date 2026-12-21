<?php

function cleanText(mixed $value): string
{
    return trim((string)$value);
}

function requiredText(mixed $value, int $min, int $max): ?string
{
    $value = cleanText($value);
    $length = mb_strlen($value);
    if ($length < $min || $length > $max) {
        return null;
    }
    return $value;
}
