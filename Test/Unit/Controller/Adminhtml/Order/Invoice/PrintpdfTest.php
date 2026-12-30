<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Controller\Adminhtml\Order\Invoice;

use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Order\Invoice\Printpdf;
use Eadesigndev\Pdfgenerator\Helper\Pdf;
use Eadesigndev\Pdfgenerator\Model\Pdfgenerator;
use Eadesigndev\Pdfgenerator\Model\PdfgeneratorRepository;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\AdminContextFixtureTrait;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\FactoryAliasTrait;
use Magento\Backend\Model\View\Result\Forward;
use Magento\Backend\Model\View\Result\ForwardFactory;
use Magento\Email\Model\Template\Config;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\App\Response\Http\FileFactory;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Registry;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Magento\Sales\Model\Order\Invoice;
use Magento\Sales\Model\Order\InvoiceRepository;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class PrintpdfTest extends TestCase
{
    use AdminContextFixtureTrait;
    use FactoryAliasTrait;

    private PdfgeneratorRepository&MockObject $templateRepository;

    private InvoiceRepository&MockObject $invoiceRepository;

    private Pdf&MockObject $helper;

    private DateTime&MockObject $dateTime;

    private FileFactory&MockObject $fileFactory;

    private Forward&MockObject $forward;

    private Printpdf $controller;

    public static function setUpBeforeClass(): void
    {
        self::declareFactoryClass(ForwardFactory::class);
    }

    protected function setUp(): void
    {
        $this->buildAdminContext();
        $this->templateRepository = $this->createMock(PdfgeneratorRepository::class);
        $this->invoiceRepository = $this->createMock(InvoiceRepository::class);
        $this->helper = $this->createMock(Pdf::class);
        $this->dateTime = $this->createMock(DateTime::class);
        $this->fileFactory = $this->createMock(FileFactory::class);
        $this->forward = $this->createMock(Forward::class);
        $this->forward->method('forward')->willReturnSelf();
        $forwardFactory = $this->getMockBuilder(ForwardFactory::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['create'])
            ->getMock();
        $forwardFactory->method('create')->willReturn($this->forward);
        $this->controller = new Printpdf(
            $this->context,
            $this->createMock(Registry::class),
            $this->createMock(Config::class),
            $this->createMock(JsonFactory::class),
            $this->helper,
            $this->dateTime,
            $this->fileFactory,
            $forwardFactory,
            $this->templateRepository,
            $this->invoiceRepository
        );
    }

    private function requestParams(?string $templateId, ?string $invoiceId): void
    {
        $this->request->method('getParam')->willReturnMap([
            ['template_id', null, $templateId],
            ['invoice_id', null, $invoiceId],
        ]);
    }

    public function testMissingTemplateIdForwardsToNoRoute(): void
    {
        $this->requestParams(null, '9');
        $this->templateRepository->expects($this->never())->method('getById');
        $this->forward->expects($this->once())->method('forward')->with('noroute');

        $this->assertSame($this->forward, $this->controller->execute());
    }

    public function testUnknownTemplateForwardsToNoRoute(): void
    {
        $this->requestParams('3', '9');
        $this->templateRepository->method('getById')->with('3')->willReturn(null);
        $this->invoiceRepository->expects($this->never())->method('get');
        $this->forward->expects($this->once())->method('forward')->with('noroute');

        $this->assertSame($this->forward, $this->controller->execute());
    }

    public function testMissingInvoiceIdForwardsToNoRoute(): void
    {
        $this->requestParams('3', null);
        $this->templateRepository->method('getById')->willReturn($this->createMock(Pdfgenerator::class));
        $this->invoiceRepository->expects($this->never())->method('get');
        $this->forward->expects($this->once())->method('forward')->with('noroute');

        $this->assertSame($this->forward, $this->controller->execute());
    }

    public function testUnknownInvoiceForwardsToNoRoute(): void
    {
        $this->requestParams('3', '9');
        $this->templateRepository->method('getById')->willReturn($this->createMock(Pdfgenerator::class));
        $this->invoiceRepository->method('get')->with('9')->willReturn(null);
        $this->helper->expects($this->never())->method('template2Pdf');
        $this->forward->expects($this->once())->method('forward')->with('noroute');

        $this->assertSame($this->forward, $this->controller->execute());
    }

    public function testBuildsPdfOfInvoiceAndReturnsItAsDownload(): void
    {
        $this->requestParams('3', '9');
        $template = $this->createMock(Pdfgenerator::class);
        $invoice = $this->createMock(Invoice::class);
        $this->templateRepository->method('getById')->with('3')->willReturn($template);
        $this->invoiceRepository->method('get')->with('9')->willReturn($invoice);
        $this->helper->expects($this->once())->method('setInvoice')->with($invoice);
        $this->helper->expects($this->once())->method('setTemplate')->with($template);
        $this->helper->expects($this->once())
            ->method('template2Pdf')
            ->willReturn(['filename' => 'invoice-100-', 'filestream' => '%PDF-1.4']);
        $this->dateTime->expects($this->once())->method('date')->with('Y-m-d_H-i-s')->willReturn('2026-01-02_03-04-05');
        $download = new \stdClass();
        $this->fileFactory->expects($this->once())
            ->method('create')
            ->with('invoice-100-2026-01-02_03-04-05.pdf', '%PDF-1.4', DirectoryList::VAR_DIR, 'application/pdf')
            ->willReturn($download);
        $this->forward->expects($this->never())->method('forward');

        $this->assertSame($download, $this->controller->execute());
    }
}
