--TEST--
Normalizer::getCombiningClass() returns the canonical combining class of a single code point
--EXTENSIONS--
intl
--FILE--
<?php
var_dump(Normalizer::getCombiningClass("A"));
var_dump(normalizer_get_combining_class("\u{0301}")); // Combining acute accent
var_dump(Normalizer::getCombiningClass("\u{0327}", Normalizer::NFD)); // Combining cedilla
var_dump(normalizer_get_combining_class("\u{1D165}", Normalizer::NFKC_CF)); // Musical symbol combining stem
?>
--EXPECT--
int(0)
int(230)
int(202)
int(216)
