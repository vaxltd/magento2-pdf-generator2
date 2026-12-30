<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Model\Source;

use Eadesigndev\Pdfgenerator\Model\Source\AbstractSource;
use PHPUnit\Framework\TestCase;

class AbstractSourceTest extends TestCase
{
    private function source(array $available): AbstractSource
    {
        return new class ($available) extends AbstractSource {
            private array $available;

            public function __construct(array $available)
            {
                $this->available = $available;
            }

            public function getAvailable(): array
            {
                return $this->available;
            }
        };
    }

    public function testOptionArrayStartsWithEmptyOption(): void
    {
        $this->assertSame([['label' => '', 'value' => '']], $this->source([])->toOptionArray());
    }

    public function testOptionArrayListsEveryAvailableOptionAfterEmptyOption(): void
    {
        $this->assertSame(
            [
                ['label' => '', 'value' => ''],
                ['label' => 'Portrait', 'value' => 'p'],
                ['label' => 'Landscape', 'value' => 'l'],
            ],
            $this->source(['p' => 'Portrait', 'l' => 'Landscape'])->toOptionArray()
        );
    }
}
