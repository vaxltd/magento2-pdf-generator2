<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Controller\Adminhtml\Templates;

use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Templates\MassDelete;
use Eadesigndev\Pdfgenerator\Model\Pdfgenerator;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\MassActionFixtureTrait;
use Magento\Framework\Controller\ResultFactory;
use PHPUnit\Framework\TestCase;

class MassDeleteTest extends TestCase
{
    use MassActionFixtureTrait;

    public static function setUpBeforeClass(): void
    {
        self::declareCollectionFactory();
    }

    public function testDeletesEveryFilteredTemplateAndReportsTotal(): void
    {
        $first = $this->createMock(Pdfgenerator::class);
        $first->expects($this->once())->method('delete');
        $second = $this->createMock(Pdfgenerator::class);
        $second->expects($this->once())->method('delete');
        $this->prepareMassAction([$first, $second]);
        $this->resultFactory->expects($this->once())->method('create')->with(ResultFactory::TYPE_REDIRECT);
        $this->messageManager->expects($this->once())
            ->method('addSuccessMessage')
            ->with($this->callback(
                static fn ($message) => (string)$message === 'A total of 2 record(s) have been deleted.'
            ));
        $this->redirect->expects($this->once())->method('setPath')->with('*/*/');

        $controller = new MassDelete($this->context, $this->filter, $this->collectionFactory);

        $this->assertSame($this->redirect, $controller->execute());
    }

    public function testEmptySelectionDeletesNothing(): void
    {
        $this->prepareMassAction([]);
        $this->messageManager->expects($this->once())
            ->method('addSuccessMessage')
            ->with($this->callback(
                static fn ($message) => (string)$message === 'A total of 0 record(s) have been deleted.'
            ));

        $controller = new MassDelete($this->context, $this->filter, $this->collectionFactory);

        $this->assertSame($this->redirect, $controller->execute());
    }
}
