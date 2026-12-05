--TEST--
Failure to resolve a skipped default precedes parameter deprecations
--FILE--
<?php
class Fail {
    public function __construct() { throw new Exception('default failed'); }
}
function f($object = new Fail, #[Deprecated] $old = null) { echo "entered\n"; }
set_error_handler(static function ($level, $message) { echo "$message\n"; });
foreach ([fn() => f(old: null), fn() => (new ReflectionFunction('f'))->invokeArgs(['old' => null])] as $call) {
    try {
        $call();
    } catch (Exception $e) {
        echo $e->getMessage(), "\n";
    }
}
?>
--EXPECT--
default failed
default failed
