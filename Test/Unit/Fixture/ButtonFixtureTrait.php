<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Fixture;

use Eadesigndev\Pdfgenerator\Block\Adminhtml\Pdfgenerator\Edit\GenericButton;
use Magento\Backend\Block\Widget\Context;
use Magento\Framework\AuthorizationInterface;
use Magento\Framework\DataObject;
use Magento\Framework\Registry;
use Magento\Framework\UrlInterface;
use PHPUnit\Framework\MockObject\MockObject;

trait ButtonFixtureTrait
{
    protected AuthorizationInterface&MockObject $authorization;

    protected UrlInterface&MockObject $urlBuilder;

    protected Context&MockObject $context;

    protected Registry&MockObject $registry;

    protected function prepareButtonDependencies(bool $allowed, ?int $templateId): void
    {
        $this->authorization = $this->createMock(AuthorizationInterface::class);
        $this->authorization->method('isAllowed')->willReturn($allowed);
        $this->urlBuilder = $this->createMock(UrlInterface::class);
        $this->registry = $this->createMock(Registry::class);
        $this->registry->method('registry')
            ->with('pdfgenerator_template')
            ->willReturn(new DataObject(['template_id' => $templateId]));
        $this->context = $this->createMock(Context::class);
        $this->context->method('getAuthorization')->willReturn($this->authorization);
        $this->context->method('getUrlBuilder')->willReturn($this->urlBuilder);
    }

    protected function buildButton(string $class, bool $allowed, ?int $templateId = null): GenericButton
    {
        $this->prepareButtonDependencies($allowed, $templateId);

        return new $class($this->context, $this->registry);
    }
}
