--TEST--
Optional parameter deprecations distinguish an explicit default from a skipped argument
--FILE--
<?php
function report(
    #[Deprecated(message: 'omit the prefix', since: '2.4')] ?string $prefix = null,
    #[Deprecated] bool $legacy = false,
    string $text = 'ready',
): string {
    return ($prefix ?? '') . $text;
}
set_error_handler(static function ($level, $message) {
    if ($level !== E_USER_DEPRECATED) {
        throw new Exception($message);
    }
    echo "$message\n";
});
echo report(), "\n";
echo report(text: 'named'), "\n";
echo report(null), "\n";
echo report(legacy: false), "\n";
echo report(...['text' => 'unpacked']), "\n";
echo report(...['legacy' => false, 'prefix' => null]), "\n";
echo call_user_func_array('report', ['text' => 'indirect']), "\n";
$ref = new ReflectionFunction('report');
echo $ref->invokeArgs(['legacy' => false]), "\n";
var_dump($ref->getParameters()[0]->getAttributes(Deprecated::class)[0]->newInstance()->since);
$callable = report(...);
echo $callable(text: 'closure'), "\n";
echo $callable(legacy: true), "\n";
?>
--EXPECT--
ready
named
report(): Passing argument #1 ($prefix) is deprecated since 2.4, omit the prefix
ready
report(): Passing argument #2 ($legacy) is deprecated
ready
unpacked
report(): Passing argument #1 ($prefix) is deprecated since 2.4, omit the prefix
report(): Passing argument #2 ($legacy) is deprecated
ready
indirect
report(): Passing argument #2 ($legacy) is deprecated
ready
string(3) "2.4"
closure
report(): Passing argument #2 ($legacy) is deprecated
ready
