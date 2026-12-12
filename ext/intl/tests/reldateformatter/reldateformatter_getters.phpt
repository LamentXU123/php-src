--TEST--
IntlRelativeDateTimeFormatter returns the configured style and capitalization context
--EXTENSIONS--
intl
--FILE--
<?php
$formatter = new IntlRelativeDateTimeFormatter('en_US');
var_dump($formatter->getFormatStyle(), $formatter->getCapitalizationContext());

foreach (IntlRelativeDateTimeFormatterStyle::cases() as $style) {
    $formatter = new IntlRelativeDateTimeFormatter('en_US', style: $style);
    var_dump($formatter->getFormatStyle() === $style);
}
foreach (IntlRelativeDateTimeFormatterCapitalization::cases() as $context) {
    $formatter = new IntlRelativeDateTimeFormatter('en_US', capitalizationContext: $context);
    var_dump($formatter->getCapitalizationContext() === $context);
}
?>
--EXPECT--
enum(IntlRelativeDateTimeFormatterStyle::Long)
enum(IntlRelativeDateTimeFormatterCapitalization::None)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
