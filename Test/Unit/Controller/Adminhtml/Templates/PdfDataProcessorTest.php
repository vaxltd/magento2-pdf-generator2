<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Controller\Adminhtml\Templates;

use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Templates\PdfDataProcessor;
use Magento\Framework\Message\ManagerInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class PdfDataProcessorTest extends TestCase
{
    private ManagerInterface&MockObject $messageManager;

    private PdfDataProcessor $processor;

    protected function setUp(): void
    {
        $this->messageManager = $this->createMock(ManagerInterface::class);
        $this->processor = (new \ReflectionClass(PdfDataProcessor::class))->newInstanceWithoutConstructor();
        $property = new \ReflectionProperty(PdfDataProcessor::class, 'messageManager');
        $property->setValue($this->processor, $this->messageManager);
    }

    public static function emptyValues(): array
    {
        return [
            'empty string' => [''],
            'null' => [null],
            'false' => [false],
        ];
    }

    /**
     * @dataProvider emptyValues
     */
    public function testReportsEmptyRequiredField(mixed $value): void
    {
        $this->messageManager->expects($this->once())->method('addErrorMessage');

        $this->processor->validateRequireEntry(['template_name' => $value]);
    }

    public static function filledValues(): array
    {
        return [
            'text' => ['Invoice'],
            'zero string' => ['0'],
            'zero integer' => [0],
            'one' => [1],
        ];
    }

    /**
     * @dataProvider filledValues
     */
    public function testAcceptsFilledRequiredField(mixed $value): void
    {
        $this->messageManager->expects($this->never())->method('addErrorMessage');

        $this->processor->validateRequireEntry(['template_name' => $value]);
    }

    public function testIgnoresEmptyValueOfFieldThatIsNotRequired(): void
    {
        $this->messageManager->expects($this->never())->method('addErrorMessage');

        $this->processor->validateRequireEntry(['custom_field' => '']);
    }

    public function testReturnsTheSameData(): void
    {
        $data = ['template_name' => 'Invoice', 'custom_field' => ''];

        $this->assertSame($data, $this->processor->validateRequireEntry($data));
    }
}
