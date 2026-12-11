<?php

declare(strict_types=1);

namespace ContaoBootstrap\Accordion\Components\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\Controller\ContentElement\AbstractContentElementController;
use Contao\CoreBundle\Twig\FragmentTemplate;
use ContaoBootstrap\Accordion\Preview\AccordionSchemaBuilder;
use ContaoBootstrap\Core\Helper\ColorRotate;
use ContaoBootstrap\Core\Preview\PreviewMode;
use Netzmacht\Contao\Toolkit\View\Assets\AssetsManager;
use Symfony\Component\HttpFoundation\Response;

/** @psalm-suppress PropertyNotSetInConstructor */
abstract class AbstractAccordionSchemaElementController extends AbstractContentElementController
{
    public function __construct(
        private readonly ColorRotate $colorRotate,
        private readonly PreviewMode $previewMode,
        protected readonly AccordionSchemaBuilder $schemaBuilder,
        private readonly AssetsManager $assetsManager,
    ) {
    }

    /** @return list<array<string, mixed>> */
    abstract protected function createItems(FragmentTemplate $template, ContentModel $model): array;

    abstract protected function getTitle(ContentModel $model): string;

    protected function getBackendResponse(FragmentTemplate $template, ContentModel $model): Response
    {
        $template->set('title', $this->getTitle($model));
        $template->set('color', $this->colorRotate->getColor('ce:' . $model->id));

        if (! $this->previewMode->isSchemaEnabled()) {
            $template->setName('backend/accordion_wildcard');

            return $template->getResponse();
        }

        $this->assetsManager->addStylesheet('contao_bootstrap_core::css/preview.css');

        $template->setName('backend/accordion_schema');
        $template->set('items', $this->createItems($template, $model));
        $template->set('preview_interactive', $this->previewMode->isInteractive());

        return $template->getResponse();
    }
}
