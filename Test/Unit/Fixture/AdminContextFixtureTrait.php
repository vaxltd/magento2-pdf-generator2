<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Fixture;

use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\Session;
use Magento\Backend\Model\View\Result\Redirect;
use Magento\Framework\App\Request\Http;
use Magento\Framework\App\Response\Http as HttpResponse;
use Magento\Framework\App\ViewInterface;
use Magento\Framework\AuthorizationInterface;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Message\ManagerInterface;
use Magento\Framework\ObjectManagerInterface;
use PHPUnit\Framework\MockObject\MockObject;

trait AdminContextFixtureTrait
{
    protected Context&MockObject $context;

    protected Http&MockObject $request;

    protected HttpResponse&MockObject $response;

    protected ManagerInterface&MockObject $messageManager;

    protected Redirect&MockObject $redirect;

    protected ResultFactory&MockObject $resultFactory;

    protected AuthorizationInterface&MockObject $authorization;

    protected ViewInterface&MockObject $view;

    protected ObjectManagerInterface&MockObject $objectManager;

    protected Session&MockObject $session;

    protected function buildAdminContext(): void
    {
        $this->request = $this->createMock(Http::class);
        $this->response = $this->createMock(HttpResponse::class);
        $this->messageManager = $this->createMock(ManagerInterface::class);
        $this->redirect = $this->createMock(Redirect::class);
        $this->redirect->method('setPath')->willReturnSelf();
        $this->resultFactory = $this->createMock(ResultFactory::class);
        $this->resultFactory->method('create')->willReturn($this->redirect);
        $this->authorization = $this->createMock(AuthorizationInterface::class);
        $this->view = $this->createMock(ViewInterface::class);
        $this->objectManager = $this->createMock(ObjectManagerInterface::class);
        $this->session = $this->getMockBuilder(Session::class)
            ->disableOriginalConstructor()
            ->addMethods(['getFormData'])
            ->getMock();
        $redirectFactory = new class ($this->redirect) {
            private object $redirect;

            public function __construct(object $redirect)
            {
                $this->redirect = $redirect;
            }

            public function create(): object
            {
                return $this->redirect;
            }
        };

        $this->context = $this->createMock(Context::class);
        $this->context->method('getRequest')->willReturn($this->request);
        $this->context->method('getResponse')->willReturn($this->response);
        $this->context->method('getMessageManager')->willReturn($this->messageManager);
        $this->context->method('getResultRedirectFactory')->willReturn($redirectFactory);
        $this->context->method('getResultFactory')->willReturn($this->resultFactory);
        $this->context->method('getAuthorization')->willReturn($this->authorization);
        $this->context->method('getView')->willReturn($this->view);
        $this->context->method('getObjectManager')->willReturn($this->objectManager);
        $this->context->method('getSession')->willReturn($this->session);
    }
}
