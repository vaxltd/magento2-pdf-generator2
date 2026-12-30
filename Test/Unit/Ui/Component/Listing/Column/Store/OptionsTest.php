<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Ui\Component\Listing\Column\Store;

use Eadesigndev\Pdfgenerator\Ui\Component\Listing\Column\Store\Options;
use Magento\Framework\DataObject;
use Magento\Framework\Escaper;
use Magento\Store\Model\System\Store as SystemStore;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class OptionsTest extends TestCase
{
    private SystemStore&MockObject $systemStore;

    private function options(): Options
    {
        $escaper = $this->createMock(Escaper::class);
        $escaper->method('escapeHtml')->willReturnArgument(0);
        $this->systemStore = $this->createMock(SystemStore::class);
        $this->systemStore->method('getWebsiteCollection')->willReturn([new DataObject(['id' => 1, 'name' => 'Main'])]);
        $this->systemStore->method('getGroupCollection')->willReturn(
            [new DataObject(['id' => 10, 'website_id' => 1, 'name' => 'Group'])]
        );
        $this->systemStore->method('getStoreCollection')->willReturn(
            [new DataObject(['id' => 100, 'group_id' => 10, 'name' => 'Default'])]
        );

        return new Options($this->systemStore, $escaper);
    }

    public function testBuildsWebsiteGroupStoreTree(): void
    {
        $this->assertSame(
            [
                [
                    'label' => 'Main',
                    'value' => [
                        [
                            'label' => '    Group',
                            'value' => [['label' => '        Default', 'value' => 100]],
                        ],
                    ],
                ],
            ],
            $this->options()->toOptionArray()
        );
    }

    public function testOptionsAreGeneratedOnlyOnce(): void
    {
        $options = $this->options();
        $this->systemStore->expects($this->once())->method('getWebsiteCollection');

        $first = $options->toOptionArray();

        $this->assertSame($first, $options->toOptionArray());
    }
}
