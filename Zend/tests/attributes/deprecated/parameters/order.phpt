--TEST--
Optional parameter deprecations run after argument binding and before entering the function
--FILE--
<?php
#[Deprecated]
function old(#[Deprecated] $first = null, #[Deprecated] $second = null) { echo "entered\n"; }
function currentApi(#[Deprecated] $first = null, #[Deprecated] $second = null) { echo "entered currentApi\n"; }
function typed(#[Deprecated] int $value = 0) { echo "entered typed\n"; }
function rows(#[Deprecated] $old = null) { yield 1; }
set_error_handler(static function ($level, $message) {
    echo "$message\n";
    if (str_contains($message, '$first')) {
        throw new Exception("stopped");
    }
});
try {
    old(...['first' => null], first: null);
} catch (Error $e) {
    echo $e->getMessage(), "\n";
}
old(second: null, first: null);
$partial = old(null, ...);
echo "bound\n";
$partial(second: null);
$callable = old(...);
var_dump((new ReflectionMethod($callable, '__invoke'))->isDeprecated());
$callable->__invoke(first: null);
try {
    typed([]);
} catch (TypeError $e) {
    echo get_class($e), "\n";
}
try {
    currentApi(second: null, first: null);
} catch (Exception $e) {
    echo $e->getMessage(), "\n";
}
$g = rows(null);
echo "created\n";
var_dump($g->current());
?>
--EXPECT--
Named parameter $first overwrites previous argument
Function old() is deprecated
entered
bound
Function old() is deprecated
entered
bool(true)
Function old() is deprecated
entered
typed(): Passing argument #1 ($value) is deprecated
TypeError
currentApi(): Passing argument #1 ($first) is deprecated
stopped
rows(): Passing argument #1 ($old) is deprecated
created
int(1)
