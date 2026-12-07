--TEST--
Partial applications report newly supplied deprecated parameters in declaration order
--FILE--
<?php
function send(#[Deprecated] $first = null, #[Deprecated] $second = null, $end = null) {
    echo "send\n";
}
set_error_handler(static function ($level, $message) {
    if ($level !== E_USER_DEPRECATED) {
        throw new Exception($message);
    }
    echo "$message\n";
});

for ($i = 0; $i < 2; $i++) {
    $open = send(second: ?, first: ?, ...);
    $nested = $open(first: null, ...);
    echo "bound first\n";
    (new ReflectionFunction($nested))->invokeArgs(['second' => null]);
    $open(null, null);
}
$callable = send(...);
$viaInvoke = $callable->__invoke(null, ?, end: null);
echo "bound through __invoke\n";
$viaInvoke(null);
$fixed = send(end: ?, second: null, first: null);
echo "bound both\n";
$fixed(null);

set_error_handler(static function ($level, $message) { throw new Exception($message); });
try {
    $failed = send(second: null, first: new stdClass(), end: ?);
} catch (Exception $e) {
    echo $e->getMessage(), "\n";
}
var_dump(isset($failed));
?>
--EXPECT--
send(): Passing argument #1 ($first) is deprecated
bound first
send(): Passing argument #2 ($second) is deprecated
send
send(): Passing argument #1 ($first) is deprecated
send(): Passing argument #2 ($second) is deprecated
send
send(): Passing argument #1 ($first) is deprecated
bound first
send(): Passing argument #2 ($second) is deprecated
send
send(): Passing argument #1 ($first) is deprecated
send(): Passing argument #2 ($second) is deprecated
send
send(): Passing argument #1 ($first) is deprecated
bound through __invoke
send(): Passing argument #2 ($second) is deprecated
send
send(): Passing argument #1 ($first) is deprecated
send(): Passing argument #2 ($second) is deprecated
bound both
send
send(): Passing argument #1 ($first) is deprecated
bool(false)
