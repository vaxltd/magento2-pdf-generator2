<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Controller\Adminhtml\Templates;

use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Templates;
use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Templates\MassAction;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\MassActionFixtureTrait;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\ObjectAccessTrait;
use PHPUnit\Framework\TestCase;

class MassActionTest extends TestCase
{
    use MassActionFixtureTrait;
    use ObjectAccessTrait;

    public static function setUpBeforeClass(): void
    {
        self::declareCollectionFactory();
    }

    private function controller(): MassAction
    {
        $this->prepareMassAction([]);

        return new class ($this->context, $this->filter, $this->collectionFactory) extends MassAction {
            public function execute()
            {
                return null;
            }
        };
    }

    public function testConstructorKeepsFilterAndCollectionFactory(): void
    {
        $controller = $this->controller();

        $this->assertSame($this->filter, $controller->filter);
        $this->assertSame($this->collectionFactory, $controller->templateCollectionFactory);
    }

    public function testAccessRequiresSavePermission(): void
    {
        $controller = $this->controller();
        $this->authorization->expects($this->once())
            ->method('isAllowed')
            ->with(Templates::ADMIN_RESOURCE_SAVE)
            ->willReturn(true);

        $this->assertTrue($this->callMethod($controller, '_isAllowed'));
    }
}
