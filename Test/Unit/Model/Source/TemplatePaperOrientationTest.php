<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Model\Source;

use Eadesigndev\Pdfgenerator\Model\Source\TemplatePaperOrientation;
use Magento\Framework\View\Model\PageLayout\Config\BuilderInterface;
use PHPUnit\Framework\TestCase;

class TemplatePaperOrientationTest extends TestCase
{
    private function source(): TemplatePaperOrientation
    {
        return new TemplatePaperOrientation($this->createMock(BuilderInterface::class));
    }

    public function testAvailableOrientationsArePortraitAndLandscape(): void
    {
        $this->assertSame(
            [
                TemplatePaperOrientation::TEMAPLATE_PAPER_PORTRAIT => 'Portrait',
                TemplatePaperOrientation::TEMAPLATE_PAPER_LANDSCAPE => 'Landscape',
            ],
            $this->source()->getAvailable()
        );
    }

    public function testOptionArrayStartsWithEmptyOptionAndListsOrientations(): void
    {
        $this->assertSame(
            [
                ['label' => '', 'value' => ''],
                ['label' => 'Portrait', 'value' => 1],
                ['label' => 'Landscape', 'value' => 2],
            ],
            $this->source()->toOptionArray()
        );
    }
}
