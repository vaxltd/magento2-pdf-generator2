<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Controller\Adminhtml\Templates;

use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Templates\MassDisable;
use Eadesigndev\Pdfgenerator\Model\Pdfgenerator;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\MassActionFixtureTrait;
use Magento\Framework\Controller\ResultFactory;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class MassDisableTest extends TestCase
{
    use MassActionFixtureTrait;

    public static function setUpBeforeClass(): void
    {
        self::declareCollectionFactory();
    }

    private function template(): Pdfgenerator&MockObject
    {
        return $this->getMockBuilder(Pdfgenerator::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['save'])
            ->addMethods(['setIsActive'])
            ->getMock();
    }

    public function testSetsStatusOfEveryFilteredTemplateAndReportsTotal(): void
    {
        $first = $this->template();
        $first->expects($this->once())->method('setIsActive')->with(false);
        $first->expects($this->once())->method('save');
        $second = $this->template();
        $second->expects($this->once())->method('setIsActive')->with(false);
        $second->expects($this->once())->method('save');
        $this->prepareMassAction([$first, $second]);
        $this->resultFactory->expects($this->once())->method('create')->with(ResultFactory::TYPE_REDIRECT);
        $this->messageManager->expects($this->once())
            ->method('addSuccessMessage')
            ->with($this->callback(
                static fn ($message) => (string)$message === 'A total of 2 record(s) have been disabled.'
            ));
        $this->redirect->expects($this->once())->method('setPath')->with('*/*/');

        $controller = new MassDisable($this->context, $this->filter, $this->collectionFactory);

        $this->assertSame($this->redirect, $controller->execute());
    }

    public function testEmptySelectionChangesNothing(): void
    {
        $this->prepareMassAction([]);
        $this->messageManager->expects($this->once())
            ->method('addSuccessMessage')
            ->with($this->callback(
                static fn ($message) => (string)$message === 'A total of 0 record(s) have been disabled.'
            ));

        $controller = new MassDisable($this->context, $this->filter, $this->collectionFactory);

        $this->assertSame($this->redirect, $controller->execute());
    }
}
