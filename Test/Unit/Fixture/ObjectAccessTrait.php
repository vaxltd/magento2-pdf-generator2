<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Fixture;

use ReflectionClass;
use ReflectionMethod;
use ReflectionProperty;

trait ObjectAccessTrait
{
    protected function newWithoutConstructor(string $class): object
    {
        return (new ReflectionClass($class))->newInstanceWithoutConstructor();
    }

    protected function setProperty(object $object, string $name, mixed $value, ?string $declaringClass = null): void
    {
        $property = new ReflectionProperty($declaringClass ?? $object, $name);
        $property->setValue($object, $value);
    }

    protected function getProperty(object $object, string $name, ?string $declaringClass = null): mixed
    {
        $property = new ReflectionProperty($declaringClass ?? $object, $name);

        return $property->getValue($object);
    }

    protected function callMethod(object $object, string $name, array $args = []): mixed
    {
        $method = new ReflectionMethod($object, $name);

        return $method->invokeArgs($object, $args);
    }
}
