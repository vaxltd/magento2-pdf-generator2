<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Controller\Adminhtml\Templates;

use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Templates;
use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Templates\Index;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\AdminContextFixtureTrait;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\ObjectAccessTrait;
use Magento\Backend\Model\View\Result\Page;
use Magento\Framework\Registry;
use Magento\Framework\View\Page\Config;
use Magento\Framework\View\Page\Title;
use Magento\Framework\View\Result\PageFactory;
use PHPUnit\Framework\TestCase;

class IndexTest extends TestCase
{
    use AdminContextFixtureTrait;
    use ObjectAccessTrait;

    private function controller(?Page $page = null): Index
    {
        $this->buildAdminContext();
        $pageFactory = $this->createMock(PageFactory::class);
        $pageFactory->method('create')->willReturn($page);

        return new Index($this->context, $this->createMock(Registry::class), $pageFactory);
    }

    public function testExecuteBuildsGridPageWithTitleAndBreadcrumb(): void
    {
        $title = $this->createMock(Title::class);
        $title->expects($this->once())->method('prepend')->with($this->callback(
            static fn ($text) => (string)$text === 'EaDesign PDF Generator Templates'
        ));
        $config = $this->createMock(Config::class);
        $config->method('getTitle')->willReturn($title);
        $page = $this->createMock(Page::class);
        $page->expects($this->once())
            ->method('setActiveMenu')
            ->with('Eadesigndev_Pdfgenerator::template_list')
            ->willReturnSelf();
        $page->expects($this->once())->method('addBreadcrumb')->willReturnSelf();
        $page->method('getConfig')->willReturn($config);

        $this->assertSame($page, $this->controller($page)->execute());
    }

    public function testAccessRequiresViewPermission(): void
    {
        $controller = $this->controller();
        $this->authorization->expects($this->once())
            ->method('isAllowed')
            ->with(Templates::ADMIN_RESOURCE_VIEW)
            ->willReturn(false);

        $this->assertFalse($this->callMethod($controller, '_isAllowed'));
    }
}
