<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Controller\Adminhtml\Variable;

use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Templates;
use Eadesigndev\Pdfgenerator\Controller\Adminhtml\Variable\Template;
use Eadesigndev\Pdfgenerator\Model\Email\VariablesFacrory;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\AdminContextFixtureTrait;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\ObjectAccessTrait;
use Magento\Email\Block\Adminhtml\Template\Edit;
use Magento\Email\Model\BackendTemplate;
use Magento\Email\Model\Template\Config;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Json\Helper\Data as JsonHelperData;
use Magento\Framework\ObjectManagerInterface;
use Magento\Framework\Registry;
use Magento\Framework\View\LayoutInterface;
use Magento\Variable\Model\Source\Variables;
use Magento\Variable\Model\Variable;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class TemplateTest extends TestCase
{
    use AdminContextFixtureTrait;
    use ObjectAccessTrait;

    private Config&MockObject $emailConfig;

    private Registry&MockObject $registry;

    private BackendTemplate&MockObject $emailTemplate;

    private JsonHelperData&MockObject $jsonHelper;

    private Json&MockObject $resultJson;

    private Template $controller;

    protected function setUp(): void
    {
        $this->buildAdminContext();
        $this->emailConfig = $this->createMock(Config::class);
        $this->registry = $this->createMock(Registry::class);
        $this->emailTemplate = $this->getMockBuilder(BackendTemplate::class)
            ->disableOriginalConstructor()
            ->onlyMethods([
                'setForcedTheme',
                'setForcedArea',
                'loadDefault',
                'getVariablesOptionArray',
                'setData',
                'getData'
            ])
            ->getMock();
        $this->jsonHelper = $this->createMock(JsonHelperData::class);
        $this->resultJson = $this->createMock(Json::class);
        $jsonFactory = $this->createMock(JsonFactory::class);
        $jsonFactory->method('create')->willReturn($this->resultJson);
        $customVariables = $this->createMock(Variable::class);
        $customVariables->method('getVariablesOptionArray')->with(true)->willReturn(['custom']);
        $storeVariables = $this->createMock(Variables::class);
        $storeVariables->method('toOptionArray')->with(true)->willReturn(['store']);
        $objectManager = $this->createMock(ObjectManagerInterface::class);
        $objectManager->method('create')->willReturn($storeVariables);
        $this->controller = new Template(
            $this->context,
            $this->registry,
            $this->emailConfig,
            $jsonFactory,
            $this->jsonHelper,
            $customVariables,
            new VariablesFacrory($objectManager),
            $this->emailTemplate
        );
    }

    private function expectLayoutBlock(?Edit $block = null): void
    {
        $layout = $this->createMock(LayoutInterface::class);
        $layout->method('createBlock')->with(Edit::class)->willReturn($block);
        $this->view->method('getLayout')->willReturn($layout);
    }

    public function testReturnsStoreCustomAndTemplateVariablesAsJson(): void
    {
        $this->emailConfig->method('parseTemplateIdParts')
            ->with(Template::INVOICE_TMEPLTE_ID)
            ->willReturn(['templateId' => 'sales_email_invoice_template', 'theme' => null]);
        $this->emailTemplate->method('getVariablesOptionArray')->with(true)->willReturn(['template']);
        $this->expectLayoutBlock($this->createMock(Edit::class));
        $this->resultJson->expects($this->once())
            ->method('setData')
            ->with([['store'], ['custom'], ['template']])
            ->willReturnSelf();

        $this->assertSame($this->resultJson, $this->controller->execute());
    }

    public function testForcedThemeIsAppliedOnlyWhenTemplateIdHasTheme(): void
    {
        $this->emailConfig->method('parseTemplateIdParts')
            ->willReturn(['templateId' => 'sales_email_invoice_template', 'theme' => 'Magento/blank']);
        $this->expectLayoutBlock($this->createMock(Edit::class));
        $this->emailTemplate->expects($this->once())
            ->method('setForcedTheme')
            ->with('sales_email_invoice_template', 'Magento/blank');
        $this->emailTemplate->expects($this->once())->method('setForcedArea')->with('sales_email_invoice_template');
        $this->emailTemplate->expects($this->once())->method('loadDefault')->with('sales_email_invoice_template');

        $this->controller->execute();
    }

    public function testThemeIsNotForcedWhenTemplateIdHasNoTheme(): void
    {
        $this->emailConfig->method('parseTemplateIdParts')
            ->willReturn(['templateId' => 'sales_email_invoice_template', 'theme' => '']);
        $this->expectLayoutBlock($this->createMock(Edit::class));
        $this->emailTemplate->expects($this->never())->method('setForcedTheme');

        $this->controller->execute();
    }

    public function testTemplateDataIsWrittenToResponseAsJson(): void
    {
        $this->emailConfig->method('parseTemplateIdParts')
            ->willReturn(['templateId' => 'sales_email_invoice_template', 'theme' => null]);
        $this->emailTemplate->method('getVariablesOptionArray')->willReturn(['template']);
        $this->emailTemplate->method('getData')->willReturn(['template_code' => 'invoice']);
        $block = $this->createMock(Edit::class);
        $block->expects($this->once())->method('getCurrentlyUsedForPaths')->with(false)->willReturn(['path']);
        $this->expectLayoutBlock($block);
        $this->jsonHelper->expects($this->once())
            ->method('jsonEncode')
            ->with(['template_code' => 'invoice'])
            ->willReturn('{"template_code":"invoice"}');
        $this->response->expects($this->once())->method('representJson')->with('{"template_code":"invoice"}');

        $this->controller->execute();
    }

    public function testTemplateDataKeepsOriginalCodeVariablesAndUsedForPaths(): void
    {
        $this->emailConfig->method('parseTemplateIdParts')
            ->willReturn(['templateId' => 'sales_email_invoice_template', 'theme' => null]);
        $this->emailTemplate->method('getVariablesOptionArray')->willReturn(['template']);
        $block = $this->createMock(Edit::class);
        $block->method('getCurrentlyUsedForPaths')->willReturn(['path']);
        $this->expectLayoutBlock($block);
        $this->emailTemplate->expects($this->exactly(3))
            ->method('setData')
            ->willReturnCallback(function (string $key, $value) {
                $expected = [
                    'orig_template_code' => 'sales_email_invoice_template',
                    'template_variables' => '["template"]',
                    'orig_template_currently_used_for' => ['path'],
                ];
                $this->assertSame($expected[$key], $value);

                return $this->emailTemplate;
            });

        $this->controller->execute();
    }

    public function testFailureWhileLoadingTemplateIsReportedAndVariablesAreStillReturned(): void
    {
        $this->emailConfig->method('parseTemplateIdParts')->willThrowException(new \RuntimeException('Broken'));
        $this->emailTemplate->method('getVariablesOptionArray')->willReturn(['template']);
        $this->messageManager->expects($this->once())
            ->method('addErrorMessage')
            ->with($this->isInstanceOf(\RuntimeException::class), 'There was a problem:Broken');
        $this->response->expects($this->never())->method('representJson');
        $this->resultJson->expects($this->once())
            ->method('setData')
            ->with([['store'], ['custom'], ['template']])
            ->willReturnSelf();

        $this->assertSame($this->resultJson, $this->controller->execute());
    }

    public function testEmailTemplateIsRegisteredWhenNotYetInRegistry(): void
    {
        $this->emailConfig->method('parseTemplateIdParts')->willThrowException(new \RuntimeException('Stop'));
        $this->registry->method('registry')->willReturn(null);
        $registered = new \stdClass();
        $registered->keys = [];
        $this->registry->method('register')->willReturnCallback(
            static function (string $key) use ($registered) {
                $registered->keys[] = $key;
            }
        );

        $this->controller->execute();

        $this->assertSame(['email_template', 'current_email_template'], $registered->keys);
    }

    public function testEmailTemplateIsNotRegisteredTwice(): void
    {
        $this->emailConfig->method('parseTemplateIdParts')->willThrowException(new \RuntimeException('Stop'));
        $this->registry->method('registry')->willReturn($this->emailTemplate);
        $this->registry->expects($this->never())->method('register');

        $this->controller->execute();
    }

    public function testAccessRequiresViewPermission(): void
    {
        $this->setProperty($this->controller, 'authorization', $this->authorization, Template::class);
        $this->authorization->expects($this->once())
            ->method('isAllowed')
            ->with(Templates::ADMIN_RESOURCE_VIEW)
            ->willReturn(true);

        $this->assertTrue($this->callMethod($this->controller, '_isAllowed'));
    }
}
