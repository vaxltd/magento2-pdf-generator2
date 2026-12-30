<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Model;

use Eadesigndev\Pdfgenerator\Model\Pdfgenerator;
use Eadesigndev\Pdfgenerator\Model\ResourceModel\Pdfgenerator as PdfgeneratorResource;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\ObjectAccessTrait;
use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb;
use PHPUnit\Framework\TestCase;

class PdfgeneratorTest extends TestCase
{
    use ObjectAccessTrait;

    public function testConstructBindsModelToPdfTemplateResource(): void
    {
        $resource = $this->createMock(AbstractDb::class);
        $resource->method('getIdFieldName')->willReturn('template_id');
        $model = $this->newWithoutConstructor(Pdfgenerator::class);
        $this->setProperty($model, '_resource', $resource, AbstractModel::class);

        $model->_construct();

        $this->assertSame(
            PdfgeneratorResource::class,
            $this->getProperty($model, '_resourceName', AbstractModel::class)
        );
        $this->assertSame('template_id', $this->getProperty($model, '_idFieldName', AbstractModel::class));
    }
}
