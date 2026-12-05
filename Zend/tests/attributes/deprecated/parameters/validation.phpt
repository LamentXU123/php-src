--TEST--
Deferred validation of Deprecated on ineligible parameters
--FILE--
<?php
function example(
    #[DelayedTargetValidation, Deprecated] $required,
    #[DelayedTargetValidation, Deprecated] ...$rest,
): void {}
example(1, 2);
foreach ((new ReflectionFunction('example'))->getParameters() as $p) {
    try {
        $p->getAttributes(Deprecated::class)[0]->newInstance();
    } catch (Error $e) {
        echo $e->getMessage(), "\n";
    }
}
?>
--EXPECT--
Cannot apply #[\Deprecated] to a required or variadic parameter
Cannot apply #[\Deprecated] to a required or variadic parameter
