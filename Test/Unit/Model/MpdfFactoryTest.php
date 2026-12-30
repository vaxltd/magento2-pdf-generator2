<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Model;

use Eadesigndev\Pdfgenerator\Model\MpdfFactory;
use Magento\Framework\ObjectManagerInterface;
use Mpdf\Mpdf;
use PHPUnit\Framework\TestCase;

class MpdfFactoryTest extends TestCase
{
    public function testCreatesMpdfInstanceThroughObjectManager(): void
    {
        $mpdf = $this->createMock(Mpdf::class);
        $objectManager = $this->createMock(ObjectManagerInterface::class);
        $objectManager->expects($this->once())
            ->method('create')
            ->with(Mpdf::class, ['config' => ['mode' => 'utf-8']])
            ->willReturn($mpdf);

        $factory = new MpdfFactory($objectManager);

        $this->assertSame($mpdf, $factory->create(['config' => ['mode' => 'utf-8']]));
    }

    public function testCreatesConfiguredInstanceNameWithoutData(): void
    {
        $object = new \stdClass();
        $objectManager = $this->createMock(ObjectManagerInterface::class);
        $objectManager->expects($this->once())
            ->method('create')
            ->with(\stdClass::class, [])
            ->willReturn($object);

        $factory = new MpdfFactory($objectManager, \stdClass::class);

        $this->assertSame($object, $factory->create());
    }
}
