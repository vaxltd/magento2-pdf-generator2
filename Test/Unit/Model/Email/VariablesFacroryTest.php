<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Model\Email;

use Eadesigndev\Pdfgenerator\Model\Email\VariablesFacrory;
use Magento\Framework\ObjectManagerInterface;
use Magento\Variable\Model\Source\Variables;
use PHPUnit\Framework\TestCase;

class VariablesFacroryTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        // Legacy class name that older Magento versions shipped in the email module
        if (!class_exists('Magento\Email\Model\Source\Variables')) {
            class_alias(Variables::class, 'Magento\Email\Model\Source\Variables');
        }
    }

    public function testCreatesVariableSourceThroughObjectManager(): void
    {
        $source = $this->createMock(Variables::class);
        $objectManager = $this->createMock(ObjectManagerInterface::class);
        $objectManager->expects($this->once())
            ->method('create')
            ->with(Variables::class, ['store' => 1])
            ->willReturn($source);

        $factory = new VariablesFacrory($objectManager);

        $this->assertSame($source, $factory->create(['store' => 1]));
    }

    public function testCreateWithoutDataPassesEmptyArguments(): void
    {
        $source = $this->createMock(Variables::class);
        $objectManager = $this->createMock(ObjectManagerInterface::class);
        $objectManager->expects($this->once())
            ->method('create')
            ->with(Variables::class, [])
            ->willReturn($source);

        $this->assertSame($source, (new VariablesFacrory($objectManager))->create());
    }
}
