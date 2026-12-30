<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Model\Source;

use Eadesigndev\Pdfgenerator\Model\Source\TemplateActive;
use PHPUnit\Framework\TestCase;

class TemplateActiveTest extends TestCase
{
    public function testAvailableStatusesAreEnabledAndDisabled(): void
    {
        $available = (new TemplateActive())->getAvailable();

        $this->assertSame([1, 0], array_keys($available));
        $this->assertSame('Enabled', (string)$available[TemplateActive::STATUS_ENABLED]);
        $this->assertSame('Disabled', (string)$available[TemplateActive::STATUS_DISABLED]);
    }

    public function testOptionArrayListsEmptyOptionThenStatuses(): void
    {
        $options = (new TemplateActive())->toOptionArray();

        $this->assertCount(3, $options);
        $this->assertSame(['label' => '', 'value' => ''], $options[0]);
        $this->assertSame(1, $options[1]['value']);
        $this->assertSame(0, $options[2]['value']);
    }
}
