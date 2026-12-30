<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Block\Adminhtml\Pdfgenerator\Edit;

use Eadesigndev\Pdfgenerator\Block\Adminhtml\Pdfgenerator\Edit\SaveButton;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\ButtonFixtureTrait;
use PHPUnit\Framework\TestCase;

class SaveButtonTest extends TestCase
{
    use ButtonFixtureTrait;

    public function testAllowedUserGetsPrimarySaveButton(): void
    {
        $data = $this->buildButton(SaveButton::class, true)->getButtonData();

        $this->assertSame('Save Template', (string)$data['label']);
        $this->assertSame('save primary', $data['class']);
        $this->assertSame(['button' => ['event' => 'save']], $data['data_attribute']['mage-init']);
        $this->assertSame('save', $data['data_attribute']['form-role']);
        $this->assertSame(90, $data['sort_order']);
    }

    public function testDeniedUserGetsNoSaveButton(): void
    {
        $this->assertSame([], $this->buildButton(SaveButton::class, false)->getButtonData());
    }
}
