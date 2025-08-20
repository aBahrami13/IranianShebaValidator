# IranianShebaValidator

A PHP class to validate Iranian Sheba numbers (شماره شبا) according to the ISO 13616 standard.

## Example usage:

```
$shebaNumber = 'IR060570000088100446808';

echo ShebaValidator::validate($shebaNumber)
    ? 'Valid Sheba number'
    : 'Invalid Sheba number';

echo PHP_EOL;
```
