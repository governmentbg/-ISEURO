<?php

declare(strict_types=1);

namespace euro\modules\pages\templates;

use League\Plates\Engine;
use vakata\files\FileStorageInterface;
use vakata\http\Request;
use webpublic\components\Page as cPage;
use vakata\http\Response;
use webpublic\modules\TemplateInterface;

class Pageforum implements TemplateInterface
{
    /**
     * @param Engine $views
     * @param FileStorageInterface $files
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected Engine $views,
        protected FileStorageInterface $files,
        protected array $params = []
    ) {
        if (!$views->getFolders()->exists('pages')) {
            $views->addFolder('pages', __DIR__ . '/../views');
        }
    }
    public function process(Request $req, cPage $page, array $widgets = []): Response
    {
        return new Response(
            200,
            $this->views->render(
                'pages::templates/pageforum',
                [
                    'page'          => $page,
                    'widgets'       => $widgets,
                    'content'       => $this->params['content'] ?? '',
                    'intro'         => $this->params['intro'] ?? '',
                    'participants'  => array_map(
                        function (array $item): array {
                            try {
                                if (!isset($item['image']) || !(int) $item['image']) {
                                    throw new \Exception();
                                }
                                $item['image'] = $this->files->get((string) $item['image']);

                            } catch (\Throwable $e) {
                                $item['image'] = null;
                            }

                            return $item;
                        },
                        json_decode($this->params['participants'], true) ?? []
                    ),
                    'agenda_intro'              => $this->params['agenda_intro'] ?? '',
                    'agenda'                    => json_decode($this->params['agenda'], true) ?? [],
                    'generalinfo_title'         => isset($this->params['generalinfo_title']) &&
                        strlen(trim($this->params['generalinfo_title'])) ?
                            trim($this->params['generalinfo_title']) :
                            null,
                    'generalinfo_description'   => $this->params['generalinfo_description'] ?? null,
                ]
            )
        );
    }
}
