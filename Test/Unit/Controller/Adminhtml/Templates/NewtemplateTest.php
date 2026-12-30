<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Controller\Adminhtml\Templates;

use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Templates;
use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Templates\Newtemplate;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\AdminContextFixtureTrait;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\FactoryAliasTrait;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\ObjectAccessTrait;
use Magento\Backend\Model\View\Result\Forward;
use Magento\Backend\Model\View\Result\ForwardFactory;
use Magento\Framework\Registry;
use PHPUnit\Framework\TestCase;

class NewtemplateTest extends TestCase
{
    use AdminContextFixtureTrait;
    use FactoryAliasTrait;
    use ObjectAccessTrait;

    public static function setUpBeforeClass(): void
    {
        self::declareFactoryClass(ForwardFactory::class);
    }

    private function controller(?Forward $forward = null): Newtemplate
    {
        $this->buildAdminContext();
        $forwardFactory = $this->getMockBuilder(ForwardFactory::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['create'])
            ->getMock();
        $forwardFactory->method('create')->willReturn($forward);

        return new Newtemplate($this->context, $this->createMock(Registry::class), $forwardFactory);
    }

    public function testNewTemplateForwardsToEditAction(): void
    {
        $forward = $this->createMock(Forward::class);
        $forward->expects($this->once())->method('forward')->with('edit')->willReturnSelf();

        $this->assertSame($forward, $this->controller($forward)->execute());
    }

    public function testAccessRequiresViewPermission(): void
    {
        $controller = $this->controller();
        $this->authorization->expects($this->once())
            ->method('isAllowed')
            ->with(Templates::ADMIN_RESOURCE_VIEW)
            ->willReturn(true);

        $this->assertTrue($this->callMethod($controller, '_isAllowed'));
    }
}
