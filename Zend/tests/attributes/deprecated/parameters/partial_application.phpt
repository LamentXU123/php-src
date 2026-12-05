--TEST--
Partial application preserves omitted and explicitly bound deprecated arguments
--FILE--
<?php
function label(string $text, #[Deprecated] ?string &$old = null, string $end = '.') {
    echo $text, $end, "\n";
    $old = 'updated';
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
?>
--EXPECT--
created
first!
bound.
bound!
bound?
label(): Passing argument #2 ($old) is deprecated
bound.
string(7) "updated"
label(): Passing argument #2 ($old) is deprecated
last.
