<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Controller\Adminhtml\Templates;

use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Templates;
use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Templates\PdfDataProcessor;
use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Templates\Save;
use Eadesigndev\Pdfgenerator\Model\Pdfgenerator;
use Eadesigndev\Pdfgenerator\Model\PdfgeneratorFactory;
use Eadesigndev\Pdfgenerator\Model\PdfgeneratorRepository;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\AdminContextFixtureTrait;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\ObjectAccessTrait;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Phrase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class SaveTest extends TestCase
{
    use AdminContextFixtureTrait;
    use ObjectAccessTrait;

    private PdfDataProcessor&MockObject $dataProcessor;

    private DataPersistorInterface&MockObject $dataPersistor;

    private PdfgeneratorRepository&MockObject $repository;

    private PdfgeneratorFactory&MockObject $templateFactory;

    private Pdfgenerator&MockObject $template;

    private \stdClass $setDataCalls;

    private Save $controller;

    protected function setUp(): void
    {
        $this->buildAdminContext();
        $this->dataProcessor = $this->createMock(PdfDataProcessor::class);
        $this->dataProcessor->method('validateRequireEntry')->willReturnArgument(0);
        $this->dataPersistor = $this->createMock(DataPersistorInterface::class);
        $this->repository = $this->createMock(PdfgeneratorRepository::class);
        $this->templateFactory = $this->createMock(PdfgeneratorFactory::class);
        $this->setDataCalls = new \stdClass();
        $this->setDataCalls->calls = [];
        $spy = $this->setDataCalls;
        $this->template = $this->getMockBuilder(Pdfgenerator::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['setData'])
            ->addMethods(['getTemplateId'])
            ->getMock();
        $this->template->method('getTemplateId')->willReturn(11);
        $this->template->method('setData')->willReturnCallback(
            function (...$arguments) use ($spy) {
                $spy->calls[] = $arguments;

                return $this->template;
            }
        );
        $this->controller = new Save(
            $this->context,
            $this->dataProcessor,
            $this->dataPersistor,
            $this->repository,
            $this->templateFactory
        );
    }

    private function postWith(array $data, ?string $id = null, ?string $back = null): void
    {
        $this->request->method('getPostValue')->willReturn($data);
        $this->request->method('getParam')->willReturnMap([
            ['template_id', null, $id],
            ['back', null, $back],
        ]);
    }

    public function testEmptyPostRedirectsToGridWithoutSaving(): void
    {
        $this->request->method('getPostValue')->willReturn([]);
        $this->repository->expects($this->never())->method('save');
        $this->redirect->expects($this->once())->method('setPath')->with('*/*/');

        $this->assertSame($this->redirect, $this->controller->execute());
    }

    public function testNewTemplateIsCreatedFromPostWithEnabledStatusAndSaved(): void
    {
        $this->postWith(['template_name' => 'Invoice', 'is_active' => 'true', 'template_id' => '']);
        $this->templateFactory->expects($this->once())->method('create')->willReturn($this->template);
        $this->repository->expects($this->never())->method('getById');
        $this->dataProcessor->method('validate')->willReturn(true);
        $this->repository->expects($this->once())->method('save')->with($this->template);
        $this->messageManager->expects($this->once())
            ->method('addSuccessMessage')
            ->with($this->callback(static fn ($message) => (string)$message === 'You saved the template.'));
        $this->dataPersistor->expects($this->once())->method('clear')->with('pdfgenerator_template');
        $this->redirect->expects($this->once())->method('setPath')->with('*/*/');

        $this->assertSame($this->redirect, $this->controller->execute());
        $this->assertSame(['template_name' => 'Invoice', 'is_active' => 1], $this->setDataCalls->calls[0][0]);
        $this->assertSame('update_time', $this->setDataCalls->calls[1][0]);
        $this->assertIsInt($this->setDataCalls->calls[1][1]);
    }

    public function testExistingTemplateIsLoadedAndKeepsItsId(): void
    {
        $this->postWith(['template_name' => 'Invoice', 'is_active' => '0', 'template_id' => '11'], '11');
        $this->repository->expects($this->once())->method('getById')->with('11')->willReturn($this->template);
        $this->templateFactory->expects($this->never())->method('create');
        $this->dataProcessor->method('validate')->willReturn(true);

        $this->controller->execute();

        $this->assertSame(
            ['template_name' => 'Invoice', 'is_active' => '0', 'template_id' => '11'],
            $this->setDataCalls->calls[0][0]
        );
    }

    public function testSaveAndContinueRedirectsBackToEditPage(): void
    {
        $this->postWith(['template_name' => 'Invoice'], '11', '1');
        $this->repository->method('getById')->willReturn($this->template);
        $this->dataProcessor->method('validate')->willReturn(true);
        $this->redirect->expects($this->once())
            ->method('setPath')
            ->with('*/*/edit', ['template_id' => 11, '_current' => true]);

        $this->assertSame($this->redirect, $this->controller->execute());
    }

    public function testInvalidDataRedirectsBackToEditPageWithoutSaving(): void
    {
        $this->postWith(['template_name' => 'Invoice'], '11');
        $this->repository->method('getById')->willReturn($this->template);
        $this->dataProcessor->method('validate')->willReturn(false);
        $this->repository->expects($this->never())->method('save');
        $this->redirect->expects($this->once())
            ->method('setPath')
            ->with('*/*/edit', ['template_id' => 11, '_current' => true]);

        $this->assertSame($this->redirect, $this->controller->execute());
    }

    public function testLocalizedSaveErrorKeepsFormDataAndReturnsToEditPage(): void
    {
        $data = ['template_name' => 'Invoice'];
        $this->postWith($data, '11');
        $persistedData = $data + ['template_id' => null];
        $this->repository->method('getById')->willReturn($this->template);
        $this->dataProcessor->method('validate')->willReturn(true);
        $this->repository->method('save')->willThrowException(new LocalizedException(new Phrase('Name is taken')));
        $this->messageManager->expects($this->once())->method('addErrorMessage')->with('Name is taken');
        $this->messageManager->expects($this->never())->method('addExceptionMessage');
        $this->dataPersistor->expects($this->once())->method('set')->with('pdfgenerator_template', $persistedData);
        $this->redirect->expects($this->once())->method('setPath')->with('*/*/edit', ['template_id' => '11']);

        $this->assertSame($this->redirect, $this->controller->execute());
    }

    public function testUnexpectedSaveErrorIsReportedAndFormDataKept(): void
    {
        $data = ['template_name' => 'Invoice'];
        $this->postWith($data, '11');
        $persistedData = $data + ['template_id' => null];
        $this->repository->method('getById')->willReturn($this->template);
        $this->dataProcessor->method('validate')->willReturn(true);
        $exception = new \RuntimeException('Database is down');
        $this->repository->method('save')->willThrowException($exception);
        $this->messageManager->expects($this->once())
            ->method('addExceptionMessage')
            ->with(
                $exception,
                $this->callback(
                    static fn ($message) => (string)$message === 'Something went wrong while saving the template.'
                )
            );
        $this->messageManager->expects($this->never())->method('addErrorMessage');
        $this->dataPersistor->expects($this->once())->method('set')->with('pdfgenerator_template', $persistedData);

        $this->assertSame($this->redirect, $this->controller->execute());
    }

    public function testAccessRequiresViewPermission(): void
    {
        $this->authorization->expects($this->once())
            ->method('isAllowed')
            ->with(Templates::ADMIN_RESOURCE_VIEW)
            ->willReturn(true);

        $this->assertTrue($this->callMethod($this->controller, '_isAllowed'));
    }
}
