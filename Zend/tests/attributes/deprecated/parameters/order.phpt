--TEST--
Optional parameter deprecations run after argument binding and before entering the function
--FILE--
<?php
#[Deprecated]
function old(#[Deprecated] $first = null, #[Deprecated] $second = null) { echo "entered\n"; }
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
try {
    old(second: null, first: null);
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
old(): Passing argument #1 ($first) is deprecated
stopped
rows(): Passing argument #1 ($old) is deprecated
created
int(1)
