<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Block\Adminhtml\Pdfgenerator;

use Eadesigndev\Pdfgenerator\Block\Adminhtml\Pdfgenerator\Templates;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\ObjectAccessTrait;
use Magento\Backend\Block\Template as BackendTemplate;
use Magento\Backend\Block\Widget\Button\ButtonList;
use Magento\Backend\Block\Widget\Container;
use Magento\Framework\AuthorizationInterface;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\AbstractBlock;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class TemplatesTest extends TestCase
{
    use ObjectAccessTrait;

    private ButtonList&MockObject $buttonList;

    private AuthorizationInterface&MockObject $authorization;

    private function block(): Templates
    {
        $this->buttonList = $this->createMock(ButtonList::class);
        $this->authorization = $this->createMock(AuthorizationInterface::class);
        $urlBuilder = $this->createMock(UrlInterface::class);
        $urlBuilder->method('getUrl')->willReturnCallback(
            static fn (string $route) => 'http://admin/' . $route
        );
        $block = $this->newWithoutConstructor(Templates::class);
        $this->setProperty($block, 'buttonList', $this->buttonList, Container::class);
        $this->setProperty($block, '_urlBuilder', $urlBuilder, AbstractBlock::class);
        $this->setProperty($block, '_authorization', $this->authorization, BackendTemplate::class);

        return $block;
    }

    public function testConstructInitialisesGridContainerTexts(): void
    {
        $block = $this->block();

        $block->_construct();

        $this->assertSame('adminhtml_pdfgenerator', $this->getProperty($block, '_controller'));
        $this->assertSame('Eadesigndev_Pdfgenerator', $this->getProperty($block, '_blockGroup'));
        $this->assertSame('PDF Templates', (string)$this->getProperty($block, '_headerText'));
        $this->assertSame('Add New Template', (string)$this->getProperty($block, '_addButtonLabel'));
    }

    public function testConstructAddsTemplateApplyButton(): void
    {
        $block = $this->block();
        $this->buttonList->expects($this->exactly(2))
            ->method('add')
            ->willReturnCallback(function (string $id, array $data) {
                if ($id === 'template_apply') {
                    $this->assertSame('Template', (string)$data['label']);
                    $this->assertSame("location.href='http://admin/pdfgenerator/*/template'", $data['onclick']);
                    $this->assertSame('apply', $data['class']);
                }
            });

        $block->_construct();
    }

    public function testIsAllowedActionDelegatesToAuthorization(): void
    {
        $block = $this->block();
        $this->authorization->expects($this->exactly(2))
            ->method('isAllowed')
            ->with('Eadesigndev_Pdfgenerator::save')
            ->willReturnOnConsecutiveCalls(true, false);

        $this->assertTrue($block->_isAllowedAction('Eadesigndev_Pdfgenerator::save'));
        $this->assertFalse($block->_isAllowedAction('Eadesigndev_Pdfgenerator::save'));
    }
}
