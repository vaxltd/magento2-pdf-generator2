<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Model;

use Eadesigndev\Pdfgenerator\Model\Pdfgenerator;
use Eadesigndev\Pdfgenerator\Model\PdfgeneratorFactory;
use Magento\Framework\ObjectManagerInterface;
use PHPUnit\Framework\TestCase;

class PdfgeneratorFactoryTest extends TestCase
{
    public function testCreatesTemplateModelThroughObjectManager(): void
    {
        $template = $this->createMock(Pdfgenerator::class);
        $objectManager = $this->createMock(ObjectManagerInterface::class);
        $objectManager->expects($this->once())
            ->method('create')
            ->with(Pdfgenerator::class, ['data' => ['template_name' => 'Invoice']])
            ->willReturn($template);

        $factory = new PdfgeneratorFactory($objectManager);

        $this->assertSame($template, $factory->create(['data' => ['template_name' => 'Invoice']]));
    }

    public function testCreatesConfiguredInstanceNameWithoutData(): void
    {
        $object = new \stdClass();
        $objectManager = $this->createMock(ObjectManagerInterface::class);
        $objectManager->expects($this->once())
            ->method('create')
            ->with(\stdClass::class, [])
            ->willReturn($object);

        $factory = new PdfgeneratorFactory($objectManager, \stdClass::class);

        $this->assertSame($object, $factory->create());
    }
}
