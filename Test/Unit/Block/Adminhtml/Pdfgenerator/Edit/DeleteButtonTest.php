<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Block\Adminhtml\Pdfgenerator\Edit;

use Eadesigndev\Pdfgenerator\Block\Adminhtml\Pdfgenerator\Edit\DeleteButton;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\ButtonFixtureTrait;
use PHPUnit\Framework\TestCase;

class DeleteButtonTest extends TestCase
{
    use ButtonFixtureTrait;

    public function testExistingTemplateGetsDeleteButtonWithConfirmation(): void
    {
        $button = $this->buildButton(DeleteButton::class, true, 5);
        $this->urlBuilder->expects($this->once())
            ->method('getUrl')
            ->with('*/*/delete', ['template_id' => 5])
            ->willReturn('http://admin/delete/5');

        $data = $button->getButtonData();

        $this->assertSame('Delete Template', (string)$data['label']);
        $this->assertSame('delete', $data['class']);
        $this->assertSame(20, $data['sort_order']);
        $this->assertSame(
            "deleteConfirm('Are you sure you want to do this?', 'http://admin/delete/5')",
            $data['on_click']
        );
    }

    public function testNewTemplateHasNoDeleteButton(): void
    {
        $this->assertSame([], $this->buildButton(DeleteButton::class, true, null)->getButtonData());
    }

    public function testUserWithoutSavePermissionHasNoDeleteButton(): void
    {
        $this->assertSame([], $this->buildButton(DeleteButton::class, false, 5)->getButtonData());
    }

    public function testDeleteUrlContainsTemplateId(): void
    {
        $button = $this->buildButton(DeleteButton::class, true, 9);
        $this->urlBuilder->method('getUrl')
            ->with('*/*/delete', ['template_id' => 9])
            ->willReturn('http://admin/delete/9');

        $this->assertSame('http://admin/delete/9', $button->getDeleteUrl());
    }
}
