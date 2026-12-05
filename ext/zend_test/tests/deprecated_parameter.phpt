--TEST--
Internal optional parameters support Deprecated, including named gaps and indirect calls
--EXTENSIONS--
zend_test
--FILE--
<?php
set_error_handler(static function ($level, $message) {
    if ($level !== E_DEPRECATED) {
        throw new Exception($message);
    }
    echo "$message\n";
});
var_dump(zend_test_deprecated_parameter(value: 42));
var_dump(zend_test_deprecated_parameter(null, 42));
$f = zend_test_deprecated_parameter(...);
var_dump($f(value: 3), $f(null));
$r = new ReflectionFunction('zend_test_deprecated_parameter');
var_dump($r->invokeArgs(['value' => 1]), $r->invoke(null));
?>
--EXPECT--
int(42)
zend_test_deprecated_parameter(): Passing argument #1 ($legacy) is deprecated since 1.0, omit $legacy
int(42)
zend_test_deprecated_parameter(): Passing argument #1 ($legacy) is deprecated since 1.0, omit $legacy
int(3)
int(0)
zend_test_deprecated_parameter(): Passing argument #1 ($legacy) is deprecated since 1.0, omit $legacy
int(1)
int(0)
