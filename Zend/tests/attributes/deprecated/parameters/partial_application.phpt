--TEST--
Partial application preserves omitted and explicitly bound deprecated arguments
--FILE--
<?php
function label(string $text, #[Deprecated] ?string &$old = null, string $end = '.') {
    echo $text, $end, "\n";
    $old = 'updated';
}
function typed(int $id, #[Deprecated] ?int $old = null) {}
function withExtras(#[Deprecated] &$old = null, $value = 0, ...$extra) {
    echo $value, ' ', json_encode($extra), "\n";
}
set_error_handler(static function ($level, $message) { echo "$message\n"; });

$fixedEnd = label(?, end: '!');
$remaining = label('bound', ...);
$nested = $remaining(end: '?', ...);
$old = null;
$fixedOld = label(?, $old);
echo "created\n";
$fixedEnd('first');
$remaining();
$remaining(end: '!');
$nested();
$remaining($old);
var_dump($old);
$fixedOld('last');
$fixedOld('again');
$withExtras = withExtras(value: ?, tag: 'extra');
$withExtras(3);
try {
    $invalid = typed(?, []);
} catch (TypeError $e) {
    echo get_class($e), "\n";
}
?>
--EXPECT--
label(): Passing argument #2 ($old) is deprecated
created
first!
bound.
bound!
bound?
label(): Passing argument #2 ($old) is deprecated
bound.
string(7) "updated"
last.
again.
3 {"tag":"extra"}
TypeError
