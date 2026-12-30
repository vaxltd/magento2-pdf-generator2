<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Controller\Adminhtml\Order;

use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Order\Abstractpdf;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\AdminContextFixtureTrait;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\ObjectAccessTrait;
use Magento\Email\Model\Template\Config;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Registry;
use PHPUnit\Framework\TestCase;

class AbstractpdfTest extends TestCase
{
    use AdminContextFixtureTrait;
    use ObjectAccessTrait;

    public function testConstructorKeepsCollaboratorsOfPdfControllers(): void
    {
        $this->buildAdminContext();
        $registry = $this->createMock(Registry::class);
        $config = $this->createMock(Config::class);
        $jsonFactory = $this->createMock(JsonFactory::class);

        $controller = new class ($this->context, $registry, $config, $jsonFactory) extends Abstractpdf {
            public function execute()
            {
                return null;
            }
        };

        $this->assertSame($jsonFactory, $controller->resultJsonFactory);
        $this->assertSame($registry, $this->getProperty($controller, 'coreRegistry', Abstractpdf::class));
        $this->assertSame($config, $this->getProperty($controller, 'emailConfig', Abstractpdf::class));
    }
}
