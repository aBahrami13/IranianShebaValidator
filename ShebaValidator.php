<?php

class ShebaValidator
{
    private const COUNTRY_CODE = 'IR';
    private const IBAN_LENGTH = 26;
    private const MODULUS = 97;

    public static function validate(string $sheba): bool
    {
        // Normalize input: remove whitespace and convert to uppercase
        $normalized = self::normalize($sheba);

        // Basic structural validation
        if (!self::meetsBasicCriteria($normalized)) {
            return false;
        }

        // Rearrange string for checksum calculation
        $rearranged = self::rearrangeForValidation($normalized);

        // Convert to numeric representation
        $numericString = self::convertToNumericString($rearranged);

        // Perform modulus 97 validation
        return self::calculateMod97($numericString) === 1;
    }

    private static function normalize(string $sheba): string
    {
        return strtoupper(preg_replace('/\s+/', '', $sheba));
    }

    private static function meetsBasicCriteria(string $sheba): bool
    {
        return strlen($sheba) === self::IBAN_LENGTH &&
            str_starts_with($sheba, self::COUNTRY_CODE) &&
            ctype_alnum($sheba);
    }

    private static function rearrangeForValidation(string $sheba): string
    {
        return substr($sheba, 4) . substr($sheba, 0, 4);
    }

    private static function convertToNumericString(string $string): string
    {
        $result = '';
        foreach (str_split($string) as $char) {
            $result .= self::charToDigit($char);
        }

        return $result;
    }

    private static function charToDigit(string $char): string
    {
        if (is_numeric($char)) {
            return $char;
        }

        // Convert letters to numbers (A=10, B=11, ..., Z=35)
        $value = ord($char) - ord('A') + 10;

        return (string) $value;
    }

    private static function calculateMod97(string $numericString): int
    {
        $remainder = 0;
        $length = strlen($numericString);

        for ($i = 0; $i < $length; $i += 7) {
            $chunk = $remainder . substr($numericString, $i, 7);
            $remainder = (int) $chunk % self::MODULUS;
        }

        return $remainder;
    }
}
