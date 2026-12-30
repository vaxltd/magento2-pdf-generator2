<?php
declare(strict_types=1);

namespace Eadesigndev\Pdfgenerator\Test\Unit\Ui\Component\Listing\Column;

use Eadesigndev\Pdfgenerator\Ui\Component\Listing\Column\PostActions;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class PostActionsTest extends TestCase
{
    private UrlInterface&MockObject $urlBuilder;

    private function column(string $editUrl = PostActions::TEMPLATE_EDIT): PostActions
    {
        $this->urlBuilder = $this->createMock(UrlInterface::class);
        $this->urlBuilder->method('getUrl')->willReturnCallback(
            static fn (string $path, array $params) => 'http://admin/' . $path . '/id/' . $params['template_id']
        );

        return new PostActions(
            $this->createMock(ContextInterface::class),
            $this->createMock(UiComponentFactory::class),
            $this->urlBuilder,
            [],
            ['name' => 'actions'],
            $editUrl
        );
    }

    public function testDataSourceWithoutItemsIsReturnedUnchanged(): void
    {
        $dataSource = ['data' => ['totalRecords' => 0]];

        $this->assertSame($dataSource, $this->column()->prepareDataSource($dataSource));
    }

    public function testItemWithoutTemplateIdGetsNoActions(): void
    {
        $dataSource = ['data' => ['items' => [['template_name' => 'Invoice']]]];

        $result = $this->column()->prepareDataSource($dataSource);

        $this->assertArrayNotHasKey('actions', $result['data']['items'][0]);
    }

    public function testEveryTemplateItemGetsEditAndDeleteActions(): void
    {
        $dataSource = ['data' => ['items' => [['template_id' => 4], ['template_id' => 8]]]];

        $items = $this->column()->prepareDataSource($dataSource)['data']['items'];

        $this->assertSame('http://admin/pdfgenerator/templates/edit/id/4', $items[0]['actions']['edit']['href']);
        $this->assertSame('Edit', (string)$items[0]['actions']['edit']['label']);
        $this->assertSame('http://admin/pdfgenerator/templates/delete/id/8', $items[1]['actions']['delete']['href']);
        $this->assertSame('Delete', (string)$items[1]['actions']['delete']['label']);
    }

    public function testDeleteActionAsksForConfirmation(): void
    {
        $dataSource = ['data' => ['items' => [['template_id' => 4]]]];

        $confirm = $this->column()->prepareDataSource($dataSource)['data']['items'][0]['actions']['delete']['confirm'];

        $this->assertSame('Delete "${ $.$data.title }"', (string)$confirm['title']);
        $this->assertSame(
            'Are you sure you wan\'t to delete a "${ $.$data.title }" record?',
            (string)$confirm['message']
        );
    }

    public function testEditActionUsesConfiguredEditUrl(): void
    {
        $dataSource = ['data' => ['items' => [['template_id' => 2]]]];

        $items = $this->column('pdfgenerator/custom/edit')->prepareDataSource($dataSource)['data']['items'];

        $this->assertSame('http://admin/pdfgenerator/custom/edit/id/2', $items[0]['actions']['edit']['href']);
    }
}
