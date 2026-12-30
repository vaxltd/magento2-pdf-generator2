<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Fixture;

trait FactoryAliasTrait
{
    /**
     * Declares a Magento generated factory that does not exist when no generated code is installed
     */
    protected static function declareFactoryClass(string $factoryClass): void
    {
        if (!class_exists($factoryClass)) {
            class_alias(
                (new class {
                    public function create()
                    {
                    }
                })::class,
                $factoryClass
            );
        }
    }
}
