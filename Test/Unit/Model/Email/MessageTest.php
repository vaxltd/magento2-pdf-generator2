<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Model\Email;

use Eadesigndev\Pdfgenerator\Model\Email\Message;
use Magento\Framework\Mail\MimeInterface;
use Magento\Framework\Mail\MimeMessageInterfaceFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Mime\Part\TextPart;

class MessageTest extends TestCase
{
    private function message(): Message
    {
        return new Message($this->createStub(MimeMessageInterfaceFactory::class));
    }

    private function bodyOf(Message $message): TextPart
    {
        $body = (new \ReflectionProperty(\Magento\Framework\Mail\Message::class, 'symfonyMessage'))
            ->getValue($message)
            ->getBody();
        $this->assertInstanceOf(TextPart::class, $body);

        return $body;
    }

    public function testHtmlMessageTypeBuildsHtmlPart(): void
    {
        $message = $this->message()->setMessageType(MimeInterface::TYPE_HTML)->setBody('<p>Hello</p>');

        $this->assertSame('html', $this->bodyOf($message)->getMediaSubtype());
    }

    public function testTextMessageTypeBuildsPlainPart(): void
    {
        $message = $this->message()->setMessageType(MimeInterface::TYPE_TEXT)->setBody('Hello');

        $this->assertSame('plain', $this->bodyOf($message)->getMediaSubtype());
    }

    public function testDefaultMessageTypeBuildsPlainPart(): void
    {
        $this->assertSame('plain', $this->bodyOf($this->message()->setBody('Hello'))->getMediaSubtype());
    }

    public function testSetBodyHtmlAndSetBodyTextPickTheMatchingPart(): void
    {
        $this->assertSame('html', $this->bodyOf($this->message()->setBodyHtml('<p>Hello</p>'))->getMediaSubtype());
        $this->assertSame('plain', $this->bodyOf($this->message()->setBodyText('Hello'))->getMediaSubtype());
    }

    public function testOtherMessageTypeBuildsPlainPart(): void
    {
        $message = $this->message()->setMessageType('text/calendar')->setBody('Hello');

        $this->assertSame('plain', $this->bodyOf($message)->getMediaSubtype());
    }
}
