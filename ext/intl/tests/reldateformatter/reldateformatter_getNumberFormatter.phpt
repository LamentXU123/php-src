--TEST--
IntlRelativeDateTimeFormatter::getNumberFormatter() exposes the active number formatter
--EXTENSIONS--
intl
--FILE--
<?php
$formatter = new IntlRelativeDateTimeFormatter('de_DE');
$numbers = $formatter->getNumberFormatter();
var_dump($formatter->getNumberFormatter() === $numbers);
var_dump($numbers->getSymbol(NumberFormatter::DECIMAL_SEPARATOR_SYMBOL));
$numbers->setAttribute(NumberFormatter::MIN_FRACTION_DIGITS, 3);
var_dump(str_contains($formatter->formatNumeric(1.25, IntlRelativeDateTimeFormatterUnit::Day), '1,250'));

unset($formatter);
var_dump($numbers->format(1.25));

$custom = new NumberFormatter('en_US', NumberFormatter::DECIMAL);
$formatter = new IntlRelativeDateTimeFormatter('en_US', numberFormatter: $custom);
var_dump($formatter->getNumberFormatter() === $custom);
$formatter->getNumberFormatter()->setAttribute(NumberFormatter::MIN_FRACTION_DIGITS, 2);
var_dump($formatter->formatNumeric(2, IntlRelativeDateTimeFormatterUnit::Day));
?>
--EXPECT--
bool(true)
string(1) ","
bool(true)
string(5) "1,250"
bool(true)
string(12) "in 2.00 days"
