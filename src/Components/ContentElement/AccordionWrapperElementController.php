<?php

declare(strict_types=1);

namespace ContaoBootstrap\Accordion\Components\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Contao\Model;
use Contao\StringUtil;
use ContaoBootstrap\Core\Attribute\AsPreviewContainer;
use Override;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/** @psalm-suppress PropertyNotSetInConstructor */
#[AsPreviewContainer('bs_accordion_wrapper')]
#[AsContentElement('bs_accordion_wrapper', 'bs_accordion', nestedFragments: true)]
final class AccordionWrapperElementController extends AbstractAccordionSchemaElementController
{
    #[Override]
    protected function getResponse(FragmentTemplate $template, ContentModel $model, Request $request): Response
    {
        if ($this->isBackendScope($request)) {
            return $this->getBackendResponse($template, $model);
        }

        $group = $this->getGroup($model);
        $cssId = 'accordion-' . $model->id;

        $template->set('expanded', (bool) $model->bs_expanded);
        $template->set('headingId', $cssId . '-heading');
        $template->set('collapseId', $cssId . '-collapse');
        $template->set('groupId', $group ? 'accordion-group-' . $group->id : null);
        $template->set('cssId', $cssId);

        return $template->getResponse();
    }

    /** {@inheritDoc} */
    #[Override]
    protected function createItems(FragmentTemplate $template, ContentModel $model): array
    {
        return [$this->schemaBuilder->buildSelf($model->row(), $template->get('nested_fragments') ?? [])];
    }

    private function getGroup(ContentModel $model): Model|null
    {
        return ContentModel::findOneBy(
            ['id=?', 'type=?'],
            [$model->pid, 'bs_accordion_group_wrapper'],
        );
    }

    #[Override]
    protected function getTitle(ContentModel $model): string
    {
        $headline = StringUtil::deserialize($model->headline, true);

        return $headline['value'] ?? '';
    }
}
