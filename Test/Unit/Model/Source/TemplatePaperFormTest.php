<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Model\Source;

use Eadesigndev\Pdfgenerator\Model\Source\TemplatePaperForm;
use Magento\Framework\View\Model\PageLayout\Config\BuilderInterface;
use PHPUnit\Framework\TestCase;

class TemplatePaperFormTest extends TestCase
{
    private function source(): TemplatePaperForm
    {
        return new TemplatePaperForm($this->createMock(BuilderInterface::class));
    }

    public function testAvailablePaperFormatsAreKeyedByFormatCode(): void
    {
        $this->assertSame(
            [1 => 'A4', 2 => 'A3', 3 => 'A5', 4 => 'A6', 5 => 'Letter', 6 => 'Legal'],
            $this->source()->getAvailable()
        );
    }

    public function testOptionArrayStartsWithEmptyOptionAndListsEveryFormat(): void
    {
        $options = $this->source()->toOptionArray();

        $this->assertCount(7, $options);
        $this->assertSame(['label' => '', 'value' => ''], $options[0]);
        $this->assertSame(['label' => 'A4', 'value' => TemplatePaperForm::TEMAPLATE_PAPER_FORM_A4], $options[1]);
        $this->assertSame(
            ['label' => 'Legal', 'value' => TemplatePaperForm::TEMAPLATE_PAPER_FORMAT_LEGAL],
            $options[6]
        );
    }
}
