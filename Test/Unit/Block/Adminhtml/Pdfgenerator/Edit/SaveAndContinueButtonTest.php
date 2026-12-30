<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Block\Adminhtml\Pdfgenerator\Edit;

use Eadesigndev\Pdfgenerator\Block\Adminhtml\Pdfgenerator\Edit\SaveAndContinueButton;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\ButtonFixtureTrait;
use PHPUnit\Framework\TestCase;

class SaveAndContinueButtonTest extends TestCase
{
    use ButtonFixtureTrait;

    public function testAllowedUserGetsSaveAndContinueButton(): void
    {
        $data = $this->buildButton(SaveAndContinueButton::class, true)->getButtonData();

        $this->assertSame('Save and Continue Edit', (string)$data['label']);
        $this->assertSame('save', $data['class']);
        $this->assertSame(
            ['button' => ['event' => 'saveAndContinueEdit']],
            $data['data_attribute']['mage-init']
        );
        $this->assertSame(80, $data['sort_order']);
    }

    public function testDeniedUserGetsNoSaveAndContinueButton(): void
    {
        $this->assertSame([], $this->buildButton(SaveAndContinueButton::class, false)->getButtonData());
    }
}
