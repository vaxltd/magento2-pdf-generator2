<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Model\Plugin;

use Eadesigndev\Pdfgenerator\Helper\Data;
use Eadesigndev\Pdfgenerator\Model\Plugin\Printinvoice;
use Magento\Backend\Model\UrlInterface;
use Magento\Framework\DataObject;
use Magento\Framework\Registry;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Invoice;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class PrintinvoiceTest extends TestCase
{
    private Registry&MockObject $registry;

    private UrlInterface&MockObject $url;

    private Data&MockObject $dataHelper;

    private Printinvoice $plugin;

    protected function setUp(): void
    {
        $this->registry = $this->createMock(Registry::class);
        $this->url = $this->createMock(UrlInterface::class);
        $this->dataHelper = $this->createMock(Data::class);
        $this->plugin = new Printinvoice($this->registry, $this->url, $this->dataHelper);
    }

    private function invoice(): Invoice&MockObject
    {
        $order = $this->createMock(Order::class);
        $order->method('getId')->willReturn(21);
        $invoice = $this->createMock(Invoice::class);
        $invoice->method('getId')->willReturn(42);
        $invoice->method('getOrder')->willReturn($order);
        $this->registry->method('registry')->with('current_invoice')->willReturn($invoice);

        return $invoice;
    }

    public function testGetInvoiceReadsCurrentInvoiceFromRegistry(): void
    {
        $invoice = $this->invoice();

        $this->assertSame($invoice, $this->plugin->getInvoice());
    }

    public function testPrintUrlIsKeptWhenModuleIsDisabled(): void
    {
        $this->dataHelper->method('isEnable')->willReturn(false);
        $this->dataHelper->expects($this->never())->method('getTemplateStatus');

        $this->assertSame('http://admin/default', $this->plugin->afterGetPrintUrl(new \stdClass(), 'http://admin/default'));
    }

    public function testPrintUrlIsKeptWhenNoTemplateMatchesInvoice(): void
    {
        $this->invoice();
        $this->dataHelper->method('isEnable')->willReturn(true);
        $this->dataHelper->method('getTemplateStatus')->willReturn(new DataObject());
        $this->url->expects($this->never())->method('getUrl');

        $this->assertSame('http://admin/default', $this->plugin->afterGetPrintUrl(new \stdClass(), 'http://admin/default'));
    }

    public function testPrintUrlPointsToPdfControllerWhenTemplateMatches(): void
    {
        $invoice = $this->invoice();
        $this->dataHelper->method('isEnable')->willReturn(true);
        $this->dataHelper->expects($this->once())
            ->method('getTemplateStatus')
            ->with($invoice)
            ->willReturn(new DataObject(['id' => 3]));
        $this->url->expects($this->once())
            ->method('getUrl')
            ->with('pdfgenerator/*/printpdf', ['template_id' => 3, 'order_id' => 21, 'invoice_id' => 42])
            ->willReturn('http://admin/printpdf');

        $this->assertSame('http://admin/printpdf', $this->plugin->afterGetPrintUrl(new \stdClass(), 'http://admin/default'));
    }

    public function testPrintPdfBuildsUrlWithTemplateOrderAndInvoiceIds(): void
    {
        $this->invoice();
        $this->url->expects($this->once())
            ->method('getUrl')
            ->with('pdfgenerator/*/printpdf', ['template_id' => 9, 'order_id' => 21, 'invoice_id' => 42])
            ->willReturn('http://admin/printpdf/9');

        $this->assertSame('http://admin/printpdf/9', $this->plugin->printPDF(new DataObject(['id' => 9])));
    }
}
