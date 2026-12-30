<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Block\Adminhtml\Pdfgenerator\Edit;

use Eadesigndev\Pdfgenerator\Block\Adminhtml\Pdfgenerator\Edit\GenericButton;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\ButtonFixtureTrait;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\ObjectAccessTrait;
use PHPUnit\Framework\TestCase;

class GenericButtonTest extends TestCase
{
    use ButtonFixtureTrait;
    use ObjectAccessTrait;

    private function button(bool $allowed = true, ?int $templateId = null): GenericButton
    {
        $this->prepareButtonDependencies($allowed, $templateId);

        return new class ($this->context, $this->registry) extends GenericButton {
        };
    }

    public function testReturnsTemplateIdFromRegisteredTemplate(): void
    {
        $this->assertSame(7, $this->button(true, 7)->getTemplateId());
    }

    public function testReturnsNullTemplateIdForNewTemplate(): void
    {
        $this->assertNull($this->button()->getTemplateId());
    }

    public function testBuildsUrlThroughUrlBuilder(): void
    {
        $button = $this->button();
        $this->urlBuilder->expects($this->once())
            ->method('getUrl')
            ->with('*/*/edit', ['template_id' => 3])
            ->willReturn('http://admin/edit/3');

        $this->assertSame('http://admin/edit/3', $button->getUrl('*/*/edit', ['template_id' => 3]));
    }

    public function testUrlDefaultsToEmptyRouteAndParams(): void
    {
        $button = $this->button();
        $this->urlBuilder->expects($this->once())
            ->method('getUrl')
            ->with('', [])
            ->willReturn('http://admin/');

        $this->assertSame('http://admin/', $button->getUrl());
    }

    public function testActionIsAllowedWhenAuthorizationAllows(): void
    {
        $this->assertTrue($this->callMethod($this->button(true), '_isAllowedAction', ['Eadesigndev_Pdfgenerator::save']));
    }

    public function testActionIsDeniedWhenAuthorizationDenies(): void
    {
        $this->assertFalse($this->callMethod($this->button(false), '_isAllowedAction', ['any::resource']));
    }
}
