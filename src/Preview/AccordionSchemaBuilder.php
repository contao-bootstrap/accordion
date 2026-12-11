<?php

declare(strict_types=1);

namespace ContaoBootstrap\Accordion\Preview;

use Contao\ContentModel;
use Contao\CoreBundle\Fragment\Reference\ContentElementReference;
use Contao\CoreBundle\Framework\ContaoFramework;
use Contao\StringUtil;

use function is_array;
use function is_string;
use function strip_tags;
use function Symfony\Component\String\u;

/**
 * Builds the item list of the static accordion schema preview.
 *
 * @psalm-type Item = array{
 *     id: int,
 *     headline: string,
 *     expanded: bool,
 *     single: bool,
 *     text: string,
 *     fragment: ContentElementReference|null,
 *     children: list<ContentElementReference>
 * }
 */
final class AccordionSchemaBuilder
{
    private const int EXCERPT_LENGTH = 160;

    public function __construct(private readonly ContaoFramework $framework)
    {
    }

    /**
     * @param iterable<ContentElementReference> $fragments
     *
     * @return list<Item>
     */
    public function build(iterable $fragments): array
    {
        $items = [];

        foreach ($fragments as $fragment) {
            $items[] = $this->createItem(
                $this->rowOf($fragment),
                $fragment,
                $this->childrenOf($fragment),
            );
        }

        return $items;
    }

    /**
     * Build the single item of a standalone accordion wrapper.
     *
     * @param array<string, mixed>          $row
     * @param list<ContentElementReference> $children
     *
     * @return Item
     */
    public function buildSelf(array $row, array $children): array
    {
        return $this->createItem($row, null, $children);
    }

    /**
     * @param array<string, mixed>          $row
     * @param list<ContentElementReference> $children
     *
     * @return Item
     */
    private function createItem(array $row, ContentElementReference|null $fragment, array $children): array
    {
        $single = ($row['type'] ?? '') === 'bs_accordion_single';

        return [
            'id'       => (int) ($row['id'] ?? 0),
            'headline' => $this->headline($row),
            'expanded' => (bool) ($row['bs_expanded'] ?? false),
            'single'   => $single,
            'text'     => $single ? $this->excerpt((string) ($row['text'] ?? '')) : '',
            'fragment' => $fragment,
            'children' => $children,
        ];
    }

    /** @return array<string, mixed> */
    private function rowOf(ContentElementReference $fragment): array
    {
        $model = $fragment->getContentModel();

        if (! $model instanceof ContentModel) {
            $model = $this->framework->getAdapter(ContentModel::class)->findById($model);
        }

        return $model instanceof ContentModel ? $model->row() : [];
    }

    /** @return list<ContentElementReference> */
    private function childrenOf(ContentElementReference $fragment): array
    {
        $nested = $fragment->attributes['nestedFragments'] ?? [];

        $children = [];
        foreach (is_array($nested) ? $nested : [] as $child) {
            if (! $child instanceof ContentElementReference) {
                continue;
            }

            $children[] = $child;
        }

        return $children;
    }

    /** @param array<string, mixed> $row */
    private function headline(array $row): string
    {
        $headline = StringUtil::deserialize($row['headline'] ?? null, true);
        $value    = $headline['value'] ?? '';

        return is_string($value) ? $value : '';
    }

    private function excerpt(string $text): string
    {
        return u(strip_tags($text))->trim()->truncate(self::EXCERPT_LENGTH, '…')->toString();
    }
}
