--TEST--
Normalizer decomposition and combining class getters reject invalid input and clear previous errors
--EXTENSIONS--
intl
--FILE--
<?php
foreach ([Normalizer::getDecomposition(...), Normalizer::getCombiningClass(...)] as $get) {
    foreach (["", "ab", "\xFF"] as $invalid) {
        var_dump($get($invalid), intl_get_error_code() === U_ILLEGAL_ARGUMENT_ERROR);
    }
    var_dump($get("A"), intl_get_error_code() === U_ZERO_ERROR);
    try {
        $get("A", -1);
    } catch (ValueError $e) {
        echo $e->getMessage(), "\n";
    }
}
?>
--EXPECT--
NULL
bool(true)
NULL
bool(true)
NULL
bool(true)
NULL
bool(true)
Normalizer::getDecomposition(): Argument #2 ($form) must be a valid normalization form
NULL
bool(true)
NULL
bool(true)
NULL
bool(true)
int(0)
bool(true)
Normalizer::getCombiningClass(): Argument #2 ($form) must be a valid normalization form
