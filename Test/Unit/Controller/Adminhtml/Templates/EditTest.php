<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Controller\Adminhtml\Templates;

use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Templates\Edit;
use Eadesigndev\Pdfgenerator\Model\Pdfgenerator;
use Eadesigndev\Pdfgenerator\Model\PdfgeneratorFactory;
use Eadesigndev\Pdfgenerator\Model\PdfgeneratorRepository;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\AdminContextFixtureTrait;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\ObjectAccessTrait;
use Magento\Backend\Model\View\Result\Page;
use Magento\Framework\Registry;
use Magento\Framework\View\Page\Config;
use Magento\Framework\View\Page\Title;
use Magento\Framework\View\Result\PageFactory;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class EditTest extends TestCase
{
    use AdminContextFixtureTrait;
    use ObjectAccessTrait;

    private PdfgeneratorRepository&MockObject $repository;

    private PdfgeneratorFactory&MockObject $templateFactory;

    private Registry&MockObject $registry;

    private Page&MockObject $page;

    private Title&MockObject $title;

    private Edit $controller;

    protected function setUp(): void
    {
        $this->buildAdminContext();
        $this->repository = $this->createMock(PdfgeneratorRepository::class);
        $this->templateFactory = $this->createMock(PdfgeneratorFactory::class);
        $this->registry = $this->createMock(Registry::class);
        $this->title = $this->createMock(Title::class);
        $config = $this->createMock(Config::class);
        $config->method('getTitle')->willReturn($this->title);
        $this->page = $this->createMock(Page::class);
        $this->page->method('setActiveMenu')->willReturnSelf();
        $this->page->method('addBreadcrumb')->willReturnSelf();
        $this->page->method('getConfig')->willReturn($config);
        $pageFactory = $this->createMock(PageFactory::class);
        $pageFactory->method('create')->willReturn($this->page);
        $this->controller = new Edit(
            $this->context,
            $pageFactory,
            $this->registry,
            $this->repository,
            $this->templateFactory
        );
    }

    private function template(?int $id, string $name = ''): Pdfgenerator&MockObject
    {
        $template = $this->getMockBuilder(Pdfgenerator::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['getId', 'getData', 'setData'])
            ->addMethods(['getTemplateName'])
            ->getMock();
        $template->method('getId')->willReturn($id);
        $template->method('getData')->with('template_id')->willReturn($id);
        $template->method('getTemplateName')->willReturn($name);

        return $template;
    }

    private function captureTitles(): \stdClass
    {
        $titles = new \stdClass();
        $titles->items = [];
        $this->title->method('prepend')->willReturnCallback(
            static function ($text) use ($titles) {
                $titles->items[] = (string)$text;
            }
        );

        return $titles;
    }

    public function testMissingTemplateRedirectsToGridWithError(): void
    {
        $this->request->method('getParam')->with('template_id')->willReturn('12');
        $this->repository->method('getById')->with('12')->willReturn($this->template(null));
        $this->messageManager->expects($this->once())
            ->method('addErrorMessage')
            ->with($this->callback(static fn ($message) => (string)$message === 'This post no longer exists.'));
        $this->redirect->expects($this->once())->method('setPath')->with('*/*/');
        $this->registry->expects($this->never())->method('register');

        $this->assertSame($this->redirect, $this->controller->execute());
    }

    public function testExistingTemplateIsRegisteredAndTitledWithItsName(): void
    {
        $template = $this->template(12, 'Invoice');
        $titles = $this->captureTitles();
        $this->request->method('getParam')->with('template_id')->willReturn('12');
        $this->repository->method('getById')->with('12')->willReturn($template);
        $this->session->method('getFormData')->with(true)->willReturn([]);
        $template->expects($this->never())->method('setData');
        $this->templateFactory->expects($this->never())->method('create');
        $this->registry->expects($this->once())->method('register')->with('pdfgenerator_template', $template);

        $this->assertSame($this->page, $this->controller->execute());
        $this->assertSame(['Template', 'Template Invoice'], $titles->items);
    }

    public function testNewTemplateIsCreatedAndTitledAsNew(): void
    {
        $template = $this->template(null);
        $titles = $this->captureTitles();
        $this->request->method('getParam')->with('template_id')->willReturn(null);
        $this->templateFactory->expects($this->once())->method('create')->willReturn($template);
        $this->repository->expects($this->never())->method('getById');
        $this->session->method('getFormData')->with(true)->willReturn(null);
        $this->registry->expects($this->once())->method('register')->with('pdfgenerator_template', $template);

        $this->assertSame($this->page, $this->controller->execute());
        $this->assertSame(['Template', 'New Template'], $titles->items);
    }

    public function testSessionFormDataIsRestoredIntoTemplate(): void
    {
        $template = $this->template(null);
        $this->request->method('getParam')->with('template_id')->willReturn(null);
        $this->templateFactory->method('create')->willReturn($template);
        $this->session->method('getFormData')->with(true)->willReturn(['template_name' => 'Draft']);
        $template->expects($this->once())->method('setData')->with(['template_name' => 'Draft']);

        $this->controller->execute();
    }

    public function testInitActionSetsActiveMenuAndBreadcrumbs(): void
    {
        $page = $this->createMock(Page::class);
        $page->expects($this->once())
            ->method('setActiveMenu')
            ->with('Eadesigndev_Pdfgenerator::template_list')
            ->willReturnSelf();
        $page->expects($this->exactly(2))->method('addBreadcrumb')->willReturnSelf();
        $pageFactory = $this->createMock(PageFactory::class);
        $pageFactory->method('create')->willReturn($page);
        $this->setProperty($this->controller, 'resultPageFactory', $pageFactory, Edit::class);

        $this->assertSame($page, $this->callMethod($this->controller, '_initAction'));
    }

    public function testAccessIsCheckedAgainstAdminResource(): void
    {
        $this->authorization->expects($this->once())
            ->method('isAllowed')
            ->with(Edit::ADMIN_RESOURCE)
            ->willReturn(true);

        $this->assertTrue($this->callMethod($this->controller, '_isAllowed'));
    }
}
