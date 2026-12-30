<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Model\Plugin;

use Eadesigndev\Pdfgenerator\Model\Plugin\Config;
use Magento\Backend\Model\UrlInterface;
use Magento\Framework\DataObject;
use Magento\Framework\Registry;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class ConfigTest extends TestCase
{
    private UrlInterface&MockObject $url;

    private Registry&MockObject $registry;

    private Config $plugin;

    protected function setUp(): void
    {
        $this->url = $this->createMock(UrlInterface::class);
        $this->registry = $this->createMock(Registry::class);
        $this->plugin = new Config($this->url, $this->registry);
    }

    public function testVariableUrlIsReplacedWhenEditingPdfTemplate(): void
    {
        $this->registry->expects($this->once())
            ->method('registry')
            ->with('pdfgenerator_template')
            ->willReturn(new DataObject());
        $this->url->expects($this->once())
            ->method('getUrl')
            ->with('*/variable/template')
            ->willReturn('http://admin/pdfgenerator/variable/template');

        $this->assertSame(
            'http://admin/pdfgenerator/variable/template',
            $this->plugin->afterGetVariablesWysiwygActionUrl(new \stdClass(), 'http://admin/default')
        );
    }

    public function testVariableUrlIsKeptOutsidePdfTemplateEdit(): void
    {
        $this->registry->method('registry')->with('pdfgenerator_template')->willReturn(null);
        $this->url->expects($this->never())->method('getUrl');

        $this->assertSame(
            'http://admin/default',
            $this->plugin->afterGetVariablesWysiwygActionUrl(new \stdClass(), 'http://admin/default')
        );
    }

    public function testGetUrlBuildsVariableTemplateRoute(): void
    {
        $this->url->expects($this->once())
            ->method('getUrl')
            ->with('*/variable/template')
            ->willReturn('http://admin/variable');

        $this->assertSame('http://admin/variable', $this->plugin->getUrl());
    }
}
