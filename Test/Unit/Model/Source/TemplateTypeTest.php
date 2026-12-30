<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Model\Source;

use Eadesigndev\Pdfgenerator\Model\Source\TemplateType;
use Magento\Framework\View\Model\PageLayout\Config\BuilderInterface;
use PHPUnit\Framework\TestCase;

class TemplateTypeTest extends TestCase
{
    private function source(): TemplateType
    {
        return new TemplateType($this->createMock(BuilderInterface::class));
    }

    public function testInvoiceIsTheOnlyAvailableType(): void
    {
        $available = $this->source()->getAvailable();

        $this->assertSame([TemplateType::TYPE_INVOICE], array_keys($available));
        $this->assertSame('Invoice', (string)$available[TemplateType::TYPE_INVOICE]);
    }

    public function testOptionArrayContainsEmptyOptionAndInvoice(): void
    {
        $options = $this->source()->toOptionArray();

        $this->assertCount(2, $options);
        $this->assertSame(['label' => '', 'value' => ''], $options[0]);
        $this->assertSame(TemplateType::TYPE_INVOICE, $options[1]['value']);
    }
}
