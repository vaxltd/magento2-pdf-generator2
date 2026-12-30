<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Model\Email;

use Eadesigndev\Pdfgenerator\Model\Email\Message;
use Eadesigndev\Pdfgenerator\Model\Email\TransportBuilder;
use Eadesigndev\Pdfgenerator\Test\Unit\Fixture\ObjectAccessTrait;
use Magento\Framework\Mail\Template\TransportBuilder as MagentoTransportBuilder;
use PHPUnit\Framework\TestCase;

class TransportBuilderTest extends TestCase
{
    use ObjectAccessTrait;

    public function testAddAttachmentPassesContentAndFileNameToMessage(): void
    {
        $message = $this->createMock(Message::class);
        $message->expects($this->once())
            ->method('setBodyAttachment')
            ->with('%PDF-content', 'invoice.pdf');
        $builder = $this->newWithoutConstructor(TransportBuilder::class);
        $this->setProperty($builder, 'message', $message, MagentoTransportBuilder::class);

        $this->assertSame($builder, $builder->addAttachment('%PDF-content', 'invoice.pdf'));
    }
}
