--TEST--
Normalizer::getDecomposition() returns the full mapping for the selected normalization form
--EXTENSIONS--
intl
--FILE--
<?php
// U+01FA decomposes first to Å + acute. Å itself decomposes to A + ring.
var_dump(Normalizer::getRawDecomposition("\u{01FA}") === "\u{00C5}\u{0301}");
var_dump(Normalizer::getDecomposition("\u{01FA}") === "A\u{030A}\u{0301}");
var_dump(normalizer_get_decomposition("\u{01FA}", Normalizer::NFD) === "A\u{030A}\u{0301}");

// The fi ligature has only a compatibility mapping.
var_dump(normalizer_get_decomposition("\u{FB01}", Normalizer::NFC));
var_dump(intl_get_error_code() === U_ZERO_ERROR);
var_dump(Normalizer::getDecomposition("\u{FB01}", Normalizer::NFKC));
var_dump(normalizer_get_decomposition("\u{FB01}", Normalizer::NFKD));

// A soft hyphen maps to the empty string under NFKC_Casefold.
var_dump(Normalizer::getDecomposition("\u{00AD}", Normalizer::NFKC_CF));
var_dump(intl_get_error_code() === U_ZERO_ERROR);
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
NULL
bool(true)
string(2) "fi"
string(2) "fi"
string(0) ""
bool(true)
