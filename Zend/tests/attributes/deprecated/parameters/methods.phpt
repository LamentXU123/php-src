--TEST--
Optional parameter deprecations follow the invoked declaration, including constructors
--FILE--
<?php
set_error_handler(static function ($level, $message) { echo "$message\n"; });
interface Contract {
    public function run(#[Deprecated] bool $old = false): void;
}
class Base implements Contract {
    public function __construct(#[Deprecated] public bool $old = false) {}
    public function run(#[Deprecated] bool $old = false): void { echo "base\n"; }
}
class Inherited extends Base {}
class Child extends Base {
    public function run(bool $old = false): void { echo "child\n"; }
}
$obj = new Inherited(false);
$obj->old = true;
var_dump($obj->old, (new ReflectionProperty(Base::class, 'old'))->getAttributes());
$obj->run();
$obj->run(false);
(new Child)->run(false);
function byRef(#[Deprecated] ?int &$old = null): void { $old = 42; }
$value = null;
byRef($value);
var_dump($value);
?>
--EXPECT--
Base::__construct(): Passing argument #1 ($old) is deprecated
bool(true)
array(0) {
}
base
Base::run(): Passing argument #1 ($old) is deprecated
base
child
byRef(): Passing argument #1 ($old) is deprecated
int(42)
