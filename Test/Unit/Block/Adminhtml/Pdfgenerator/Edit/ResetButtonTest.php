<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Block\Adminhtml\Pdfgenerator\Edit;

use Eadesigndev\Pdfgenerator\Block\Adminhtml\Pdfgenerator\Edit\ResetButton;
use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Templates;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\ButtonFixtureTrait;
use PHPUnit\Framework\TestCase;

class ResetButtonTest extends TestCase
{
    use ButtonFixtureTrait;

    public function testAllowedUserGetsResetButton(): void
    {
        $button = $this->buildButton(ResetButton::class, true);
        $this->authorization->expects($this->once())
            ->method('isAllowed')
            ->with(Templates::ADMIN_RESOURCE_SAVE)
            ->willReturn(true);

        $data = $button->getButtonData();

        $this->assertSame('Reset', (string)$data['label']);
        $this->assertSame('reset', $data['class']);
        $this->assertSame('location.reload();', $data['on_click']);
        $this->assertSame(30, $data['sort_order']);
    }

    public function testDeniedUserGetsNoResetButton(): void
    {
        $this->assertSame([], $this->buildButton(ResetButton::class, false)->getButtonData());
    }
}
