<?php

declare(strict_types=1);

namespace ContaoBootstrap\Accordion\Components\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Contao\StringUtil;
use ContaoBootstrap\Core\Attribute\AsPreviewContainer;
use Override;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/** @psalm-suppress PropertyNotSetInConstructor */
#[AsPreviewContainer('bs_accordion_group_wrapper')]
#[AsContentElement(
    'bs_accordion_group_wrapper',
    'bs_accordion',
    nestedFragments: ['allowedTypes' => ['bs_accordion_wrapper', 'bs_accordion_single']],
)]
final class AccordionGroupWrapperElementController extends AbstractAccordionSchemaElementController
{
    #[Override]
    protected function getResponse(FragmentTemplate $template, ContentModel $model, Request $request): Response
    {
        if ($this->isBackendScope($request)) {
            return $this->getBackendResponse($template, $model);
        }

        $template->set('groupId', 'accordion-group-' . $model->id);

        return $template->getResponse();
    }

    /** {@inheritDoc} */
    #[Override]
    protected function createItems(FragmentTemplate $template, ContentModel $model): array
    {
        return $this->schemaBuilder->build($template->get('nested_fragments') ?? []);
    }

    #[Override]
    protected function getTitle(ContentModel $model): string
    {
        $headline = StringUtil::deserialize($model->headline, true);

        return $model->bs_accordion_name ?: $headline['value'] ?? '';
    }
}
