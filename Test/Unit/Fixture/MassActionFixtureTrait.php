<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Fixture;

use Eadesigndev\Pdfgenerator\Model\Pdfgenerator;
use Eadesigndev\Pdfgenerator\Model\ResourceModel\Pdfgenerator\Collection;
use Eadesigndev\Pdfgenerator\Model\ResourceModel\Pdfgenerator\CollectionFactory;
use Magento\Ui\Component\MassAction\Filter;
use PHPUnit\Framework\MockObject\MockObject;

trait MassActionFixtureTrait
{
    use AdminContextFixtureTrait;
    use FactoryAliasTrait;

    protected Filter&MockObject $filter;

    protected CollectionFactory&MockObject $collectionFactory;

    protected Collection&MockObject $filteredCollection;

    protected static function declareCollectionFactory(): void
    {
        self::declareFactoryClass(CollectionFactory::class);
    }

    /**
     * @param Pdfgenerator[] $items
     */
    protected function prepareMassAction(array $items): void
    {
        $this->buildAdminContext();
        $source = $this->createMock(Collection::class);
        $this->filteredCollection = $this->createMock(Collection::class);
        $this->filteredCollection->method('getSize')->willReturn(count($items));
        $this->filteredCollection->method('getIterator')->willReturn(new \ArrayIterator($items));
        $this->collectionFactory = $this->getMockBuilder(CollectionFactory::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['create'])
            ->getMock();
        $this->collectionFactory->method('create')->willReturn($source);
        $this->filter = $this->createMock(Filter::class);
        $this->filter->method('getCollection')->with($source)->willReturn($this->filteredCollection);
    }
}
