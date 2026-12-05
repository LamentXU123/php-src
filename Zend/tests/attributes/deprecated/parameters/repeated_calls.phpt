--TEST--
Repeated calls report only supplied deprecated parameters and release arguments when a handler throws
--FILE--
<?php
function target(#[Deprecated] $old = null, $value = 0) {
    return $value;
}
function run() {
    $sum = 0;
    for ($i = 0; $i < 100; $i++) {
        $sum += target(value: 1);
        $sum += target(null, 1);
    }
    return $sum;
}
$count = 0;
set_error_handler(static function () use (&$count) { ++$count; });
var_dump(run(), $count);

set_error_handler(static function () { throw new Exception('stop'); });
function checkRelease($call) {
    $arg = new stdClass;
    $weak = WeakReference::create($arg);
    try {
        $call(null, extra: $arg);
    } catch (Exception $e) {
        unset($arg);
        return $weak->get() === null;
    }
}
$closure = static function (#[Deprecated] $old = null, ...$extra) { echo "entered\n"; };
for ($i = 0; $i < 100; $i++) {
    if (!checkRelease($closure)) {
        echo "argument retained\n";
        break;
    }
}
?>
--EXPECT--
int(200)
int(100)
