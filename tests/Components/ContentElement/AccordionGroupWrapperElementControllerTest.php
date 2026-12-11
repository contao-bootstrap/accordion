<?php

declare(strict_types=1);

namespace ContaoBootstrap\Accordion\Tests\Components\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\Fragment\Reference\ContentElementReference;
use Contao\CoreBundle\Framework\ContaoFramework;
use ContaoBootstrap\Accordion\Preview\AccordionSchemaBuilder;
use PHPUnit\Framework\TestCase;

use function serialize;
use function str_repeat;

final class AccordionGroupWrapperElementControllerTest extends TestCase
{
    public function testMarksExpandedItemsOpen(): void
    {
        $items = $this->builder()->build($this->fragments());

        self::assertCount(3, $items);
        self::assertTrue($items[0]['expanded']);
        self::assertFalse($items[1]['expanded']);
        self::assertSame(10, $items[0]['id']);
        self::assertSame('First', $items[0]['headline']);
        self::assertFalse($items[0]['single']);
    }

    public function testSingleItemCarriesTextExcerpt(): void
    {
        $items = $this->builder()->build($this->fragments());

        self::assertTrue($items[2]['single']);
        self::assertSame(str_repeat('a', 159) . '…', $items[2]['text']);
        self::assertSame('', $items[0]['text']);
    }

    public function testItemCarriesNestedChildren(): void
    {
        $fragments = $this->fragments();
        $child     = $this->reference(['id' => 99, 'type' => 'text']);
        $fragments[0]->setNestedFragments([$child]);

        $items = $this->builder()->build($fragments);

        self::assertSame($fragments[0], $items[0]['fragment']);
        self::assertSame([$child], $items[0]['children']);
        self::assertSame([], $items[2]['children']);
    }

    public function testBuildSelfUsesOwnRowWithoutFragment(): void
    {
        $child = $this->reference(['id' => 99, 'type' => 'text']);
        $item  = $this->builder()->buildSelf(
            ['id' => 5, 'type' => 'bs_accordion_wrapper', 'headline' => serialize(['value' => 'Own', 'unit' => 'h2']), 'bs_expanded' => ''],
            [$child],
        );

        self::assertSame(5, $item['id']);
        self::assertSame('Own', $item['headline']);
        self::assertFalse($item['expanded']);
        self::assertNull($item['fragment']);
        self::assertSame([$child], $item['children']);
    }

    private function builder(): AccordionSchemaBuilder
    {
        return new AccordionSchemaBuilder($this->createStub(ContaoFramework::class));
    }

    /** @return list<ContentElementReference> */
    private function fragments(): array
    {
        return [
            $this->reference(
                [
                    'id' => 10,
                    'type' => 'bs_accordion_wrapper',
                    'headline' => serialize(['value' => 'First', 'unit' => 'h2']),
                    'bs_expanded' => '1',
                ],
            ),
            $this->reference(
                [
                    'id' => 11,
                    'type' => 'bs_accordion_wrapper',
                    'headline' => serialize(['value' => 'Second', 'unit' => 'h2']),
                    'bs_expanded' => '',
                ],
            ),
            $this->reference(
                [
                    'id' => 12,
                    'type' => 'bs_accordion_single',
                    'headline' => serialize(['value' => 'Single', 'unit' => 'h2']),
                    'bs_expanded' => '',
                    'text' => '<p>  ' . str_repeat('a', 200) . '</p>',
                ],
            ),
        ];
    }

    /** @param array<string, mixed> $row */
    private function reference(array $row): ContentElementReference
    {
        $model = $this->createStub(ContentModel::class);
        $model->method('row')->willReturn($row);

        $reference = new ContentElementReference($model, 'main', [], true);

        return $reference;
    }
}
