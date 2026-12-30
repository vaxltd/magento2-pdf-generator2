<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Block\Adminhtml\Pdfgenerator\Edit;

use Eadesigndev\Pdfgenerator\Block\Adminhtml\Pdfgenerator\Edit\BackButton;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\ButtonFixtureTrait;
use PHPUnit\Framework\TestCase;

class BackButtonTest extends TestCase
{
    use ButtonFixtureTrait;

    public function testBackUrlPointsToTemplateGrid(): void
    {
        $button = $this->buildButton(BackButton::class, true);
        $this->urlBuilder->expects($this->once())
            ->method('getUrl')
            ->with('*/*/', [])
            ->willReturn('http://admin/pdfgenerator/templates/');

        $this->assertSame('http://admin/pdfgenerator/templates/', $button->getBackUrl());
    }

    public function testButtonDataRedirectsToBackUrl(): void
    {
        $button = $this->buildButton(BackButton::class, true);
        $this->urlBuilder->method('getUrl')->willReturn('http://admin/grid/');

        $data = $button->getButtonData();

        $this->assertSame('Back', (string)$data['label']);
        $this->assertSame("location.href = 'http://admin/grid/';", $data['on_click']);
        $this->assertSame('back', $data['class']);
        $this->assertSame(10, $data['sort_order']);
    }
}
