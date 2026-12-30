<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Controller\Adminhtml\Templates;

use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Templates;
use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Templates\Delete;
use Eadesigndev\Pdfgenerator\Model\PdfgeneratorRepository;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\AdminContextFixtureTrait;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\PageFactory;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class DeleteTest extends TestCase
{
    use AdminContextFixtureTrait;

    private PdfgeneratorRepository&MockObject $repository;

    private Delete $controller;

    protected function setUp(): void
    {
        $this->buildAdminContext();
        $this->repository = $this->createMock(PdfgeneratorRepository::class);
        $this->controller = new Delete(
            $this->context,
            $this->createMock(PageFactory::class),
            $this->createMock(Registry::class),
            $this->repository
        );
    }

    public function testDeletesTemplateAndRedirectsToGrid(): void
    {
        $this->request->method('getParam')->with('template_id')->willReturn('5');
        $this->repository->expects($this->once())->method('deleteById')->with('5');
        $this->messageManager->expects($this->once())
            ->method('addSuccessMessage')
            ->with($this->callback(static fn ($message) => (string)$message === 'The template has been deleted.'));
        $this->redirect->expects($this->once())->method('setPath')->with('*/*/');

        $this->assertSame($this->redirect, $this->controller->execute());
    }

    public function testFailedDeleteReportsErrorAndRedirectsToEditPage(): void
    {
        $this->request->method('getParam')->with('template_id')->willReturn('5');
        $this->repository->method('deleteById')->willThrowException(new \RuntimeException('Cannot delete'));
        $this->messageManager->expects($this->never())->method('addSuccessMessage');
        $this->messageManager->expects($this->once())->method('addErrorMessage')->with('Cannot delete');
        $this->redirect->expects($this->once())->method('setPath')->with('*/*/edit', ['template_id' => '5']);

        $this->assertSame($this->redirect, $this->controller->execute());
    }

    public function testMissingTemplateIdReportsErrorAndRedirectsToGrid(): void
    {
        $this->request->method('getParam')->with('template_id')->willReturn(null);
        $this->repository->expects($this->never())->method('deleteById');
        $this->messageManager->expects($this->once())
            ->method('addErrorMessage')
            ->with($this->callback(static fn ($message) => (string)$message === 'We can\'t find a post to delete.'));
        $this->redirect->expects($this->once())->method('setPath')->with('*/*/');

        $this->assertSame($this->redirect, $this->controller->execute());
    }

    public function testAccessRequiresSavePermission(): void
    {
        $this->authorization->expects($this->once())
            ->method('isAllowed')
            ->with(Templates::ADMIN_RESOURCE_SAVE)
            ->willReturn(true);

        $this->assertTrue($this->controller->_isAllowed());
    }
}
